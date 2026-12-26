@extends('layouts.web12')
@section('title', 'الإشعارات')

@section('content')
<div class="container section-space" style="max-width: 850px">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <h1 class="h2 mb-0">الإشعارات</h1>
        @if ($unreadCount > 0)
            <form method="post" action="{{ route('student.notifications.read-all') }}">@csrf<button class="btn btn-outline-primary" type="submit">تحديد الكل كمقروء</button></form>
        @endif
    </div>
    @forelse ($notifications as $notification)
        <article id="notification-{{ $notification->id }}" class="auth-card mb-3 @if (! $notification->read_at) border-primary @endif">
            <div class="d-flex flex-wrap align-items-start justify-content-between gap-2">
                <div><h2 class="h5 mb-1">{{ $notification->title }}</h2><small class="text-secondary" dir="ltr">{{ $notification->created_at->format('Y-m-d H:i') }}</small></div>
                @if (! $notification->read_at)<span class="badge text-bg-primary">جديد</span>@endif
            </div>
            <p class="mt-3 mb-3 text-break">{{ $notification->body }}</p>
            <div class="d-flex flex-wrap gap-2">
                @if ($notification->type === 'payment' && $notification->payment_id)
                    <a class="btn btn-primary btn-sm" href="{{ route('student.payments.receipt', $notification->payment_id) }}">عرض وصل الاستلام</a>
                @endif
                @if (! $notification->read_at)
                    <form method="post" action="{{ route('student.notifications.read', $notification) }}">@csrf<button class="btn btn-outline-primary btn-sm" type="submit">تحديد كمقروء</button></form>
                @endif
            </div>
        </article>
    @empty
        <p class="auth-card">لا توجد إشعارات بعد.</p>
    @endforelse
    {{ $notifications->links() }}
</div>
@endsection
