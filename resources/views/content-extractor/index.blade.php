@extends('layouts.app')
@section('title', 'Trích xuất Nội dung')
@section('content')

<div class="row mb-4">
    <div class="col-md-12">
        <h2><i class="fas fa-link"></i> Trích xuất Nội dung từ URL</h2>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Nhập URL bài viết</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('extractor.extract') }}" method="POST">
            @csrf
            <div class="input-group mb-3">
                <input type="url" name="url" class="form-control form-control-lg" 
                       placeholder="Nhập URL (VD: https://example.com/article)" required>
                <button class="btn btn-primary btn-custom" type="submit">
                    <i class="fas fa-arrow-right"></i> Trích xuất
                </button>
            </div>
            @error('url')
                <div class="alert alert-danger">{{ $message }}</div>
            @enderror
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">Lịch sử Trích xuất ({{ $extractedList->total() }})</h5>
    </div>
    <div class="card-body">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Tiêu đề</th>
                    <th>Domain</th>
                    <th>Hình ảnh</th>
                    <th>Ngày trích xuất</th>
                    <th>Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($extractedList as $item)
                    <tr>
                        <td>
                            <strong>{{ Str::limit($item->title, 40) }}</strong>
                        </td>
                        <td><small class="text-muted">{{ $item->source_domain }}</small></td>
                        <td>
                            <span class="badge bg-info">{{ count($item->images ?? []) }} ảnh</span>
                        </td>
                        <td><small>{{ $item->created_at->format('d/m/Y H:i') }}</small></td>
                        <td>
                            <a href="{{ route('extractor.show', $item->id) }}" class="btn btn-sm btn-primary btn-custom">
                                <i class="fas fa-eye"></i> Xem
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Chưa có dữ liệu</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="d-flex justify-content-center">
            {{ $extractedList->links() }}
        </div>
    </div>
</div>

@endsection