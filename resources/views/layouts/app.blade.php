<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/css/adminlte.min.css') }}">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpg">

    @stack('styles')

</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">

        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i> </a>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        @auth
            <!-- Sidebar -->
            <aside class="main-sidebar sidebar-dark-primary elevation-4">
                <!-- Brand Logo -->
                <a href="{{ url('/home') }}" class="brand-link">
                    <img src="{{ asset('images/logo.jpg') }}" alt="AdminLTE Logo"
                        class="brand-image img-circle elevation-3">
                    <span class="brand-text font-weight-light">شركة الخبراء</span>
                </a>

                <!-- Sidebar -->
                <div class="sidebar">
                    <!-- Sidebar Menu -->
                    <nav class="mt-2">
                        <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                            <li class="nav-item">
                                <a href="{{ url('/home') }}" class="nav-link">
                                    <i class="nav-icon fas fa-home"></i>
                                    <p>الرئيسية</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('posts.create') }}"
                                    class="nav-link {{ request()->is('posts/create') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-pen"></i>
                                    <p>إنشاء مدونة</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('posts.index') }}" class="nav-link">
                                    <i class="nav-icon fas fa-blog"></i>
                                    <p>إدارة المدونات</p>
                                </a>
                            </li>

                        </ul>
                    </nav>
                </div>
                <!-- /.sidebar -->
            </aside>
        @endauth


        <!-- Content Wrapper -->
        <div class="content-wrapper p-3">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer class="main-footer text-center">
            <strong>حقوق النشر &copy; {{ date('Y') }}.</strong> جميع الحقوق محفوظة.
        </footer>

    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Scripts -->
    <script src="{{ asset('vendor/adminlte/js/adminlte.min.js') }}"></script>

    <!-- Bootstrap JS (يجب أن يكون بعد jQuery) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Summernote -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-bs4.min.js"></script>

    @stack('scripts')
</body>

</html>
