<?php

use App\Models\StudentPayment;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        StudentPayment::query()
            ->whereHas('student')
            ->whereNotIn('id', function ($query): void {
                $query->select('payment_id')->from('student_notifications')->whereNotNull('payment_id');
            })
            ->with('student:id')
            ->eachById(fn (StudentPayment $payment) => $payment->notifyStudent());
    }

    public function down(): void
    {
        // Retain delivered messages and their read status.
    }
};
