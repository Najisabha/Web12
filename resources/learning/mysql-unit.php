<?php

$existing = require __DIR__.'/mysql.php';
$topics = require __DIR__.'/mysql-topics.php';
$lesson = fn (string $slug, array $changes): array => array_replace(
    array_diff_key($existing[$slug], ['sections' => true]),
    ['topics' => []],
    $changes,
);

return [
    'database-model' => $lesson('database-model', [
        'title' => 'مفاهيم أساسية في قواعد البيانات',
        'summary' => 'مناهج قواعد البيانات ومكوّناتها وتصميمها العلائقي، ثم إنشاء قاعدة MySQL وإدارة صلاحياتها وتصديرها واستيرادها.',
        'pages' => [71, 90],
        'example' => [
            'filename' => 'create-school.sql',
            'intro' => 'أنشئ قاعدة التدريب School من تبويب SQL، ثم افحص ظهورها في قائمة قواعد البيانات.',
            'code' => $topics['database-model']['db-create-mysql']['code'],
            'result' => $topics['database-model']['db-create-mysql']['result'],
        ],
    ]),
    'mysql-queries' => $lesson('mysql-queries', [
        'title' => 'إنشاء وإدارة قواعد البيانات',
        'summary' => 'أنواع البيانات والقيود وجمل SQL، والربط بين الجداول، والاتصال بقاعدة البيانات وإدارة سجلاتها باستخدام PHP.',
        'pages' => [91, 119],
        'example' => [
            'filename' => 'school-students.sql',
            'intro' => 'نفّذ الملف في قاعدة school تدريبية خالية من جدول students.',
            'code' => "USE school;\n\n".$topics['mysql-queries']['sql-create-table']['code']."\n\n".$topics['mysql-queries']['sql-insert']['code']."\n\n".$topics['mysql-queries']['sql-select']['code'],
            'result' => 'ينشئ الملف جدول الطلاب، ويضيف صفًا ثم يعرضه.',
        ],
        'practice' => [
            'task' => 'أضف طالبًا آخر واستعلم عن الطلاب الذين بلغوا 17 سنة. غيّر عمر طالب بالمعرّف ثم أعد الاستعلام.',
            'hint' => 'استخدم INSERT للإضافة، ثم WHERE age >= 17 للتصفية وWHERE id = ... للتعديل.',
            'check' => 'تتغير نتيجة الاستعلام عند تعديل عمر السجل المختار.',
        ],
    ]),
    'interactive-school-project' => $lesson('interactive-school-project', [
        'title' => 'الموقع التفاعلي',
        'summary' => 'مراحل بناء موقع تفاعلي، وتصميم قاعدة البيانات ولوحة التحكّم، وإدارة الأقسام والأخبار والطلاب والمستخدمين، والبحث وعرض المحتوى العام.',
        'pages' => [120, 165],
        'example' => [
            'filename' => 'index.php',
            'intro' => 'بعد إنشاء مخطط المشروع وتهيئة config.php، اعرض القائمة والأقسام والأخبار في الصفحة الرئيسية.',
            'code' => $topics['interactive-school-project']['site-public-index']['code'],
            'result' => 'تظهر عناصر القائمة والأقسام وأحدث خمسة أخبار إن توفرت.',
        ],
        'practice' => [
            'task' => 'أضف قسمًا وطالبًا وخبرًا من لوحة التدريب، ثم اعرض الأقسام والأخبار في الصفحة الرئيسية.',
            'hint' => 'ابدأ بالمخطط وملف الاتصال، ثم استخدم أمثلة أقسام المشروع للإضافة والعرض.',
            'check' => 'تصل لوحة الإدارة إلى السجلات بعد تسجيل الدخول، ويقرأ الزائر المحتوى العام.',
        ],
    ]),
];
