<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lesson_topics', function (Blueprint $table): void {
            $table->string('takeaway', 300)->nullable();
            $table->json('knowledge_check')->nullable();
        });

        foreach (require resource_path('learning/php-study-aids.php') as $slug => [$takeaway, $prompt, $choices, $answer, $explanation]) {
            DB::table('lesson_topics')->where('slug', $slug)->whereNull('deleted_at')->update([
                'takeaway' => $takeaway,
                'knowledge_check' => json_encode(compact('prompt', 'choices', 'answer', 'explanation'), JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('lesson_topics', fn (Blueprint $table) => $table->dropColumn(['takeaway', 'knowledge_check']));
    }
};
