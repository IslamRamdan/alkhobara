@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">

                <div class="card shadow-lg border-0">
                    {{-- صورة المقال --}}
                    @if ($post->image)
                        <div class="position-relative">
                            <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top rounded-top"
                                alt="{{ $post->title }}" style="max-height: 420px; object-fit: cover;">

                            <div class="position-absolute w-100 h-100"
                                style="top:0; left:0; background: rgba(0,0,0,0.25); border-radius: .25rem;">
                            </div>

                            <div class="position-absolute text-white p-3" style="bottom: 10px; left: 15px;">
                                <h3 class="mb-0 font-weight-bold">{{ $post->title }}</h3>
                                <small>
                                    <i class="far fa-calendar-alt"></i>
                                    {{ $post->created_at->format('Y-m-d') }}
                                </small>
                            </div>
                        </div>
                    @else
                        <img src="{{ asset('vendor/adminlte/img/default-150x150.png') }}" class="card-img-top rounded-top"
                            alt="No Image" style="max-height: 400px; object-fit: cover;">
                    @endif

                    <div class="card-body" style="background-color: #f8f9fa;">
                        {{-- المحتوى --}}
                        <div class="bg-white p-4 rounded shadow-sm">
                            <div class="card-text" style="line-height: 1.9; font-size: 1.05rem;">
                                {!! $post->content !!}
                            </div>
                        </div>

                        {{-- الأزرار --}}
                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <a href="{{ route('posts.index') }}" class="btn btn-secondary btn-lg px-4">
                                <i class="fas fa-arrow-left"></i> رجوع
                            </a>

                            <div class="d-flex gap-2">
                                {{-- زر عرض الصورة --}}
                                @if ($post->image)
                                    <button type="button" class="btn btn-info btn-lg px-4" data-toggle="modal"
                                        data-target="#imageModal">
                                        <i class="fas fa-image"></i> عرض الصورة
                                    </button>
                                @endif

                                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning btn-lg px-4">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>

                                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-lg px-4"
                                        onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                        <i class="fas fa-trash"></i> حذف
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- نافذة عرض الصورة (Modal) --}}
                @if ($post->image)
                    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel"
                        aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="imageModalLabel">{{ $post->title }}</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body text-center">
                                    <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid rounded shadow-sm"
                                        alt="{{ $post->title }}">
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
@endsection
