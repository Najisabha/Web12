<?php

use App\Learning\Curriculum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_units', function (Blueprint $table) {
            $table->string('slug', 80)->primary();
            $table->string('label');
            $table->string('title');
            $table->text('summary');
            $table->unsignedInteger('position');
            $table->boolean('published')->default(true);
        });
        Schema::create('course_lessons', function (Blueprint $table) {
            $table->string('slug', 80)->primary();
            $table->string('unit', 80);
            $table->foreign('unit')->references('slug')->on('course_units');
            $table->string('title');
            $table->text('summary');
            $table->unsignedInteger('position');
            $table->boolean('published')->default(true);
        });
        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();
            $table->string('lesson', 80);
            $table->foreign('lesson')->references('slug')->on('course_lessons');
            $table->text('prompt');
            $table->json('choices');
            $table->unsignedTinyInteger('answer');
            $table->text('explanation');
            $table->string('level');
            $table->string('source');
            $table->boolean('published')->default(true);
        });
        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('lesson', 80);
            $table->foreign('lesson')->references('slug')->on('course_lessons');
            $table->string('level');
            $table->unsignedInteger('amount');
            $table->unsignedInteger('minutes');
            $table->boolean('published')->default(false);
        });
        Schema::create('exam_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->foreignId('exam_id')->nullable()->constrained();
            $table->string('title');
            $table->string('unit', 80);
            $table->string('lesson', 80);
            $table->json('questions');
            $table->json('answers')->nullable();
            $table->unsignedInteger('total');
            $table->unsignedInteger('correct')->nullable();
            $table->timestamp('started_at');
            $table->timestamp('deadline')->nullable();
            $table->timestamp('submitted_at')->nullable()->index();
        });
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->id();
            $table->string('whatsapp', 15);
            $table->unsignedInteger('minutes');
            $table->text('notice')->nullable();
        });
        DB::table('platform_settings')->insert(['whatsapp' => '970598134332', 'minutes' => 20]);
        $position = 0;
        foreach (require resource_path('learning/curriculum.php') as $key => $unit) {
            DB::table('course_units')->insert([
                'slug' => $key, 'label' => $unit['label'], 'title' => $unit['title'],
                'summary' => $unit['summary'], 'position' => ++$position,
            ]);
            $order = 0;
            foreach ($unit['lessons'] as $slug => $lesson) {
                DB::table('course_lessons')->insert([
                    'slug' => $slug, 'unit' => $key, 'title' => $lesson['title'],
                    'summary' => $lesson['summary'], 'position' => ++$order,
                ]);
            }
        }
        $this->seedQuestions(app(Curriculum::class));
    }

    public function down(): void
    {
        foreach (['platform_settings', 'exam_attempts', 'exams', 'exam_questions', 'course_lessons', 'course_units'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    private function seedQuestions(Curriculum $curriculum): void
    {
        $practice = require resource_path('learning/exam-practice.php');
        $advanced = ['includes', 'operators', 'textbook-questions', 'destructor', 'overriding', 'scope', 'unit-project'];
        $basic = ['about', 'syntax', 'output', 'types', 'arrays', 'oop-concept', 'inheritance', 'oop-review'];

        foreach ($curriculum->units() as $key => $unit) {
            $questions = $key === 'php' ? [] : require resource_path("learning/{$key}-unit-questions.php");
            foreach ($unit['lessons'] as $slug => $lesson) {
                $items = [];
                foreach ($lesson['topics'] ?? [] as $topic => $data) {
                    if ($check = $data['knowledge_check'] ?? null) {
                        $level = in_array($topic, $advanced, true) ? 'hard' : (in_array($topic, $basic, true) ? 'easy' : 'medium');
                        $items[] = $check + ['level' => $level, 'source' => 'تحقّق من فهمك'];
                    }
                }
                foreach ($practice[$slug]['book'] ?? [] as $number => $level) {
                    $items[] = $questions[$number - 1] + ['level' => $level, 'source' => 'أسئلة الكتاب'];
                }
                foreach ($practice[$slug]['extra'] ?? [] as [$level, $prompt, $choices, $answer, $explanation]) {
                    $items[] = compact('level', 'prompt', 'choices', 'answer', 'explanation') + ['source' => 'تدريب إضافي'];
                }
                foreach ($items as $item) {
                    DB::table('exam_questions')->insert([
                        'lesson' => $slug, 'level' => $item['level'], 'source' => $item['source'],
                        'prompt' => $item['prompt'], 'answer' => $item['answer'],
                        'choices' => json_encode($item['choices'], JSON_THROW_ON_ERROR),
                        'explanation' => $item['explanation'],
                    ]);
                }
            }
        }
    }
};
