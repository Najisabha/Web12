@extends('layouts.web12')
@section('title', 'تسجيل الدخول')

@section('content')
<div class="container login-wrap">
    <div class="login-panel">
    <section class="login-form" aria-labelledby="auth-title">
        <h1 id="auth-title">تسجيل الدخول</h1>
        <p>أهلًا بعودتك إلى <bdi>Web12</bdi></p>
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <x-form-field name="username" label="اسم المستخدم" icon="person" autocomplete="username" dir="ltr" maxlength="40" :repopulate="false" />
            <x-form-field name="password" label="كلمة المرور" icon="lock" type="password" autocomplete="current-password" />
            <a class="forgot-link" href="https://wa.me/{{ DB::table('platform_settings')->value('whatsapp') }}" target="_blank" rel="noopener noreferrer" aria-label="نسيت كلمة المرور؟ تواصل عبر واتساب">
                <i class="bi bi-whatsapp" aria-hidden="true"></i> نسيت كلمة المرور؟
            </a>
            <button type="submit" class="btn btn-primary w-100">تسجيل الدخول <i class="bi bi-arrow-left" aria-hidden="true"></i></button>
        </form>
    </section>
    <aside class="login-art" aria-hidden="true">
        <svg viewBox="0 0 320 206" fill="none">
            <circle cx="160" cy="103" r="98" stroke="#ffffff30" stroke-dasharray="4 7"/>
            <g transform="rotate(-5 160 103)">
                <rect x="50" y="32" width="220" height="146" rx="16" fill="#101d48" stroke="#91aafa" stroke-width="2"/>
                <path d="M50 61H270" stroke="#425689"/>
                <circle cx="68" cy="47" r="4" fill="#ff9584"/><circle cx="81" cy="47" r="4" fill="#ffd489"/><circle cx="94" cy="47" r="4" fill="#59e6c4"/>
                <g stroke-width="7" stroke-linecap="round">
                    <path d="M76 84h28m-10 36h42m9-18h53M76 156h30" stroke="#b49aff"/>
                    <path d="M118 84h42m-11 36h73M94 138h20" stroke="#60e9d1"/>
                    <path d="M94 102h36m-2 36h47" stroke="#91adff"/>
                </g>
            </g>
            <g transform="rotate(9 258 58)">
                <rect x="220" y="21" width="76" height="74" rx="18" fill="#eef4ff"/>
                <path d="M244 49l-10 9 10 9m28-18 10 9-10 9m-10-24-8 30" stroke="#344ac2" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
            </g>
            <circle cx="57" cy="151" r="29" fill="#59e6c4"/>
            <path d="M45 151l8 8 16-17" stroke="#103776" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
        <strong>تعلّم تطوير الويب</strong>
        <span dir="ltr">PHP &nbsp; · &nbsp; MySQL &nbsp; · &nbsp; WordPress</span>
    </aside>
    </div>
</div>
@endsection
