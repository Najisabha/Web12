<?php

namespace App\Learning;

use App\Models\LessonTopic;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class Curriculum
{
    public const TEXTBOOK_PAGE_OFFSET = 4;

    private const LEGACY_MYSQL_TOPICS = [
        'mysql-lab-schema' => 'sql-create-table',
        'php-mysql-link' => 'sql-connection',
    ];

    private const LEGACY_WORDPRESS_TOPICS = [
        'wordpress-editorial' => 'wp-settings',
        'wordpress-site-design' => 'wp-themes',
    ];

    public function legacyLesson(string $lesson): ?array
    {
        return match (true) {
            isset(self::LEGACY_MYSQL_TOPICS[$lesson]) => ['mysql-queries', self::LEGACY_MYSQL_TOPICS[$lesson], 'mysql'],
            isset(self::LEGACY_WORDPRESS_TOPICS[$lesson]) => ['wordpress-install', self::LEGACY_WORDPRESS_TOPICS[$lesson], 'wordpress'],
            default => null,
        };
    }

    public function units(): Collection
    {
        $units = $this->definitions(true);
        $topics = LessonTopic::query()->orderBy('position')->orderBy('id')->get()->groupBy('lesson_slug');
        foreach (['mysql-queries' => self::LEGACY_MYSQL_TOPICS, 'wordpress-install' => self::LEGACY_WORDPRESS_TOPICS] as $lesson => $legacyLessons) {
            $lessonTopics = $topics->get($lesson, collect());
            foreach (array_keys($legacyLessons) as $legacy) {
                $lessonTopics = $lessonTopics->concat($topics->get($legacy, collect()));
            }
            $topics->put($lesson, $lessonTopics);
        }

        return $units->map(function (array $unit) use ($topics): array {
            foreach ($unit['lessons'] as $slug => &$lesson) {
                if (isset($lesson['topics']) || $topics->has($slug)) {
                    $lesson['topics'] = $topics->get($slug, collect())->keyBy('slug')->toArray();
                }
            }

            return $unit;
        });
    }

    public function definitions(bool $publishedOnly = false): Collection
    {
        $original = require resource_path('learning/curriculum.php');
        $rows = fn (string $table) => DB::table($table)
            ->when($publishedOnly, fn ($query) => $query->where('published', true))
            ->orderBy('position')->orderBy('slug')->get();
        $lessons = $rows('course_lessons')->groupBy('unit');
        $content = collect($original)->flatMap(fn ($unit) => $unit['lessons']);
        return $rows('course_units')->mapWithKeys(function ($row) use ($original, $lessons, $content) {
            $unit = (array) $row + ($original[$row->slug] ?? ['tone' => 'indigo', 'icon' => 'book']);
            $unit['lessons'] = [];
            foreach ($lessons->get($row->slug, []) as $lesson) {
                $unit['lessons'][$lesson->slug] = (array) $lesson + ($content[$lesson->slug] ?? [
                    'tags' => [], 'objectives' => [$lesson->summary], 'topics' => [],
                ]);
            }
            return [$row->slug => $unit];
        });
    }

    public function textbookExamples(string $lesson): array
    {
        $examples = json_decode(file_get_contents(resource_path('learning/textbook-examples.json')), true, flags: JSON_THROW_ON_ERROR);
        $file = in_array($lesson, ['php-first-page', 'php-objects'], true)
            ? 'php-textbook-examples'
            : 'textbook-example-code';
        $transcriptions = require resource_path("learning/{$file}.php");
        $sections = $examples[$lesson] ?? [];

        foreach ($sections as $heading => $section) {
            foreach ($section as $index => $example) {
                $sections[$heading][$index]['transcription'] = $transcriptions[$example['parts'][0]['image']] ?? null;
            }
        }

        return $sections;
    }

    public function textbookTables(string $lesson, string $topic = 'overview'): array
    {
        $tables = (require resource_path('learning/php-textbook-tables.php'))
            + (require resource_path('learning/mysql-textbook-tables.php'))
            + (require resource_path('learning/wordpress-textbook-tables.php'));

        return $tables[$lesson][$topic] ?? [];
    }

    public function textbookActivities(string $lesson, string $topic): array
    {
        if ($unit = $this->topicResourceUnit($lesson)) {
            return (require resource_path("learning/{$unit}-textbook-activities.php"))[$lesson][$topic] ?? [];
        }

        $file = match ($lesson) {
            'php-first-page' => 'php-textbook-activities',
            'php-objects' => 'oop-textbook-activities',
            default => null,
        };

        return $file === null ? [] : (require resource_path("learning/{$file}.php"))[$topic] ?? [];
    }

    public function syntaxGuides(string $lesson, string $topic): array
    {
        if ($unit = $this->topicResourceUnit($lesson)) {
            return (require resource_path("learning/{$unit}-topics.php"))[$lesson][$topic]['syntax'] ?? [];
        }

        $file = match ($lesson) {
            'php-first-page' => 'php-basics-syntax',
            'php-objects' => 'php-oop-syntax',
            default => null,
        };

        return $file === null ? [] : (require resource_path("learning/{$file}.php"))[$topic] ?? [];
    }

    private function topicResourceUnit(string $lesson): ?string
    {
        return match ($lesson) {
            'database-model', 'mysql-queries', 'interactive-school-project' => 'mysql',
            'web-hosting', 'publish-site', 'wordpress-install' => 'wordpress',
            default => null,
        };
    }

    public function lessons(Collection $units): Collection
    {
        return $units->flatMap(fn (array $unit, string $key) => collect($unit['lessons'])
            ->map(fn (array $lesson, string $slug) => $lesson + ['slug' => $slug, 'unit' => $key]));
    }

    public function search(Collection $lessons, string $query, string $unit): Collection
    {
        $terms = preg_split('/\s+/u', $this->normalize($query), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return $lessons->filter(function (array $lesson) use ($terms, $unit): bool {
            if ($unit !== '' && $lesson['unit'] !== $unit) {
                return false;
            }

            $text = $this->normalize(implode(' ', [
                $lesson['title'], $lesson['summary'], ...$lesson['tags'],
                ...array_column($lesson['topics'] ?? [], 'title'),
            ]));

            foreach ($terms as $term) {
                if (! str_contains($text, $term)) {
                    return false;
                }
            }

            return true;
        });
    }

    private function normalize(string $text): string
    {
        $text = preg_replace('/[\p{Mn}ـ]/u', '', mb_strtolower($text)) ?? '';

        return strtr($text, ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ى' => 'ي']);
    }
}
