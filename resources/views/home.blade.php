@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h1 class="mb-4 text-center">أحدث المدونات</h1>

        <div class="row">
            @forelse($posts as $post)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        @if ($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top"
                                style="height:200px; object-fit:cover;" alt="{{ $post->title }}">
                        @else
                            <img src="{{ asset('vendor/adminlte/img/default-150x150.png') }}" class="card-img-top"
                                style="height:200px; object-fit:cover;" alt="No Image">
                        @endif
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $post->title }}</h5>
                            <p class="card-text">{!! Str::limit(strip_tags($post->content), 80) !!}</p>
                            <a href="{{ route('posts.show', $post->id) }}" class="btn btn-primary mt-auto">اقرأ المزيد</a>
                        </div>
                        <div class="card-footer text-muted">
                            {{ $post->created_at->format('Y-m-d') }}
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted">لا توجد مدونات هذا بعد.</p>
                </div>
            @endforelse
        </div>

    </div>
@endsection
