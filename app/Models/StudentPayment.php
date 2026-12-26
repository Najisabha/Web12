<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentPayment extends Model
{
    protected $fillable = ['amount', 'paid_at', 'note'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'paid_at' => 'date'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function notifyStudent(): void
    {
        $this->student->studentNotifications()->firstOrCreate(['payment_id' => $this->id], [
            'title' => 'تم تسجيل دفعتك',
            'body' => 'تم تسجيل دفعة بقيمة '.number_format((float) $this->amount, 2).' بتاريخ '.$this->paid_at->toDateString().'. يمكنك عرض وصل الاستلام من هنا.',
            'type' => 'payment',
        ]);
    }
}
