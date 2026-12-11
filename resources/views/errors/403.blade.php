@extends('layouts.web12')
@section('title', 'الوصول مرفوض')
@section('content')
<div class="container section-space">
    <h1>الوصول مرفوض</h1>
    <p>ليس لديك صلاحية للوصول إلى هذه الصفحة.</p>
    @auth <a class="btn btn-primary" href="{{ route(auth()->user()->dashboardRoute()) }}">العودة إلى لوحة التحكم</a> @endauth
</div>
@endsection