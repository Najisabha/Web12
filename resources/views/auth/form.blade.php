@extends('layouts.web12')

@php
    $register = $mode === 'register';
    $admin = $mode === 'admin';
    $heading = $register ? 'إنشاء حساب طالب' : ($admin ? 'دخول المشرف' : 'دخول الطلاب');
@endphp

@section('title', $heading)

@section('content')
<div class="container section-space">
    <section class="auth-card mx-auto" aria-labelledby="auth-title">
        <span class="subject-icon indigo"><i class="bi {{ $admin ? 'bi-shield-lock' : 'bi-person' }}" aria-hidden="true"></i></span>
        <h1 id="auth-title">{{ $heading }}</h1>
        @if ($register)<p class="text-secondary">استخدم حروفًا لاتينية أو أرقامًا أو شرطة سفلية في اسم المستخدم.</p>@endif
        <form method="post" action="{{ route($register ? 'register.store' : ($admin ? 'admin.login.store' : 'login.store')) }}">
            @csrf
            @if ($register)
                <x-form-field name="name" label="الاسم الكامل" autocomplete="name" maxlength="255" />
            @endif
            <x-form-field name="username" label="اسم المستخدم" autocomplete="username" :repopulate="! $admin" dir="ltr" maxlength="40" />
            <x-form-field name="password" label="كلمة المرور" type="password" :autocomplete="$register ? 'new-password' : 'current-password'" />
            @if ($register)
                <x-form-field name="password_confirmation" label="تأكيد كلمة المرور" type="password" autocomplete="new-password" />
            @endif
            <button type="submit" class="btn btn-primary w-100">{{ $register ? 'إنشاء الحساب' : 'تسجيل الدخول' }}</button>
        </form>
        @unless ($admin)
            <a class="auth-link" href="{{ route($register ? 'login' : 'register') }}">{{ $register ? 'لديك حساب؟ سجّل الدخول' : 'ليس لديك حساب؟ أنشئ حسابًا' }}</a>
        @endunless
    </section>
</div>
@endsection