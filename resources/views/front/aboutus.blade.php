@extends('front.layout.master')

@section('content')

    <!-- Hero Section -->
    <section class="py-5" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('{{ asset('front/assets/images/about-hero.jpg') }}') no-repeat center center/cover; color: white;">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 text-center text-lg-end">
                    <h1 class="display-4 fw-bold mb-4">درباره کلمبیا ایران</h1>
                    <p class="lead">مجموعه منتخب محصولات اصل برند معتبر Columbia در ایران</p>
                </div>
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <img src="{{asset('front/assets/columbia-brand.png')}}" alt="لوگو کلمبیا" class="img-fluid" style="max-height: 200px;">
                </div>
            </div>
        </div>
    </section>

    <!-- About Brand Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center flex-row-reverse flex-lg-row">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4 text-primary">تاریخچه برند کلمبیا</h2>
                    <p class="lead text-muted">
                        برند کلمبیا (Columbia Sportswear) یک شرکت آمریکایی معتبر در زمینه پوشاک و تجهیزات فضای باز است که در سال ۱۹۳۸ در پورتلند اورگن تأسیس شد. این برند از یک شرکت کوچک توزیع کلاه آغاز به کار کرد و نام آن از رودخانه کلمبیا در نزدیکی محل تأسیس گرفته شده است.
                    </p>
                    <p class="lead text-muted">
                        خانواده لامفروم این شرکت را خریداری کردند و تحت رهبری گرت بویل (معروف به "مادر سخت‌گیر") به یک برند جهانی تبدیل شد. کلمبیا با نوآوری‌هایی مانند فناوری‌های ضدآب، عایق حرارتی و حفاظت در برابر شرایط سخت آب و هوایی، همواره بر کیفیت، دوام و عملکرد تمرکز داشته است.
                    </p>
                </div>
                <div class="col-lg-6 text-center mb-4 mb-lg-0">
                    <img src="{{asset('front/assets/history.jpg')}}" alt="تاریخچه کلمبیا" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Products & Values Section -->
    <section class="py-5">
        <div class="container">
            <h2 class="text-center display-5 fw-bold mb-5">محصولات و ارزش‌های کلمبیا</h2>
            <div class="row g-4">
                <div class="col-md-4 text-center">
                    <img src="{{asset('front/assets/bagg.jpg')}}" alt="کوله پشتی کلمبیا" class="img-fluid rounded shadow mb-3" style="height: 300px; object-fit: cover;">
                    <h4>کوله‌پشتی‌های حرفه‌ای و مقاوم</h4>
                </div>
                <div class="col-md-4 text-center">
                    <img src="{{asset('front/assets/jacket.jpg')}}" alt="کاپشن کلمبیا" class="img-fluid rounded shadow mb-3" style="height: 300px; object-fit: cover;">
                    <h4>کاپشن و لباس‌های ضدآب و گرم</h4>
                </div>
                <div class="col-md-4 text-center">
                    <img src="{{asset('front/assets/shoes.jpg')}}" alt="کفش کلمبیا" class="img-fluid rounded shadow mb-3" style="height: 300px; object-fit: cover;">
                    <h4>کفش‌های کوهنوردی و فضای باز</h4>
                </div>
            </div>
            <div class="mt-5">
                <p class="lead text-center text-muted">
                    سبد محصولات کلمبیا شامل انواع کاپشن، کفش، کوله‌پشتی، لباس‌های فنی و تجهیزات فضای باز می‌شود. این برند با تمرکز بر نوآوری‌های پیشرفته مانند Omni-Heat، Omni-Tech و OutDry، محصولاتی ماندگار و قابل اعتماد برای فعالیت‌های ماجراجویانه، کوهنوردی، ماهیگیری و زندگی روزمره ارائه می‌دهد. کلمبیا تجسمی از کیفیت ممتاز، نوآوری و اصالت آمریکایی است و به حفظ محیط زیست و توسعه پایدار نیز توجه ویژه‌ای دارد.
                </p>
            </div>
        </div>
    </section>

    <!-- Iran Representative Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="display-5 fw-bold mb-4 text-success">مجموعه کلمبیا در ایران</h2>
                    <p class="lead text-muted">
                        مجموعه کلمبیا ایران با افتخار مجموعه‌ای منتخب از محصولات اصل Columbia را ارائه می‌دهد تا تجربه‌ای متفاوت از راحتی، دوام و استایل لوکس را برای شما فراهم کنیم.
                    </p>
                    <p class="lead text-muted">
                        ما متعهد به ارائه محصولات اورجینال با ضمانت اصالت کالا هستیم و ارسال رایگان به سراسر کشور داریم. کلمبیا انتخاب کسانی است که به کیفیت برتر رضایت می‌دهند، نه کمتر.
                    </p>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{asset('front/assets/adventure.jpg')}}" alt="ماجراجویی در کوهستان" class="img-fluid rounded shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5 text-center" style="background-color: #000; color: white;">
        <div class="container">
            <h2 class="display-5 fw-bold mb-4">آماده ماجراجویی هستید؟</h2>
            <a href="{{ route('home.index') }}" class="btn btn-warning btn-lg px-5 py-3">مشاهده محصولات</a>
        </div>
    </section>

@endsection
