<?php

namespace App\Learning;

use App\Models\LessonTopic;
use Illuminate\Support\Collection;

class Curriculum
{
    public const TEXTBOOK_PAGE_OFFSET = 4;

    public function units(): Collection
    {
        $units = $this->definitions();
        $topics = LessonTopic::query()->orderBy('position')->orderBy('id')->get()->groupBy('lesson_slug');

        return $units->map(function (array $unit) use ($topics): array {
            foreach ($unit['lessons'] as $slug => &$lesson) {
                if (isset($lesson['topics']) || $topics->has($slug)) {
                    $lesson['topics'] = $topics->get($slug, collect())->keyBy('slug')->toArray();
                }
            }

            return $unit;
        });
    }

    public function definitions(): Collection
    {
        return collect(require resource_path('learning/curriculum.php'));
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
