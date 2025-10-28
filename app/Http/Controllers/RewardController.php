<?php

namespace App\Http\Controllers;

use App\Services\RewardCalculationService;
use App\Models\User;
use App\Models\Order;
use App\Models\MonthlyReward;
use Illuminate\Http\Request;

class RewardController extends Controller
{
  protected $rewardService;

  public function __construct(RewardCalculationService $rewardService)
  {
    $this->rewardService = $rewardService;
  }

  // Dashboard thưởng
  public function index()
  {
    $currentMonth = now()->month;
    $currentYear = now()->year;

    // Tổng doanh số hệ thống
    $totalSystemSales = Order::where('month', $currentMonth)
      ->where('year', $currentYear)
      ->sum('amount');

    $rewards = MonthlyReward::where('month', $currentMonth)
      ->where('year', $currentYear)
      ->with('user')
      ->get();

    $totalRewardFund = $rewards->sum('reward_amount');
    $qualifiedCount = $rewards->where('qualified', true)->count();

    return view('rewards.index', compact(
      'rewards',
      'totalRewardFund',
      'qualifiedCount',
      'totalSystemSales'
    ));
  }

  // Chi tiết NPP
  public function userDetail($userId)
  {
    $user = User::with('children')->find($userId);
    if (!$user) {
      return redirect()->route('rewards.index')->with('error', 'NPP không tồn tại');
    }

    $descendants = $user->getAllDescendants();

    $currentMonth = now()->month;
    $currentYear = now()->year;

    $personalSales = $user->orders()
      ->where('month', $currentMonth)
      ->where('year', $currentYear)
      ->sum('amount');

    $branchSales = $user->getBranchSales($currentMonth, $currentYear);
    $qualifiedBranches = $user->getQualifiedBranches($currentMonth, $currentYear);

    return view('rewards.user-detail', compact(
      'user',
      'descendants',
      'personalSales',
      'branchSales',
      'qualifiedBranches'
    ));
  }

  // Tính thưởng - API
  public function calculate(Request $request)
  {
    $validated = $request->validate([
      'month' => 'required|integer|min:1|max:12',
      'year' => 'required|integer|min:2000|max:2099'
    ]);

    $month = $validated['month'];
    $year = $validated['year'];

    $result = $this->rewardService->calculateMonthlyRewards($month, $year);

    return response()->json($result);
  }

  // Export thưởng tháng thành CSV
  public function export($month, $year)
  {
    $rewards = MonthlyReward::where('month', $month)
      ->where('year', $year)
      ->with('user')
      ->get();

    $filename = "reward_export_{$month}_{$year}.csv";

    $headers = [
      'Content-Type' => 'text/csv',
      'Content-Disposition' => "attachment; filename=\"$filename\""
    ];

    $callback = function () use ($rewards) {
      $file = fopen('php://output', 'w');
      fputcsv($file, ['STT', 'Tên NPP', 'Email', 'Thưởng Nhận (đ)', 'Tổng Thưởng (đ)', 'Trạng thái']);

      $index = 1;
      foreach ($rewards as $reward) {
        fputcsv($file, [
          $index++,
          $reward->user->name,
          $reward->user->email,
          number_format($reward->reward_amount, 0, ',', '.'),
          number_format($reward->user->total_reward, 0, ',', '.'),
          $reward->qualified ? 'Qualified' : 'Not Qualified'
        ]);
      }
      fclose($file);
    };

    return response()->stream($callback, 200, $headers);
  }
}
