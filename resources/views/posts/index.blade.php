@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="card-title">قائمة المدونات</h3>
            <a href="{{ route('posts.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> إضافة مدونة جديدة
            </a>
        </div>

        <div class="row">
            @forelse ($posts as $post)
                <div class="col-md-4 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        {{-- صورة المقال --}}
                        @if ($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}"
                                style="height: 180px; object-fit: cover;">
                        @else
                            <img src="{{ asset('vendor/adminlte/img/default-150x150.png') }}" class="card-img-top"
                                alt="No Image" style="height: 180px; object-fit: cover;">
                        @endif

                        {{-- محتوى الكارد --}}
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ Str::limit($post->title, 40) }}</h5>
                            <p class="card-text text-muted mb-3" style="flex-grow: 1;">
                                {!! Str::limit(strip_tags($post->content), 80) !!}
                            </p>

                            <small class="text-secondary mb-2">
                                <i class="far fa-calendar-alt"></i> {{ $post->created_at->format('Y-m-d') }}
                            </small>

                            <div class="mt-auto">
                                <a href="{{ route('posts.show', $post->id) }}"
                                    class="btn btn-sm btn-info w-100 mb-2">عرض</a>
                                <a href="{{ route('posts.edit', $post->id) }}"
                                    class="btn btn-sm btn-warning w-100 mb-2">تعديل</a>
                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger w-100"
                                        onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="alert alert-info">لا توجد مدونات بعد.</div>
                </div>
            @endforelse
        </div>
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Page navigation">
                {{ $posts->links('pagination::bootstrap-4') }}
            </nav>
        </div>

        <style>
            .pagination {
                margin: 0;
            }

            .pagination .page-link {
                padding: 8px 12px;
                font-size: 14px;
                line-height: 1.2;
            }

            .pagination .page-link svg,
            .pagination .page-link i {
                font-size: 14px;
                width: 14px;
                height: 14px;
            }
        </style>
    </div>
@endsection
