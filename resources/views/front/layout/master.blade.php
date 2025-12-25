<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{asset('front/assets/logo-smal.png')}}">
    <link rel="icon" type="image/png" href="{{asset('front/assets/logo-smal.png')}}">

    <!-- برای دستگاه‌های اپل -->
    <link rel="apple-touch-icon" href="{{asset('front/assets/logo-smal.png')}}">
    <!-- Title با پیش‌فرض -->
    <title>@yield('page_title', 'Columbia Iran - تجهیزات حرفه‌ای کوهنوردی و طبیعت‌گردی کلمبیا')</title>

    <!-- Meta Description با پیش‌فرض -->
    <meta name="description" content="@yield('meta_description', 'فروشگاه رسمی کلمبیا ایران | کاپشن، کفش کوهنوردی، کوله‌پشتی و تجهیزات کمپینگ اورجینال با ضمانت اصالت و ارسال رایگان')">

    <!-- سایر متا تگ‌های پایه برای SEO بهتر -->
    <meta name="robots" content="index, follow">
    <meta name="keywords" content="کلمبیا, کاپشن نورث فیس, کفش کوهنوردی, کوله پشتی, تجهیزات کوهنوردی, Columbia Iran">

    <!-- Open Graph پایه (برای اشتراک در شبکه‌های اجتماعی) -->
    <meta property="og:title" content="@yield('page_title', 'Columbia Iran')">
    <meta property="og:description" content="@yield('meta_description', 'تجهیزات حرفه‌ای کوهنوردی و طبیعت‌گردی کلمبیا')">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.fontcdn.ir/fonts/vazir/vazir.css" rel="stylesheet">

    <link rel="stylesheet" href="{{asset('front/assets/style.css')}}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <style>

        #navbar nav ul {
            display: flex !important;
            align-items: center !important;
            gap: 25px !important;
            margin: 0 !important;
            padding: 0 !important;
        }
    </style>
</head>
<body>



<header id="navbar">
    <a href="#" class="logo"><img src="{{asset('front/assets/logo.png')}}" alt="Columbia Iran" style="height: 35px; width: 200px;"></a>
    <div class="navbar-inner">
        <nav >
            <ul>
                <li ><a href="{{route('home.index')}}">صفحه اصلی</a></li>
                <li class="dropdown">
                    <a href="#">محصولات</a>
                    <div class="dropdown-content" >
                        @foreach($menuCategories as $category)
                            <a href="{{route('front.category.show',$category->slug)}}">{{$category->name}}</a>
                        @endforeach


                    </div>
                </li>
                <li><a href="{{route('front.contact.us')}}"> تماس باما</a></li>
                <li><a href="{{route('front.about.us')}}">درباره ما </a></li>
                <li><a href="{{route('front.articles.show')}}">بلاگ</a></li>
                <li><a href="{{route('order.track.form')}}" style="color: red;">پیگری سفارش</a></li>
            </ul>
        </nav>
        <div class="top-icons">
            <a href="{{route('front.search')}}" class="icon-link" aria-label="جستجو" style="text-decoration: none; color: black;margin-left: 20px;" >
                <img src="{{asset('front/assets/search.png')}}" style="height: 28px; width: 28px; margin-bottom: 5px;" >
            </a>

            <a href="{{route('front.cart.list')}}" class="icon-link position-relative" aria-label="سبد خرید" style="text-decoration: none; color: black;">
                <img src="{{asset('front/assets/bag.png')}}">
                <span class="cart-badge badge rounded-pill bg-danger position-absolute top-0 start-0 translate-middle">
        {{ count(session('cart', [])) }}
    </span>
            </a>
        </div>
    </div>
</header>

<!-- <div class="mobile-top-bar">
    <a href="#" class="logo" style="color: black; font-size: 1.5rem;"><img src="assets/logo.png" style="height: 35px; width: 200px;"></a>
    <i class="bi bi-bag" style="font-size: x-large;"></i>
</div> -->

<div class="menu-backdrop" id="backdrop"></div>
<div class="mobile-menu-overlay" id="mobileMenu">
    <div style="display:flex; justify-content:space-between; padding-bottom:20px; border-bottom:1px solid #eee;">
        <h3>منو</h3>
        <button id="closeMenu" style="border:none; background:none; font-size:1.5rem;">✕</button>
    </div>
    <ul style="list-style:none; padding-top:20px;">
        <li style="margin-bottom:20px;">
            <a href="#" id="productsMenu" style="text-decoration:none; color:#333; font-weight:bold;">محصولات</a>
            <ul id="productsDropdown" style="display:none; list-style:none; padding-left: 20px;">

                @foreach($menuCategories as $category)
                   <li><a href="{{route('front.category.show',$category->slug)}}">{{$category->name}}</a></li>
                @endforeach
            </ul>
        </li>
        <li style="margin-bottom:20px;"><a href="{{route('order.track.form')}}" style="text-decoration:none; color:red; font-weight:bold;">پیگیری سفارش</a></li>
        <li style="margin-bottom:20px;"><a href="{{route('front.articles.show')}}" style="text-decoration:none; color:#333; font-weight:bold;">بلاگ</a></li>
        <li style="margin-bottom:20px;"><a href="{{route('front.contact.us')}}" style="text-decoration:none; color:#333; font-weight:bold;">تماس باما</a></li>
        <li style="margin-bottom:20px;"><a href="{{route('front.about.us')}}" style="text-decoration:none; color:#333; font-weight:bold;">درباره ما</a></li>
    </ul>
</div>


<nav class="mobile-bottom-nav">
    <button id="openMenu"><img src="{{asset('front/assets/berger-menu.png')}}" ></button>
    <a href="{{route('home.index')}}"><img src="{{asset('front/assets/house.png')}}" style="height: 28px; width: 28px;" ></a>
    <a href="{{route('front.search')}}"><img src="{{asset('front/assets/search.png')}}" style="height: 28px; width: 28px;"></a>

    <a href="{{route('front.cart.list')}}" class="position-relative">
        <img src="{{asset('front/assets/bag.png')}}">
        <span class="cart-badge badge rounded-pill bg-danger position-absolute top-0 start-0 translate-middle">
        {{ count(session('cart', [])) }}
    </span>
    </a>
</nav>

@yield('content')


<footer class="main-footer">
    <div class="footer-container">

        <div class="footer-column about-col">
            <div class="footer-logo">
                <img src="{{asset('front/assets/logo.png')}}" alt="Logo" >
            </div>
            <p class="footer-desc">
                تجهیزات حرفه‌ای کوهنوردی و طبیعت‌گردی با ضمانت اصالت و کیفیت. همراه شما در تمامی ماجراجویی‌ها.
            </p>
        </div>

        <div class="footer-column">
            <h4>لینک‌های سریع</h4>
            <ul>
                <li><a href="{{route('front.rules')}}">قوانین سایت</a></li>
                <li><a href="{{route('order.track.form')}}">پیگیری سفارش</a></li>
                <li><a href="{{route('front.about.us')}}">درباره ما</a></li>
                <li><a href="{{route('front.contact.us')}}">تماس با ما</a></li>
            </ul>
        </div>

        <div class="footer-column contact-col">
            <h4>ارتباط با ما</h4>
            <ul>
                <li>
                    <span>📍 آدرس:</span>
                    تهران، میدان انقلاب، ابتدای خیابان جمالزاده جنوبی، مجتمع آفتاب، طبقه دهم، واحد ۱۰۱۱
                </li>
                <li>
                    <span>📞 تلفن:</span>
                    <p>   <a href="tel:09123579250">09123579250</a></p>
                 <p> <a href="tel:09361850874">09361850874</a></p>

                </li>
            </ul>
        </div>

        <div class="footer-column">
            <h4>مجوزها و اینماد</h4>

        </div>

    </div>

    <div class="footer-bottom">
        <p>© Columbia Iran 1404-1405 - تمامی حقوق محفوظ است.</p>
    </div>
</footer>

<div class="floating-support">
    <a href="https://wa.me/989123579250" target="_blank"> <img src="{{asset('front/assets/support.png')}}" alt="Support"></a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script>
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
        if (window.innerWidth > 1024) {
            if (window.scrollY > 50) navbar.classList.add('scrolled');
            else navbar.classList.remove('scrolled');
        }
    });

    const openBtn = document.getElementById('openMenu');
    const closeBtn = document.getElementById('closeMenu');
    const menu = document.getElementById('mobileMenu');
    const backdrop = document.getElementById('backdrop');

    function toggleMenu() {
        const isActive = menu.classList.toggle('active');
        backdrop.style.display = isActive ? 'block' : 'none';
        document.body.style.overflow = isActive ? 'hidden' : 'auto';
    }

    openBtn.addEventListener('click', toggleMenu);
    closeBtn.addEventListener('click', toggleMenu);
    backdrop.addEventListener('click', toggleMenu);
    // اینجا برای باز و بسته کردن منوی دراپ‌دان در موبایل
    document.getElementById('productsMenu').addEventListener('click', function(event) {
        event.preventDefault();  // از انجام عملیات پیش‌فرض جلوگیری می‌کند (مثل تغییر صفحه)
        const dropdown = document.getElementById('productsDropdown');

        // بررسی می‌کنیم که آیا دراپ‌دان باز است یا نه
        if (dropdown.style.display === "none" || dropdown.style.display === "") {
            dropdown.style.display = "block";  // اگر بسته بود، آن را باز می‌کنیم
        } else {
            dropdown.style.display = "none";  // اگر باز بود، آن را می‌بندیم
        }
    });

    // برای بستن منو وقتی روی دکمه بستن کلیک می‌شود
    document.getElementById('closeMenu').addEventListener('click', function() {
        document.getElementById('mobileMenu').classList.remove('active');  // مخفی کردن منو
        document.body.style.overflow = 'auto';  // بازگشت به حالت طبیعی اسکرول
    });
    // اینجا برای باز و بسته کردن منوی دراپ‌دان در موبایل با انیمیشن
    document.getElementById('productsMenu').addEventListener('click', function(event) {
        event.preventDefault();  // از انجام عملیات پیش‌فرض جلوگیری می‌کند (مثل تغییر صفحه)
        const dropdown = document.getElementById('productsDropdown');

        // اضافه کردن یا حذف کلاس open برای نمایش و مخفی کردن منو
        dropdown.classList.toggle('open');
    });

    // برای بستن منو وقتی روی دکمه بستن کلیک می‌شود
    document.getElementById('closeMenu').addEventListener('click', function() {
        document.getElementById('mobileMenu').classList.remove('active');  // مخفی کردن منو
        document.body.style.overflow = 'auto';  // بازگشت به حالت طبیعی اسکرول
    });

</script>

<script>
    function startTimer() {
        let timeLeft = 8 * 60 * 60;
        const timerElement = document.getElementById('timer');

        // اگر المان در این صفحه نبود، بقیه تابع اجرا نشود
        if (!timerElement) return;

        const interval = setInterval(() => {
            if (timeLeft <= 0) {
                clearInterval(interval);
                startTimer();
                return;
            }
            timeLeft--;
            const hours = String(Math.floor(timeLeft / 3600)).padStart(2, '0');
            const minutes = String(Math.floor((timeLeft % 3600) / 60)).padStart(2, '0');
            const seconds = String(timeLeft % 60).padStart(2, '0');

            timerElement.textContent = `${hours}:${minutes}:${seconds}`;
        }, 1000);
    }
    window.onload = startTimer;

    // شروع خودکار تایمر
    window.onload = startTimer;
    function updateCartBadge(count) {
        const badges = document.querySelectorAll('.cart-badge');
        badges.forEach(badge => {
            badge.textContent = count;
            // اگر تعداد صفر شد مخفی شود
            if (parseInt(count) > 0) {
                badge.style.display = 'block';
            } else {
                badge.style.display = 'none';
            }
        });
    }
</script>
<script>
 /*   function changeProductImage(element, targetImgId) {
        const newImageUrl = element.getAttribute('data-image');
        const mainImg = document.getElementById(targetImgId);

        if (mainImg && newImageUrl) {
            // افکت محو شدن هنگام تغییر
            mainImg.style.opacity = '0.4';

            setTimeout(() => {
                mainImg.src = newImageUrl;
                mainImg.style.opacity = '1';
            }, 150);
        }

        // تغییر کلاس فعال (Active) بین سواچ‌ها
        const swatches = element.parentElement.querySelectorAll('.swatch');
        swatches.forEach(s => s.classList.remove('active'));
        element.classList.add('active');
    }*/
 function changeProductImage(element, productId) {
     const newImageUrl = element.getAttribute('data-image');

     // پیدا کردن نزدیک‌ترین کارت محصول
     const productCard = element.closest('.product-item');
     // پیدا کردن عکس اصلی فقط داخل همین کارت
     const mainImg = productCard.querySelector('.main-product-img');

     if (mainImg && newImageUrl) {
         mainImg.style.opacity = '0.4';

         setTimeout(() => {
             mainImg.src = newImageUrl;
             mainImg.style.opacity = '1';
         }, 150);
     }

     // تغییر کلاس فعال برای سواچ‌های داخل همین کارت
     const swatches = productCard.querySelectorAll('.swatch');
     swatches.forEach(s => s.classList.remove('active'));
     element.classList.add('active');
 }
</script>
</body>
</html>
