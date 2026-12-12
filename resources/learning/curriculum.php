<?php

return [
    'php' => [
        'label' => 'PHP',
        'title' => 'لغة PHP',
        'summary' => 'ابدأ بصفحة تعمل على الخادم، ثم استخدم النماذج والدوال والأصناف.',
        'icon' => 'code-slash',
        'tone' => 'indigo',
        'lessons' => require __DIR__.'/php.php',
    ],
    'mysql' => [
        'label' => 'MySQL',
        'title' => 'قواعد البيانات',
        'summary' => 'صمّم الجداول واكتب استعلامات SQL واربطها بموقع تفاعلي.',
        'icon' => 'database',
        'tone' => 'blue',
        'lessons' => require __DIR__.'/mysql-unit.php',
    ],
    'wordpress' => [
        'label' => 'WordPress والاستضافة',
        'title' => 'عولمة الموقع',
        'summary' => 'تعرّف على الخوادم والنشر، ثم أنشئ موقعًا وأدر محتواه في WordPress.',
        'icon' => 'globe2',
        'tone' => 'teal',
        'lessons' => require __DIR__.'/wordpress-unit.php',
    ],
];
