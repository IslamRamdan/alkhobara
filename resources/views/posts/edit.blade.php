@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0"><i class="fas fa-edit"></i> تعديل المدونة</h4>
                        <a href="{{ route('posts.index') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left"></i> رجوع
                        </a>
                    </div>

                    <div class="card-body bg-light">
                        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- العنوان --}}
                            <div class="form-group mb-3">
                                <label for="title" class="font-weight-bold">عنوان المدونة</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="{{ old('title', $post->title) }}" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="image" class="font-weight-bold">صورة المدونة</label>

                                {{-- الصورة القديمة / المعاينة الجديدة --}}
                                <div class="mb-2">
                                    <img id="imagePreview" src="{{ $post->image ? asset('storage/' . $post->image) : '#' }}"
                                        alt="صورة المدونة" class="{{ $post->image ? 'img-thumbnail' : '' }}"
                                        style="max-width: 200px; {{ $post->image ? '' : 'display: none;' }}">
                                </div>

                                <input type="file" name="image" id="image" class="form-control-file"
                                    accept="image/*" onchange="previewImage(event)">
                                {{-- <small class="form-text text-muted">يمكنك تركها فارغة إذا لم ترغب في تغيير الصورة.</small> --}}
                            </div>

                            <script>
                                function previewImage(event) {
                                    const input = event.target;
                                    const preview = document.getElementById('imagePreview');
                                    if (input.files && input.files[0]) {
                                        const reader = new FileReader();
                                        reader.onload = function(e) {
                                            preview.src = e.target.result;
                                            preview.style.display = 'block'; // تظهر الصورة مباشرة
                                        }
                                        reader.readAsDataURL(input.files[0]);
                                    } else {
                                        preview.src = '#';
                                        preview.style.display = 'none';
                                    }
                                }
                            </script>


                            {{-- المحتوى --}}
                            <div class="form-group mb-4">
                                <label for="content" class="font-weight-bold">المحتوى</label>
                                <textarea name="content" id="content" class="form-control" rows="6" required>
                                {{ old('content', $post->content) }}
                            </textarea>
                            </div>

                            {{-- زر الحفظ --}}
                            <div class="text-right">
                                <button type="submit" class="btn btn-success btn-lg px-5">
                                    <i class="fas fa-save"></i> حفظ التعديلات
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

{{-- تضمين مكتبة Summernote --}}
@push('scripts')
    <script>
        $(document).ready(function() {
            $('#content').summernote({
                height: 300,
                lang: 'ar-AR',
                placeholder: 'اكتب محتوى المدونة هنا...',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        });
    </script>
@endpush
