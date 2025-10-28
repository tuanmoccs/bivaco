@extends('layouts.app')
@section('title', 'Danh sách NPP')
@section('content')

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-users"></i> Danh sách Nhà Phân Phối</h2>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">NPP hoạt động</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Tên NPP</th>
                    <th>Email</th>
                    <th>Cấp độ</th>
                    <th>NPP Trực tiếp</th>
                    <th>Tổng Doanh số</th>
                    <th>Tổng Thưởng</th>
                    <th>Danh Hiệu</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->parent_id === null)
                                <span class="badge bg-danger">CEO</span>
                            @else
                                <span class="badge bg-info">F{{ $user->parent ? 1 : 2 }}+</span>
                            @endif
                        </td>
                        <td>{{ $user->children()->count() }}</td>
                        <td>{{ number_format($user->total_sales, 0, ',', '.') }} đ</td>
                        <td>{{ number_format($user->total_reward, 0, ',', '.') }} đ</td>
                        <td>
                            @if($user->title === 'distributor')
                                <span class="badge bg-success">Distributor</span>
                            @else
                                <span class="badge bg-secondary">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('users.show', $user->id) }}" class="btn btn-sm btn-primary btn-custom">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Chưa có dữ liệu</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {{ $users->links() }}
        </div>
    </div>
</div>

@endsection