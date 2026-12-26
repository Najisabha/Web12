@extends('layouts.web12')
@section('title', 'إعدادات الحساب')

@section('content')
<div class="container section-space" style="max-width: 760px">
    <h1 class="h2 mb-4">إعدادات الحساب</h1>
    @if (session('status'))
        <div class="alert alert-success" role="status">{{ session('status') }}</div>
    @endif

    <section class="auth-card mb-4">
        <h2 class="h4 mb-3">البيانات الشخصية</h2>
        <form method="post" action="{{ route('student.account.update') }}">
            @csrf
            @method('PATCH')
            <x-form-field name="name" label="الاسم الكامل" autocomplete="name" maxlength="255" :initial="auth()->user()->name" />
            <x-form-field name="username" label="اسم المستخدم" autocomplete="username" dir="ltr" maxlength="40" :initial="auth()->user()->username" />
            <x-form-field name="password_current" label="كلمة المرور الحالية للتأكيد" type="password" autocomplete="current-password" />
            <button class="btn btn-primary" type="submit">حفظ البيانات</button>
        </form>
    </section>

    <section class="auth-card">
        <h2 class="h4 mb-3">تغيير كلمة المرور</h2>
        <form method="post" action="{{ route('student.account.password') }}">
            @csrf
            @method('PATCH')
            <x-form-field name="current_password" label="كلمة المرور الحالية" type="password" autocomplete="current-password" />
            <x-form-field name="password" label="كلمة المرور الجديدة" type="password" autocomplete="new-password" minlength="8" maxlength="72" />
            <x-form-field name="password_confirmation" label="تأكيد كلمة المرور الجديدة" type="password" autocomplete="new-password" minlength="8" maxlength="72" />
            <button class="btn btn-primary" type="submit">تغيير كلمة المرور</button>
        </form>
    </section>
</div>
@endsection
