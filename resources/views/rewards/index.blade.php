@extends('layouts.app')
@section('title', 'Thưởng Đồng Chia')
@section('content')

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-trophy"></i> Quản lý Thưởng Đồng Chia</h2>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Tổng Quỹ Thưởng</h6>
                <h3>{{ number_format($totalRewardFund, 0, ',', '.') }} đ</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">NPP Đủ Điều Kiện</h6>
                <h3>{{ $qualifiedCount }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Thưởng/NPP</h6>
                <h3>{{ $qualifiedCount > 0 ? number_format($totalRewardFund / $qualifiedCount, 0, ',', '.') : 0 }} đ</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Danh sách Thưởng</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>NPP</th>
                    <th>Email</th>
                    <th>Thưởng Nhận</th>
                    <th>Tổng Thưởng</th>
                    <th>Danh Hiệu</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rewards as $reward)
                    <tr>
                        <td><strong>{{ $reward->user->name }}</strong></td>
                        <td>{{ $reward->user->email }}</td>
                        <td>{{ number_format($reward->reward_amount, 0, ',', '.') }} đ</td>
                        <td>{{ number_format($reward->user->total_reward, 0, ',', '.') }} đ</td>
                        <td>
                            @if($reward->qualified)
                                <span class="badge badge-qualified">Distributor</span>
                            @else
                                <span class="badge badge-unqualified">Chưa đủ</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('rewards.user-detail', $reward->user->id) }}" class="btn btn-sm btn-info btn-custom">
                                <i class="fas fa-eye"></i> Chi tiết
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">Chưa có dữ liệu</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection