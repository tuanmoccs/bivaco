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

    // Tạo NPP cấp cao (CEO)
    $ceo = User::create([
      'name' => 'Nguyễn Văn A (CEO)',
      'email' => 'ceo@bivaco.com',
      'parent_id' => null,
      'status' => 'active',
      'total_sales' => 50000000,
      'total_reward' => 0
    ]);

    // Tạo 2 NPP F1
    $f1_1 = User::create([
      'name' => 'Trần Thị B (F1)',
      'email' => 'f1_1@bivaco.com',
      'parent_id' => $ceo->id,
      'status' => 'active',
      'total_sales' => 30000000,
      'total_reward' => 0
    ]);

    $f1_2 = User::create([
      'name' => 'Lê Văn C (F1)',
      'email' => 'f1_2@bivaco.com',
      'parent_id' => $ceo->id,
      'status' => 'active',
      'total_sales' => 25000000,
      'total_reward' => 0
    ]);

    // Tạo F2 dưới F1_1
    $f2_1 = User::create([
      'name' => 'Phạm Thị D (F2)',
      'email' => 'f2_1@bivaco.com',
      'parent_id' => $f1_1->id,
      'status' => 'active',
      'total_sales' => 20000000,
      'total_reward' => 0
    ]);

    $f2_2 = User::create([
      'name' => 'Đỗ Văn E (F2)',
      'email' => 'f2_2@bivaco.com',
      'parent_id' => $f1_1->id,
      'status' => 'active',
      'total_sales' => 15000000,
      'total_reward' => 0
    ]);

    // Tạo F2 dưới F1_2
    $f2_3 = User::create([
      'name' => 'Vũ Thị F (F2)',
      'email' => 'f2_3@bivaco.com',
      'parent_id' => $f1_2->id,
      'status' => 'active',
      'total_sales' => 18000000,
      'total_reward' => 0
    ]);

    $f2_4 = User::create([
      'name' => 'Hoàng Văn G (F2)',
      'email' => 'f2_4@bivaco.com',
      'parent_id' => $f1_2->id,
      'status' => 'active',
      'total_sales' => 16000000,
      'total_reward' => 0
    ]);

    // Tạo orders cho 3 tháng gần nhất
    $users = [$ceo, $f1_1, $f1_2, $f2_1, $f2_2, $f2_3, $f2_4];
    $month = now()->month;
    $year = now()->year;

    $salesData = [
      $ceo->id => 50000000,
      $f1_1->id => 30000000,
      $f1_2->id => 25000000,
      $f2_1->id => 20000000,
      $f2_2->id => 15000000,
      $f2_3->id => 18000000,
      $f2_4->id => 16000000,
    ];

    for ($i = 0; $i < 3; $i++) {
      $checkMonth = $month - $i;
      $checkYear = $year;

      if ($checkMonth <= 0) {
        $checkMonth += 12;
        $checkYear -= 1;
      }

      foreach ($users as $user) {
        Order::create([
          'user_id' => $user->id,
          'month' => $checkMonth,
          'year' => $checkYear,
          'amount' => $salesData[$user->id],
          'status' => 'completed'
        ]);
      }
    }

    $this->info('✓ Tạo dữ liệu thành công!');
    $this->line('');
    $this->info('NPP được tạo:');
    $this->line('1. CEO: ' . $ceo->email . ' - 50tr/tháng');
    $this->line('2. F1 1: ' . $f1_1->email . ' - 30tr/tháng');
    $this->line('3. F1 2: ' . $f1_2->email . ' - 25tr/tháng');
    $this->line('4. F2 1: ' . $f2_1->email . ' - 20tr/tháng');
    $this->line('5. F2 2: ' . $f2_2->email . ' - 15tr/tháng');
    $this->line('6. F2 3: ' . $f2_3->email . ' - 18tr/tháng');
    $this->line('7. F2 4: ' . $f2_4->email . ' - 16tr/tháng');
    $this->line('');
    $this->info('Chạy lệnh: php artisan reward:calculate để tính thưởng');
  }
}
