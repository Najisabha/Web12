<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        foreach (require resource_path('learning/mysql-topics.php') as $lesson => $topics) {
            $position = 0;
            foreach ($topics as $slug => $topic) {
                DB::table('lesson_topics')->insertOrIgnore([
                    'lesson_slug' => $lesson,
                    'slug' => $slug,
                    'position' => ++$position,
                    'title' => $topic['title'],
                    'page' => $topic['page'],
                    'paragraphs' => json_encode($topic['paragraphs'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'code' => $topic['code'],
                    'result' => $topic['result'],
                    'review' => json_encode($topic['review'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        foreach (require resource_path('learning/mysql-topics.php') as $lesson => $topics) {
            DB::table('lesson_topics')->where('lesson_slug', $lesson)->whereIn('slug', array_keys($topics))->delete();
        }
    }
};
