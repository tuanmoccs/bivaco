<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\MonthlyReward;
use Illuminate\Http\Request;

class AdminController extends Controller
{
  // Thống kê tổng hợp
  public function statistics()
  {
    $currentMonth = now()->month;
    $currentYear = now()->year;

    // Tổng doanh số toàn hệ thống
    $totalSystemSales = Order::where('month', $currentMonth)
      ->where('year', $currentYear)
      ->sum('amount');

    // Quỹ thưởng
    $totalRewardFund = $totalSystemSales * 0.01;

    // NPP active
    $totalActiveUsers = User::where('status', 'active')->count();

    // NPP nhận thưởng
    $rewardedUsers = MonthlyReward::where('month', $currentMonth)
      ->where('year', $currentYear)
      ->where('qualified', true)
      ->count();

    // Top 10 NPP doanh số cao nhất
    $topUsers = User::withSum(['orders' => function ($query) use ($currentMonth, $currentYear) {
      $query->where('month', $currentMonth)->where('year', $currentYear);
    }], 'amount')
      ->orderByDesc('orders_sum_amount')
      ->limit(10)
      ->get();

    // Biểu đồ doanh số theo tháng
    $salesByMonth = Order::selectRaw('month, year, SUM(amount) as total')
      ->where('year', $currentYear)
      ->groupBy('month', 'year')
      ->orderBy('month')
      ->get();

    return view('admin.statistics', compact(
      'totalSystemSales',
      'totalRewardFund',
      'totalActiveUsers',
      'rewardedUsers',
      'topUsers',
      'salesByMonth'
    ));
  }
}
