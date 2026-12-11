@extends('layouts.admin')
@section('title', 'لوحة الإدارة')

@section('admin-content')
<section class="welcome-panel mb-4">
    <p class="eyebrow">لوحة الإدارة</p>
    <h1>مرحبًا، <bdi>{{ auth()->user()->name }}</bdi></h1>
</section>
<section class="subject-card admin-stat" aria-labelledby="student-count">
    <span class="subject-icon blue"><i class="bi bi-people" aria-hidden="true"></i></span>
    <h2 id="student-count" class="h5">إجمالي الطلاب المسجلين</h2>
    <strong>{{ number_format($studentCount) }}</strong>
</section>
@endsection
