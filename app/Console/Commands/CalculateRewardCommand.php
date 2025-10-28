<?php

namespace App\Console\Commands;

use App\Services\RewardCalculationService;
use Illuminate\Console\Command;

class CalculateRewardCommand extends Command
{
  protected $signature = 'reward:calculate {month?} {year?}';
  protected $description = 'Tính toán thưởng đồng chia cho tháng chỉ định';
  protected $rewardService;

  public function __construct(RewardCalculationService $rewardService)
  {
    parent::__construct();
    $this->rewardService = $rewardService;
  }

  public function handle()
  {
    $month = $this->argument('month') ?? now()->month;
    $year = $this->argument('year') ?? now()->year;

    $this->info("Đang tính toán thưởng cho tháng {$month}/{$year}...");

    $result = $this->rewardService->calculateMonthlyRewards($month, $year);

    if ($result['success']) {
      $this->info('Tính toán thành công!');
      $this->line('');
      $this->info('Thống kê:');
      $this->line('Tổng doanh số hệ thống: ' . number_format($result['totalSystemSales'], 0, ',', '.') . ' đ');
      $this->line('Quỹ thưởng (1%): ' . number_format($result['rewardFund'], 0, ',', '.') . ' đ');
      $this->line('NPP đủ điều kiện: ' . $result['qualifiedCount']);
      $this->line('Thưởng/NPP: ' . number_format($result['rewardPerUser'], 0, ',', '.') . ' đ');
    } else {
      $this->error('Lỗi: ' . $result['message']);
    }
  }
}
