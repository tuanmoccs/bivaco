@extends('layouts.app')
@section('title', 'Thống kê')
@section('content')

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-chart-bar"></i> Thống kê Tổng hợp</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Tổng DS Hệ thống</h6>
                <h3>{{ number_format($totalSystemSales, 0, ',', '.') }} đ</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Quỹ Thưởng (1%)</h6>
                <h3>{{ number_format($totalRewardFund, 0, ',', '.') }} đ</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">NPP Active</h6>
                <h3>{{ $totalActiveUsers }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">NPP Nhận Thưởng</h6>
                <h3>{{ $rewardedUsers }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Top 10 NPP - Doanh số Cao nhất</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Xếp hạng</th>
                            <th>Tên NPP</th>
                            <th>Doanh số</th>
                            <th>% trên tổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topUsers as $index => $user)
                            <tr>
                                <td><strong>#{{ $index + 1 }}</strong></td>
                                <td>{{ $user->name }}</td>
                                <td>{{ number_format($user->orders_sum_amount ?? 0, 0, ',', '.') }} đ</td>
                                <td>{{ $totalSystemSales > 0 ? number_format(($user->orders_sum_amount / $totalSystemSales) * 100, 2) : 0 }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection