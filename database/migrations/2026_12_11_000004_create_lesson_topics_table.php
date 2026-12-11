<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_topics', function (Blueprint $table): void {
            $table->id();
            $table->string('lesson_slug', 80);
            $table->string('slug', 80)->unique();
            $table->unsignedInteger('position');
            $table->string('title');
            $table->unsignedSmallInteger('page');
            $table->json('paragraphs');
            $table->text('code')->nullable();
            $table->text('result')->nullable();
            $table->json('review');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['lesson_slug', 'position']);
        });

        foreach (['php-first-page' => 'php-basics-topics', 'php-objects' => 'php-oop-topics'] as $lesson => $file) {
            $position = 0;
            foreach (require resource_path("learning/{$file}.php") as $slug => $topic) {
                DB::table('lesson_topics')->insert([
                    'lesson_slug' => $lesson,
                    'slug' => $slug,
                    'position' => ++$position,
                    'title' => $topic['title'],
                    'page' => $topic['page'],
                    'paragraphs' => json_encode($topic['paragraphs'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'code' => $topic['code'] ?? null,
                    'result' => $topic['result'] ?? null,
                    'review' => json_encode($topic['review'] ?? [], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_topics');
    }
};
