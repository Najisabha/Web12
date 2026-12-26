@extends('layouts.admin')
@section('title', 'إشعارات الطلاب')

@section('admin-content')
<section class="auth-card mb-4">
    <h1>إرسال إشعار للطلاب</h1>
    <form method="post" action="{{ route('admin.notifications.send') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="recipient">المستلم</label>
            <select class="form-select" id="recipient" name="recipient" required>
                <option value="all" @selected(old('recipient', $recipient ?? 'all') === 'all')>جميع الطلاب</option>
                @foreach ($students as $student)
                    <option value="{{ $student->id }}" @selected(old('recipient', $recipient) == $student->id)>{{ $student->name }} ({{ $student->username }})</option>
                @endforeach
            </select>
            @error('recipient') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="title">عنوان الإشعار</label>
            <input class="form-control" id="title" name="title" maxlength="150" value="{{ old('title') }}" required>
            @error('title') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <div class="mb-3">
            <label class="form-label" for="body">نص الإشعار</label>
            <textarea class="form-control" id="body" name="body" maxlength="3000" rows="4" required>{{ old('body') }}</textarea>
            @error('body') <p class="field-error">{{ $message }}</p> @enderror
        </div>
        <button class="btn btn-primary" type="submit">إرسال الإشعار</button>
    </form>
</section>
<section class="auth-card">
    <h2>آخر الإشعارات المرسلة</h2>
    @forelse ($notifications as $notification)
        <article class="border-bottom py-3">
            <div class="d-flex flex-wrap justify-content-between gap-2"><strong>{{ $notification->title }}</strong><small>{{ $notification->student?->name }} · {{ $notification->created_at->format('Y-m-d H:i') }}</small></div>
            <p class="mb-0 text-break">{{ $notification->body }}</p>
        </article>
    @empty
        <p>لم تُرسل إشعارات بعد.</p>
    @endforelse
    {{ $notifications->links() }}
</section>
@endsection
