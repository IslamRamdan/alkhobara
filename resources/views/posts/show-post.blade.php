<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دليل أسعار نقل العفش في عمان والأردن | مدونة الخبراء</title>
    <meta name="description"
        content="تحليل شامل لأهم العوامل التي تحدد تكلفة نقل الأثاث في الأردن، وكيف تحصل على أفضل عرض سعر ممكن.">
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
                        <li class="active-blog"><a href="{{ route('blogs') }}">المدونة</a></li>
                        <li><a href="/#contact">اتصل بنا</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main>
        <section id="article-page" class="page-section " style="padding-top: 50px;">
            <div class="article-header-wrapper light-bg" style="padding: 50px 0;">

                <div class="container article-content">
                    <header class="article-meta">
                        <h1 style="color: #004a99; font-size: 3.5em; margin-bottom: 20px;">{{ $post->title }}</h1>
                        <span class="post-date"><i class="fas fa-calendar-alt"></i> تاريخ النشر:
                            {{ \Carbon\Carbon::parse($post->created_at)->locale('ar')->translatedFormat('d F Y') }}
                        </span>
                    </header>

                    <img src="{{ asset('storage/' . $post->image) }}" alt="صورة توضيحية لعاملين ينقلون الأثاث"
                        title="خدمة نقل أثاث بأسعار تنافسية في الأردن">
                    <div class=""> {!! Str::limit($post->content) !!}
                    </div>
                    <p style="text-align: center; font-style: italic; font-size: 1.3em; margin-top: 50px;">
                        <i class="fas fa-quote-right" style="margin-left: 10px; color: #007bff;"></i>
                        "هدفنا هو أفضل سعر مقابل أعلى جودة. لا تتردد في طلب عرض سعر تفصيلي ومجاني الآن."
                    </p>

                    <p>في الخبراء، نقدم أسعاراً تنافسية مع جودة خدمة لا تقبل المساومة. <a href="/#contact">اتصل
                            بنا للحصول على عرض سعر مجاني ودقيق</a> يلبي احتياجات نقلتك.</p>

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
                        <li><a href="/#services">خدماتنا</a></li>
                        <li><a href="/#about">من نحن</a></li>
                        <li><a href="/#locations">مناطق الخدمة</a></li>
                        <li><a href="/#packing-materials">بيع كراتين</a></li>
                        <li><a href="{{ route('blogs') }}">المدونة</a></li>
                        <li><a href="/#faq">الأسئلة الشائعة</a></li>
                        <li><a href="/#contact">اتصل بنا</a></li>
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
