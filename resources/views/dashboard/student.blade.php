@extends('layouts.web12')
@section('title', 'لوحة الطالب')

@section('content')
<div class="container section-space">
    <section class="welcome-panel mb-5">
        <p class="eyebrow">لوحة الطالب</p>
        <h1>مرحبًا، <bdi>{{ auth()->user()->name }}</bdi></h1>
        <p>تعرّف على المواد التي ستدرسها في المنصة.</p>
    </section>
    <section aria-labelledby="student-subjects">
        <h2 id="student-subjects">المواد الدراسية</h2>
        <x-subjects />
    </section>
</div>
@endsection