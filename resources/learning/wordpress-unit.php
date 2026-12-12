<?php

$existing = require __DIR__.'/wordpress.php';
$lesson = fn (string $slug, array $changes): array => array_replace(
    array_diff_key($existing[$slug], ['sections' => true]),
    ['topics' => []],
    $changes,
);

return [
    'web-hosting' => $lesson('web-hosting', [
        'title' => 'خادمات الويب ولوحة التحكّم بالموقع الإلكتروني',
        'summary' => 'خادم DNS، وحجز اسم المجال، وأنواع الاستضافة، وإدارة الملفات والبريد الإلكتروني عبر cPanel.',
        'references' => $existing['web-hosting']['references'] + [
            'الهيئة الوطنية الفلسطينية لمسميات الإنترنت' => 'https://pnina.ps/',
            'منافذ الدخول إلى cPanel وWebmail' => 'https://docs.cpanel.net/knowledge-base/accounts/how-to-log-in-to-your-server-or-account/',
        ],
    ]),
    'publish-site' => $lesson('publish-site', [
        'title' => 'حجز اسم مجال ونشر الموقع وتحديثه',
        'summary' => 'مثال الكتاب على النشر في eb2a، ثم تحديث الموقع من لوحة التحكّم ورفع ملفاته بتطبيق FileZilla.',
        'references' => [
            'خطط الاستضافة المعروضة لدى eb2a' => 'https://eb2a.com/hosting',
            'تنزيل FileZilla Client' => 'https://filezilla-project.org/',
        ],
    ]),
    'wordpress-install' => $lesson('wordpress-install', [
        'title' => 'إنشاء موقع من خلال نظام إدارة المحتوى ووردبريس',
        'summary' => 'تثبيت WordPress وإدارة إعداداته ومقالاته ووسائطه وصفحاته وتعليقاته، وتخصيص القالب وقوائم التنقّل.',
        'pages' => [210, 257],
        'tags' => array_values(array_unique(array_merge(
            $existing['wordpress-install']['tags'],
            $existing['wordpress-editorial']['tags'],
            $existing['wordpress-site-design']['tags'],
        ))),
        'objectives' => [
            'تثبيت WordPress وضبط إعدادات الموقع من لوحة التحكم.',
            'نشر مقالة وصفحة، واستخدام الوسائط وإدارة التعليقات.',
            'تخصيص قالب وإنشاء قائمة تنقّل متداخلة واختبارها من واجهة الزائر.',
        ],
        'references' => [
            'تثبيت WordPress' => 'https://developer.wordpress.org/advanced-administration/before-install/howto-install/',
            'شاشات إدارة WordPress' => 'https://wordpress.org/documentation/article/administration-screens/',
            'القوائم في القوالب التقليدية' => 'https://wordpress.org/documentation/article/appearance-menus-screen/',
            'التنقّل في محرّر الموقع' => 'https://wordpress.org/documentation/article/navigation-block/',
        ],
    ]),
];
