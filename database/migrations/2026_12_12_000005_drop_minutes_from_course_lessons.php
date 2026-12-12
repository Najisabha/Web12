<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('course_lessons', 'minutes')) {
            Schema::table('course_lessons', function (Blueprint $table) {
                $table->dropColumn('minutes');
            });
        }
    }

    public function down(): void
    {
        Schema::table('course_lessons', function (Blueprint $table) {
            $table->unsignedInteger('minutes')->nullable();
        });
    }
};
