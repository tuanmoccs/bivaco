<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Order;
use Illuminate\Console\Command;

class SeedDemoDataCommand extends Command
{
  protected $signature = 'demo:seed';
  protected $description = 'Tạo dữ liệu demo cho hệ thống';

  public function handle()
  {
    $this->info('Tạo dữ liệu demo...');

    $ceo = User::create([
      'name' => 'Nguyễn Văn A (CEO)',
      'email' => 'ceo@bivaco.com',
      'parent_id' => null,
      'status' => 'active',
      'total_sales' => 1000000000,
      'total_reward' => 0
    ]);

    // ===== CẤP F1: 2 NPP chính =====
    $f1_1 = User::create([
      'name' => 'Trần Thị B (F1 - Distributor)',
      'email' => 'f1_1@bivaco.com',
      'parent_id' => $ceo->id,
      'status' => 'active',
      'total_sales' => 250000000,
      'total_reward' => 0
    ]);

    $f1_2 = User::create([
      'name' => 'Lê Văn C (F1 - Distributor)',
      'email' => 'f1_2@bivaco.com',
      'parent_id' => $ceo->id,
      'status' => 'active',
      'total_sales' => 500000000,
      'total_reward' => 0
    ]);

    // ===== CẤP F2 DƯỚI F1_1 (3 NPP) =====
    // Tổng nhánh Trần Thị B cần >= 250 triệu
    $f2_group1 = [
      ['name' => 'Phạm Thị D (F2)', 'sales' => 80000000],
      ['name' => 'Đỗ Văn E (F2)', 'sales' => 100000000],
      ['name' => 'Ngô Thị H (F2)', 'sales' => 100000000],
    ];

    foreach ($f2_group1 as $index => $data) {
      User::create([
        'name' => $data['name'],
        'email' => "f2_" . (1 + $index) . "@bivaco.com",
        'parent_id' => $f1_1->id,
        'status' => 'active',
        'total_sales' => $data['sales'],
        'total_reward' => 0
      ]);
    }

    // ===== CẤP F2 DƯỚI F1_2 (3 NPP) =====
    // Tổng nhánh Lê Văn C cần >= 250 triệu
    $f2_group2 = [
      ['name' => 'Vũ Thị F (F2)', 'sales' => 85000000],
      ['name' => 'Hoàng Văn G (F2)', 'sales' => 80000000],
      ['name' => 'Bùi Thị I (F2)', 'sales' => 75000000],
    ];

    foreach ($f2_group2 as $index => $data) {
      User::create([
        'name' => $data['name'],
        'email' => "f2_" . (4 + $index) . "@bivaco.com",
        'parent_id' => $f1_2->id,
        'status' => 'active',
        'total_sales' => $data['sales'],
        'total_reward' => 0
      ]);
    }

    // ===== TẠO ORDERS CHO 3 THÁNG GẦN NHẤT =====
    $allUsers = User::all();
    $salesData = [
      $ceo->id => 100000000,
      $f1_1->id => 50000000,
      $f1_2->id => 50000000,
    ];

    // Thêm doanh số F2
    foreach ($f2_group1 as $index => $data) {
      $user = User::where('name', $data['name'])->first();
      $salesData[$user->id] = $data['sales'];
    }

    foreach ($f2_group2 as $index => $data) {
      $user = User::where('name', $data['name'])->first();
      $salesData[$user->id] = $data['sales'];
    }

    $month = now()->month;
    $year = now()->year;

    // Tạo orders cho 3 tháng
    for ($i = 0; $i < 3; $i++) {
      $checkMonth = $month - $i;
      $checkYear = $year;

      if ($checkMonth <= 0) {
        $checkMonth += 12;
        $checkYear -= 1;
      }

      foreach ($allUsers as $user) {
        Order::create([
          'user_id' => $user->id,
          'month' => $checkMonth,
          'year' => $checkYear,
          'amount' => $salesData[$user->id] ?? 0,
          'status' => 'completed'
        ]);
      }
    }
    $this->info('Tạo dữ liệu thành công!');
    $this->info('Chạy lệnh: php artisan reward:calculate để tính thưởng');
  }
}
