<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_resources', function (Blueprint $table): void {
            $table->id();
            $table->string('unit', 80);
            $table->foreign('unit')->references('slug')->on('course_units');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 120);
            $table->unsignedBigInteger('size');
            $table->boolean('published')->default(true);
            $table->timestamps();
            $table->index(['unit', 'published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_resources');
    }
};
