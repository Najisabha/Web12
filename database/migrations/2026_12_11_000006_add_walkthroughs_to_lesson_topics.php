<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lesson_topics', fn (Blueprint $table) => $table->json('walkthrough')->nullable());

        $original = (require resource_path('learning/php-basics-topics.php'))
            + (require resource_path('learning/php-oop-topics.php'));

        foreach (require resource_path('learning/php-walkthroughs.php') as $slug => [$title, $sections]) {
            $topic = DB::table('lesson_topics')->where('slug', $slug)->whereNull('deleted_at');
            $topic->update(['walkthrough' => json_encode($sections, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)]);
            $topic->where('title', $original[$slug]['title'])->update(['title' => $title]);
        }
    }

    public function down(): void
    {
        Schema::table('lesson_topics', fn (Blueprint $table) => $table->dropColumn('walkthrough'));
    }
};
