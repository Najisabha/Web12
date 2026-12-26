<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->date('expires_at')->nullable();
        });

        Schema::create('student_payments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('users');
            $table->decimal('amount', 12, 2);
            $table->date('paid_at');
            $table->string('note')->nullable();
            $table->timestamps();
            $table->index(['student_id', 'paid_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_payments');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('expires_at'));
    }
};
