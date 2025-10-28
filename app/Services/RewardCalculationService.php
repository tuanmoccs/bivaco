<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;
use App\Models\MonthlyReward;

class RewardCalculationService
{

  // Kiểm tra NPP có đạt điều kiện DS cá nhân không
  public function checkPersonalSalesCondition($userId, $month, $year)
  {
    $monthsQualified = 0;

    for ($i = 0; $i < 3; $i++) {
      $checkMonth = $month - $i;
      $checkYear = $year;

      if ($checkMonth <= 0) {
        $checkMonth += 12;
        $checkYear -= 1;
      }

      $sales = Order::where('user_id', $userId)
        ->where('month', $checkMonth)
        ->where('year', $checkYear)
        ->sum('amount');

      if ($sales >= 5000000) {
        $monthsQualified++;
      }
    }

    return $monthsQualified === 3;
  }

  // Kiểm tra điều kiện nhánh (tối thiểu 2 nhánh đạt chuẩn)
  public function checkBranchCondition($userId, $month, $year)
  {
    $user = User::find($userId);
    $qualifiedBranches = 0;

    for ($i = 0; $i < 3; $i++) {
      $checkMonth = $month - $i;
      $checkYear = $year;

      if ($checkMonth <= 0) {
        $checkMonth += 12;
        $checkYear -= 1;
      }

      foreach ($user->children as $child) {
        $branchSales = $child->getBranchSales($checkMonth, $checkYear);

        if ($branchSales >= 250000000) {
          $qualifiedBranches++;
        }
      }
    }

    return $qualifiedBranches >= 2;
  }

  // Kiểm tra toàn bộ điều kiện thưởng
  public function checkQualification($userId, $month, $year)
  {
    $user = User::find($userId);

    if (!$user || $user->status !== 'active') {
      return ['qualified' => false, 'reason' => 'User inactive'];
    }

    // Kiểm tra điều kiện doanh số cá nhân
    $personalSalesOk = $this->checkPersonalSalesCondition($userId, $month, $year);

    // Kiểm tra điều kiện nhánh
    $branchConditionOk = $this->checkBranchCondition($userId, $month, $year);

    if (!$personalSalesOk) {
      return ['qualified' => false, 'reason' => 'Personal sales < 5M for 3 consecutive months'];
    }

    if (!$branchConditionOk) {
      return ['qualified' => false, 'reason' => 'Branch condition not met'];
    }

    return ['qualified' => true, 'reason' => 'All conditions met'];
  }

  // Tính thưởng đồng chia cho tháng
  public function calculateMonthlyRewards($month, $year)
  {
    // Tính tổng doanh số toàn hệ thống
    $totalSystemSales = Order::where('month', $month)
      ->where('year', $year)
      ->sum('amount');

    if ($totalSystemSales == 0) {
      return ['success' => false, 'message' => 'No sales this month'];
    }

    // Quỹ thưởng = 1% doanh số toàn hệ thống
    $rewardFund = $totalSystemSales * 0.01;

    // Lấy danh sách NPP đủ điều kiện
    $qualifiedUsers = [];
    $allUsers = User::where('status', 'active')->get();

    foreach ($allUsers as $user) {
      $result = $this->checkQualification($user->id, $month, $year);
      if ($result['qualified']) {
        $qualifiedUsers[] = $user->id;
      }
    }

    if (empty($qualifiedUsers)) {
      return ['success' => false, 'message' => 'No qualified users'];
    }

    // Thưởng mỗi NPP
    $rewardPerUser = $rewardFund / count($qualifiedUsers);

    // Lưu kết quả vào database
    foreach ($qualifiedUsers as $userId) {
      MonthlyReward::updateOrCreate(
        ['user_id' => $userId, 'month' => $month, 'year' => $year],
        [
          'reward_amount' => $rewardPerUser,
          'qualified' => true,
          'qualification_notes' => 'Qualified'
        ]
      );

      // Cập nhật tổng thưởng của NPP
      $user = User::find($userId);
      $user->total_reward += $rewardPerUser;
      $user->title = 'distributor';
      $user->save();
    }

    return [
      'success' => true,
      'totalSystemSales' => $totalSystemSales,
      'rewardFund' => $rewardFund,
      'qualifiedCount' => count($qualifiedUsers),
      'rewardPerUser' => $rewardPerUser
    ];
  }
}
