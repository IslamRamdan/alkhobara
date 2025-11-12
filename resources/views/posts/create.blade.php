@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">إنشاء مدونة جديدة</h3>
            </div>

            <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="title">عنوان المدونة</label>
                        <input type="text" name="title" id="title" class="form-control"
                            placeholder="اكتب العنوان..." required>
                    </div>

                    <div class="form-group">
                        <label for="content">المحتوى</label>
                        <textarea name="content" id="content" class="form-control summernote" rows="5" placeholder="اكتب المحتوى هنا..."
                            required></textarea>
                    </div>


                    <div class="form-group">
                        <label for="image">صورة الغلاف</label>
                        <input type="file" name="image" id="image" class="form-control" accept="image/*"
                            onchange="previewImage(event)">
                    </div>

                    <!-- مربع معاينة الصورة -->
                    <div class="mt-3 text-center">
                        <img id="imagePreview" src="#" alt="معاينة الصورة"
                            style="display: none; max-width: 300px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.2);">
                    </div>

                    <!-- سكريبت المعاينة -->
                    <script>
                        function previewImage(event) {
                            const input = event.target;
                            const preview = document.getElementById('imagePreview');

                            if (input.files && input.files[0]) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    preview.src = e.target.result;
                                    preview.style.display = 'block';
                                }
                                reader.readAsDataURL(input.files[0]);
                            } else {
                                preview.src = '#';
                                preview.style.display = 'none';
                            }
                        }
                    </script>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">حفظ</button>
                    <a href="{{ route('posts.index') }}" class="btn btn-secondary">إلغاء</a>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('styles')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css" rel="stylesheet">
@endpush

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 250,
                toolbar: [
                    ['style', ['style']],
                    ['font', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link', 'picture', 'video']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        });
    </script>
@endpush
