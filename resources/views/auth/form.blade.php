@extends('layouts.web12')
@section('title', 'تسجيل الدخول')

@section('content')
<div class="container section-space">
    <section class="auth-card mx-auto" aria-labelledby="auth-title">
        <span class="subject-icon indigo"><i class="bi bi-person" aria-hidden="true"></i></span>
        <h1 id="auth-title">تسجيل الدخول</h1>
        <form method="post" action="{{ route('login.store') }}">
            @csrf
            <x-form-field name="username" label="اسم المستخدم" autocomplete="username" dir="ltr" maxlength="40" :repopulate="false" />
            <x-form-field name="password" label="كلمة المرور" type="password" autocomplete="current-password" />
            <button type="submit" class="btn btn-primary w-100">تسجيل الدخول</button>
        </form>
    </section>
</div>
@endsection
