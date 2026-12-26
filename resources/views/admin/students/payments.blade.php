@extends('layouts.admin')
@section('title', 'فواتير ودفعات الطالب')

@section('admin-content')
<section class="auth-card mb-4">
    <h1>فواتير ودفعات {{ $student->name }}</h1>
    <p>إجمالي المدفوع: <strong dir="ltr">{{ number_format((float) $total, 2) }}</strong></p>
    <form method="post" action="{{ route('admin.students.payments.store', $student) }}">
        @csrf
        <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label" for="amount">المبلغ المدفوع</label><input class="form-control" id="amount" name="amount" type="number" min="0.01" step="0.01" value="{{ old('amount') }}" required>@error('amount')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="paid_at">تاريخ الدفعة</label><input class="form-control" id="paid_at" name="paid_at" type="date" value="{{ old('paid_at', today()->toDateString()) }}" required>@error('paid_at')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div class="col-md-4"><label class="form-label" for="note">ملاحظة أو رقم الفاتورة</label><input class="form-control" id="note" name="note" maxlength="255" value="{{ old('note') }}">@error('note')<p class="field-error">{{ $message }}</p>@enderror</div>
        </div>
        <button class="btn btn-primary" type="submit">تسجيل الدفعة</button>
        <a class="btn btn-outline-primary" href="{{ route('admin.students.index') }}">العودة للطلاب</a>
    </form>
</section>
<section class="auth-card">
    <h2>سجل الدفعات</h2>
    @forelse ($payments as $payment)
        <div class="border-bottom py-3 d-flex flex-wrap align-items-center gap-3">
            <strong dir="ltr">{{ number_format((float) $payment->amount, 2) }}</strong>
            <time dir="ltr" datetime="{{ $payment->paid_at->toDateString() }}">{{ $payment->paid_at->toDateString() }}</time>
            <span>{{ $payment->note }}</span>
            <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.students.payments.receipt', [$student, $payment]) }}" aria-label="عرض وصل استلام الدفعة رقم {{ $payment->id }}"><i class="bi bi-receipt" aria-hidden="true"></i> وصل استلام</a>
            <form class="ms-auto" method="post" action="{{ route('admin.students.payments.destroy', [$student, $payment]) }}" onsubmit="return confirm('تأكيد حذف هذه الدفعة؟')">
                @csrf @method('DELETE')
                <input type="hidden" name="confirmed" value="yes">
                <button class="btn btn-outline-danger btn-sm" type="submit">حذف الدفعة</button>
            </form>
        </div>
    @empty
        <p>لا توجد دفعات مسجلة.</p>
    @endforelse
    {{ $payments->links() }}
</section>
@endsection
