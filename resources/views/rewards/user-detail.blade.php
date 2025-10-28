@extends('layouts.app')
@section('title', 'Chi tiết NPP - ' . $user->name)
@section('content')

<div class="mb-4">
    <a href="{{ route('rewards.index') }}" class="btn btn-secondary btn-custom">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-user"></i> {{ $user->name }}</h2>
        <p class="text-muted">{{ $user->email }}</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">DS Cá Nhân</h6>
                <h4>{{ number_format($personalSales, 0, ',', '.') }} đ</h4>
                <small class="text-success">{{ $personalSales >= 5000000 ? '✓ Đạt' : '✗ Chưa đạt' }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">DS Nhánh</h6>
                <h4>{{ number_format($branchSales, 0, ',', '.') }} đ</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Nhánh Chuẩn</h6>
                <h4>{{ count($qualifiedBranches) }}/2</h4>
                <small class="text-success">{{ count($qualifiedBranches) >= 2 ? '✓ Đạt' : '✗ Chưa đạt' }}</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <h6 class="text-muted">Tổng Thưởng</h6>
                <h4>{{ number_format($user->total_reward, 0, ',', '.') }} đ</h4>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Các Nhánh Chuẩn</h5>
            </div>
            <div class="card-body">
                @if(count($qualifiedBranches) > 0)
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Nhánh F1</th>
                                <th>Doanh Số</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($qualifiedBranches as $branch)
                                <tr>
                                    <td><strong>{{ $branch['user']->name }}</strong></td>
                                    <td>{{ number_format($branch['sales'], 0, ',', '.') }} đ</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">Chưa có nhánh đạt chuẩn</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">Danh sách Con Cháu ({{ count($descendants) }})</h5>
            </div>
            <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                @if(count($descendants) > 0)
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Tên</th>
                                <th>Cấp</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($descendants as $descendant)
                                <tr>
                                    <td>{{ $descendant->name }}</td>
                                    <td>{{ $descendant->parent_id == $user->id ? 'F1' : 'F2+' }}</td>
                                    <td>
                                        <span class="badge {{ $descendant->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($descendant->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-muted">Chưa có con cháu</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection