@extends('layouts.app')
@section('title', 'Chi tiết NPP - ' . $user->name)
@section('content')

<div class="mb-4">
    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-custom">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h2><i class="fas fa-user-circle"></i> {{ $user->name }}</h2>
                <p class="text-muted">{{ $user->email }}</p>
                <hr>
                <table class="table table-sm">
                    <tr>
                        <th width="30%">Trạng thái:</th>
                        <td>
                            <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Danh hiệu:</th>
                        <td>
                            <span class="badge {{ $user->title === 'distributor' ? 'bg-primary' : 'bg-secondary' }}">
                                {{ $user->title === 'distributor' ? 'Distributor' : 'Member' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>NPP Trực tiếp:</th>
                        <td>{{ $user->children()->count() }} người</td>
                    </tr>
                    <tr>
                        <th>Tổng Doanh số:</th>
                        <td><strong class="text-primary">{{ number_format($user->total_sales, 0, ',', '.') }} đ</strong></td>
                    </tr>
                    <tr>
                        <th>Tổng Thưởng:</th>
                        <td><strong class="text-success">{{ number_format($user->total_reward, 0, ',', '.') }} đ</strong></td>
                    </tr>
                    <tr>
                        <th>Cấp tính hiện tại:</th>
                        <td>
                            @if($user->parent_id === null)
                                <span class="badge bg-danger">CEO</span>
                            @else
                                <span class="badge bg-info">Member</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Cấp trên trực tiếp</h5>
            </div>
            <div class="card-body">
                @if($user->parent)
                    <p><strong>{{ $user->parent->name }}</strong></p>
                    <p class="text-muted small">{{ $user->parent->email }}</p>
                    <a href="{{ route('users.show', $user->parent->id) }}" class="btn btn-sm btn-outline-primary">
                        Xem chi tiết
                    </a>
                @else
                    <p class="text-muted">Không có cấp trên (CEO)</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Nhóm Con - F1 & F2+ ({{ count($descendants) }} người)</h5>
            </div>
            <div class="card-body">
                @if(count($descendants) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Tên</th>
                                    <th>Email</th>
                                    <th>Cấp</th>
                                    <th>Doanh số</th>
                                    <th>Trạng thái</th>
                                    <th>Danh hiệu</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($descendants as $index => $descendant)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $descendant->name }}</strong></td>
                                        <td><small>{{ $descendant->email }}</small></td>
                                        <td>
                                            @if($descendant->parent_id === $user->id)
                                                <span class="badge bg-primary">F1</span>
                                            @else
                                                <span class="badge bg-secondary">F2+</span>
                                            @endif
                                        </td>
                                        <td>{{ number_format($descendant->total_sales, 0, ',', '.') }} đ</td>
                                        <td>
                                            <span class="badge {{ $descendant->status === 'active' ? 'bg-success' : 'bg-danger' }}">
                                                {{ ucfirst($descendant->status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $descendant->title === 'distributor' ? 'bg-info' : 'bg-light text-dark' }}">
                                                {{ $descendant->title === 'distributor' ? 'Distributor' : 'Member' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('users.show', $descendant->id) }}" class="btn btn-xs btn-outline-primary" style="padding: 2px 6px; font-size: 12px;">
                                                Xem
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-4">Chưa có con cháu</p>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection