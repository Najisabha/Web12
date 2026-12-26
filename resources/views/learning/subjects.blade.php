@extends('layouts.web12')
@section('title', 'الموارد الدراسية')

@push('head')
    <link href="{{ asset('web12/learning.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container section-space">
    <header class="page-intro mb-4">
        <span class="page-eyebrow"><i class="bi bi-folder2-open" aria-hidden="true"></i> ملفات ووسائط المنهاج</span>
        <h1>الموارد الدراسية</h1>
        <p>ملفات ووسائط تعليمية يضيفها المشرف لتساعدك في الدراسة.</p>
    </header>
    @if (auth()->user()?->role === \App\Models\User::STUDENT)
        <nav class="learning-filters mb-4" aria-label="تصفية الموارد حسب الوحدة">
            <a class="btn {{ $unit === '' ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('subjects.index') }}" @if($unit === '') aria-current="page" @endif>كل الوحدات</a>
            @foreach ($units as $key => $item)
                <a class="btn {{ $unit === $key ? 'btn-primary' : 'btn-outline-primary' }}" href="{{ route('subjects.index', ['unit' => $key]) }}" @if($unit === $key) aria-current="page" @endif>{{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="row g-3">
            @forelse ($resources as $resource)
                <div class="col-md-6 col-xl-4">
                    <article class="subject-card h-100 d-flex flex-column">
                        <span class="subject-icon indigo"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i></span>
                        <span class="small text-secondary">{{ $units[$resource->unit]['label'] }}</span>
                        <h2 class="h5 mt-2">{{ $resource->title }}</h2>
                        @if (str_starts_with($resource->mime_type, 'image/'))
                            <img class="img-fluid rounded mb-3" src="{{ route('student.resources.preview', $resource) }}" alt="{{ $resource->title }}" loading="lazy">
                        @elseif ($resource->mime_type === 'video/mp4')
                            <video class="w-100 rounded mb-3" controls preload="none" src="{{ route('student.resources.preview', $resource) }}" aria-label="{{ $resource->title }}"></video>
                        @elseif (str_starts_with($resource->mime_type, 'audio/'))
                            <audio class="w-100 mb-3" controls preload="none" src="{{ route('student.resources.preview', $resource) }}" aria-label="{{ $resource->title }}"></audio>
                        @endif
                        @if ($resource->description)<p class="text-break mb-3">{{ $resource->description }}</p>@endif
                        <div class="small text-secondary mt-auto mb-3"><bdi dir="ltr">{{ $resource->original_name }}</bdi> · {{ number_format($resource->size / 1024, 1) }} KB</div>
                        <a class="btn btn-outline-primary align-self-start" href="{{ route('student.resources.download', $resource) }}">تنزيل المورد</a>
                    </article>
                </div>
            @empty
                <div class="col-12"><div class="subject-card text-center py-5">لا توجد موارد منشورة لهذه الوحدة حاليًا.</div></div>
            @endforelse
        </div>
        <div class="mt-4">{{ $resources->links() }}</div>
    @else
        <div class="subject-card">
            <p class="mb-3">سجّل الدخول للاطلاع على الملفات والوسائط التعليمية المتاحة لك.</p>
            <a class="btn btn-primary" href="{{ route('login') }}">تسجيل الدخول</a>
        </div>
    @endif
</div>
@endsection
