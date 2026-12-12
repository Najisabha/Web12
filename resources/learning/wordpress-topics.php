<?php

$defineTopic = fn (string $title, int $page, array $paragraphs, array $review = [], array $syntax = []): array =>
    compact('title', 'page', 'paragraphs', 'review', 'syntax');

return [
    'web-hosting' => require __DIR__.'/wordpress-hosting-topics.php',
    'publish-site' => require __DIR__.'/wordpress-publishing-topics.php',
    'wordpress-install' => require __DIR__.'/wordpress-cms-topics.php',
];
