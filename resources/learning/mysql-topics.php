<?php

$defineTopic = fn (string $title, int $page, array $paragraphs, ?string $code = null, ?string $result = null, array $review = [], array $syntax = []): array =>
    compact('title', 'page', 'paragraphs', 'code', 'result', 'review', 'syntax');

return [
    'database-model' => require __DIR__.'/mysql-foundations-topics.php',
    'mysql-queries' => require __DIR__.'/mysql-queries-topics.php',
    'interactive-school-project' => require __DIR__.'/mysql-project-topics.php',
];
