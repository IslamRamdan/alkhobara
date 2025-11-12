<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدونة الخبراء لنقل الأثاث | نصائح لنقل العفش بأمان</title>
    <meta name="description"
        content="مقالات ونصائح احترافية حول كيفية نقل وتغليف الأثاث، واختيار أفضل شركات نقل العفش في الأردن.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="icon" href="{{ asset('images/logo.jpg') }}" type="image/jpg">

</head>

<body>

    <header>
        <div class="container">
            <div class="logo">
                <a href="/#hero">
                    <img src="{{ asset('images/logo-removebg-preview (3).png') }}" alt="شعار الخبراء لنقل الأثاث">
                </a>
            </div>
            <button class="hamburger-menu" aria-label="Toggle Navigation">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>

            <div class="main-nav-wrapper">
                <nav>
                    <ul>
                        <li><a href="/#hero">الرئيسية</a></li>
                        <li><a href="/#services">خدماتنا</a></li>
                        <li><a href="/#about">من نحن</a></li>
                        <li><a href="/#locations">مناطق الخدمة</a></li>
                        <li><a href="/#packing-materials">بيع كراتين ومواد التغليف</a></li>
                        <li><a href="/#faq">الأسئلة الشائعة</a></li>
                        <li class="active-blog"><a href="blog.html">المدونة</a></li>
                        <li><a href="/#contact">اتصل بنا</a></li>
                    </ul>
                </nav>
                <div class="contact-header">
                    <a href="tel:0796320270" class="phone-number">0796320270</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section id="blog-header" class="page-section light-bg" style="padding: 100px 0 50px 0;">
            <div class="container">
                <h1>مدونة الخبراء لنقل الأثاث</h1>
                <p class="section-description" style="margin-bottom: 30px;">مقالات متخصصة ونصائح وإرشادات لنقل عفشك
                    بأمان وبدون إجهاد.</p>
            </div>
        </section>

        <section id="blog-posts" class="page-section">
            <div class="container">
                <div class="posts-grid">

                    @foreach ($posts as $post)
                        <div class="post-card">
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                class="post-image">
                            <div class="post-content">
                                <span class="post-date"><i class="fas fa-calendar-alt"></i>
                                    {{ \Carbon\Carbon::parse($post->created_at)->locale('ar')->translatedFormat('d F Y') }}
                                </span>
                                <h3>{{ $post->title }}</h3>
                                <p> {!! Str::limit($post->content, 150) !!}
                                </p>
                                <a href="{{ route('blog.view', $post->id) }}" class="read-more-btn">قراءة المزيد <i
                                        class="fas fa-arrow-left"></i></a>
                            </div>
                        </div>
                    @endforeach
                </div>

                @php
                    $currentPage = $posts->currentPage();
                    $lastPage = $posts->lastPage();
                @endphp

                <div class="pagination">
                    {{-- زر الرجوع --}}
                    @if ($currentPage > 1)
                        <a href="{{ $posts->url($currentPage - 1) }}">
                            <i class="fas fa-chevron-right"></i> السابق
                        </a>
                    @else
                        <span class="disabled">
                            <i class="fas fa-chevron-right"></i> السابق
                        </span>
                    @endif

                    {{-- أرقام الصفحات --}}
                    @for ($i = 1; $i <= $lastPage; $i++)
                        @if ($i == $currentPage)
                            <a href="{{ $posts->url($i) }}" class="active">{{ $i }}</a>
                        @else
                            <a href="{{ $posts->url($i) }}">{{ $i }}</a>
                        @endif
                    @endfor

                    {{-- زر التالي --}}
                    @if ($currentPage < $lastPage)
                        <a href="{{ $posts->url($currentPage + 1) }}">
                            التالي <i class="fas fa-chevron-left"></i>
                        </a>
                    @else
                        <span class="disabled">
                            التالي <i class="fas fa-chevron-left"></i>
                        </span>
                    @endif
                </div>


            </div>
        </section>
    </main>
    <!-- Floating Contact Buttons (NEW) -->
    <div class="fixed-contact-buttons">
        <!-- WhatsApp Button -->
        <a href="https://wa.me/962796320270" target="_blank" class="floating-btn whatsapp-btn"
            aria-label="تواصل واتساب">
            <i class="fab fa-whatsapp"></i>
        </a>
        <!-- Phone Button -->
        <a href="tel:0796320270" class="floating-btn phone-btn" aria-label="اتصال هاتفي">
            <i class="fas fa-phone-alt"></i>
        </a>
    </div>

    <footer>
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <h3>الخبراء لنقل الأثاث</h3>
                    <p>أفضل شركة نقل عفش في الأردن. نضمن لك نقل آمن، سريع، واقتصادي لجميع أنواع الأثاث.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/khobraamoving" target="_blank"><i
                                class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/khubaramoving" target="_blank"><i
                                class="fab fa-instagram"></i></a>
                        <a href="https://wa.me/962796320270" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="footer-col">
                    <h3>روابط سريعة</h3>
                    <ul>
                        <li><a href="index.html#services">خدماتنا</a></li>
                        <li><a href="index.html#about">من نحن</a></li>
                        <li><a href="index.html#locations">مناطق الخدمة</a></li>
                        <li><a href="index.html#packing-materials">بيع كراتين</a></li>
                        <li><a href="blog.html">المدونة</a></li>
                        <li><a href="index.html#faq">الأسئلة الشائعة</a></li>
                        <li><a href="index.html#contact">اتصل بنا</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h3>اتصل بنا</h3>
                    <p>الهاتف: <a href="tel:0796320270">0796320270</a> | <a href="tel:0796320272">0796320272</a></p>
                    <p>البريد الإلكتروني: <a href="mailto:info@khubaramoving.com">info@khubaramoving.com</a></p>
                    <p>العنوان: عمان، الأردن</p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; <span id="current-year"></span> الخبراء لنقل الأثاث. جميع الحقوق محفوظة.</p>
            </div>
        </div>
    </footer>
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>
