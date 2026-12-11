@extends('layouts.web12')

@section('content')
<section class="hero">
    <div class="container">
        <div class="row align-items-center gy-5">
            <div class="col-lg-7">
                <p class="eyebrow"><i class="bi bi-mortarboard" aria-hidden="true"></i> الصف الثاني عشر</p>
                <h1>تعلّم بناء مواقع الويب<br><span>خطوة بخطوة</span></h1>
                <p class="hero-description">منصة تعليمية عربية تجمع برمجة الويب وقواعد البيانات وإدارة المحتوى في مكان واحد.</p>
                <div class="d-flex flex-wrap gap-2">
                    @guest
                        <a class="btn btn-primary btn-lg" href="{{ route('register') }}">إنشاء حساب طالب <i class="bi bi-arrow-left" aria-hidden="true"></i></a>
                        <a class="btn btn-outline-primary btn-lg" href="{{ route('login') }}">دخول الطلاب</a>
                    @else
                        <a class="btn btn-primary btn-lg" href="{{ route(auth()->user()->dashboardRoute()) }}">لوحة التحكم</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual" dir="ltr" aria-hidden="true">
                    <div class="visual-bar"><span></span><span></span><span></span></div>
                    <div class="visual-main"><i class="bi bi-code-square"></i></div>
                    <div class="visual-subjects"><span>PHP</span><span>MySQL</span><span>WordPress</span></div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="container section-space" id="subjects" aria-labelledby="subjects-title">
    <h2 id="subjects-title">المواد الدراسية</h2>
    <x-subjects />
</section>
@endsection