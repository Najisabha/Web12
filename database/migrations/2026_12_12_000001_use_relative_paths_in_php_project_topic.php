<?php

use App\Models\LessonTopic;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    private const REPLACEMENTS = [
        'استخدم مسارًا يعتمد على __DIR__ عند إدراج ملفاته.' => 'استدعِ الملفات من مجلد include بمسارات نسبية.',
        '  includes/' => '  include/',
        "require __DIR__ . '/includes/header.php';" => "include 'include/header.php';",
        "require __DIR__ . '/includes/footer.php';" => "include 'include/footer.php';",
        'includes/header.php؛' => 'include/header.php؛',
    ];

    public function up(): void
    {
        $this->updateProjectTopic(self::REPLACEMENTS);
    }

    public function down(): void
    {
        $this->updateProjectTopic(array_flip(self::REPLACEMENTS));
    }

    private function updateProjectTopic(array $replacements): void
    {
        $topic = LessonTopic::query()->where('lesson_slug', 'php-objects')->where('slug', 'project-structure')->first();

        if ($topic === null) {
            return;
        }

        $topic->paragraphs = array_map(fn (string $paragraph) => strtr($paragraph, $replacements), $topic->paragraphs);
        if ($topic->code !== null) {
            $topic->code = strtr($topic->code, $replacements);
        }

        if ($topic->walkthrough !== null) {
            $topic->walkthrough = array_map(function (array $step) use ($replacements): array {
                foreach (['code', 'answer'] as $field) {
                    if (isset($step[$field])) {
                        $step[$field] = strtr($step[$field], $replacements);
                    }
                }

                return $step;
            }, $topic->walkthrough);
        }

        $topic->save();
    }
};
