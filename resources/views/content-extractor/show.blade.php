@extends('layouts.app')
@section('title', $content->title)
@section('content')

<div class="mb-4">
    <a href="{{ route('extractor.index') }}" class="btn btn-secondary btn-custom">
        <i class="fas fa-arrow-left"></i> Quay lại
    </a>
    <a href="{{ $content->url }}" target="_blank" class="btn btn-info btn-custom">
        <i class="fas fa-external-link-alt"></i> Xem gốc
    </a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <h2>{{ $content->title }}</h2>
        <p class="text-muted">
            <i class="fas fa-globe"></i> {{ $content->source_domain }} | 
            <i class="fas fa-calendar"></i> {{ $content->created_at->format('d/m/Y H:i') }}
        </p>
    </div>
</div>

@if($content->images && count($content->images) > 0)
    <div class="card mb-4">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Hình ảnh ({{ count($content->images) }})</h5>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach($content->images as $image)
                    <div class="col-md-3 mb-3">
                        <div class="card">
                            <img src="{{ $image['url'] }}" class="card-img-top" alt="{{ $image['alt'] }}" style="height: 200px; object-fit: cover;">
                            <div class="card-body">
                                <small>{{ Str::limit($image['alt'], 50) }}</small>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Nội dung chính</h5>
    </div>
    <div class="card-body">
        <article style="line-height: 1.8; font-size: 16px;">
            {!! $content->content !!}
        </article>
    </div>
</div>

@endsection