<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_notifications', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('users');
            $table->foreignId('payment_id')->nullable()->constrained('student_payments')->nullOnDelete();
            $table->string('title', 150);
            $table->text('body');
            $table->string('type', 20)->default('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['student_id', 'read_at', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_notifications');
    }
};
