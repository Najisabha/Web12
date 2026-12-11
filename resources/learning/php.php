<?php

return [
    'php-first-page' => [
        'title' => 'أساسيات لغة PHP',
        'summary' => 'من تنزيل XAMPP وكتابة أول صفحة إلى النماذج والشروط والحلقات والدوال والمصفوفات، مع أسئلة الكتاب.',
        'minutes' => 120,
        'pages' => [6, 43],
        'topics' => [],
        'tags' => ['XAMPP', 'Apache', 'htdocs', 'echo', 'print', 'include', 'require'],
        'objectives' => [
            'تشغيل PHP محليًا، وطباعة الناتج، وتقسيم الصفحة إلى ملفات مشتركة.',
            'معالجة مدخلات النماذج وتحديد مسار التنفيذ بالشروط والحلقات.',
            'استخدام الدوال لتنظيم الأوامر والمصفوفات لتنظيم القيم.',
        ],
        'example' => [
            'filename' => 'first-page.php',
            'intro' => 'شغّل الملف عبر خادمك المحلي، ثم اعرض مصدر الصفحة في المتصفح.',
            'code' => <<<'EXAMPLE'
            <?php
            header('Content-Type: text/html; charset=UTF-8');
            echo '<!doctype html><html lang="ar" dir="rtl">';
            echo '<title>مختبر المدرسة</title>';
            echo '<h1>أهلاً بك في مختبر المدرسة</h1>';
            echo '</html>';
            EXAMPLE,
            'result' => 'تظهر الترويسة داخل الصفحة، وتجد في مصدرها وسوم HTML التي ولّدها PHP.',
        ],
        'practice' => [
            'task' => 'ابنِ صفحة تعرض علامات ثلاث مواد من مصفوفة ذات مفاتيح. ضع الترويسة في ملف مستقل، ثم أضف نموذج GET لاختيار مادة ودالة تصنّف نتيجتها إلى ناجح أو يحتاج مراجعة.',
            'hint' => 'استدعِ الترويسة عبر require، واقرأ معرّف المادة من $_GET. افحص وجود المفتاح قبل قراءة العلامة. استعمل foreach لعرض كل المواد عند ترك الاختيار فارغًا.',
            'check' => 'تعرض الصفحة علامة المادة المختارة وتصنيفها، وتعرض المواد كلها بدون اختيار، وتعطي رسالة واضحة عند إرسال مفتاح غير معروف. جرّب علامة تساوي حد النجاح.',
        ],
        'questions' => [
            [
                'prompt' => 'أي طريقة تمرّر الملف إلى خادم الويب حتى ينفّذ أوامر PHP؟',
                'choices' => ['فتح الملف عبر file://', 'فتح عنوان الصفحة عبر http://localhost', 'تغيير امتداده إلى .html'],
                'answer' => 1,
                'why' => 'عنوان localhost يرسل طلب HTTP إلى الخادم المحلي، ومنه إلى مفسّر PHP.',
            ],
        ],
    ],
    'php-objects' => [
        'title' => 'توظيف البرمجة كائنية التوجه في PHP',
        'summary' => 'الصنف والكائن والباني والهدّام والوراثة والتغليف، ثم ترتيب ملفات المشروع ومراجعة الوحدة.',
        'minutes' => 90,
        'pages' => [44, 67],
        'topics' => [],
        'tags' => ['OOP', 'class', 'new', '__construct', '__destruct', 'extends', 'private', 'protected', 'static', 'التغليف', 'الوراثة'],
        'objectives' => ['إنشاء صنف وكائن واستعمال البنّاء لضبط خصائصه.', 'استخدام التغليف وتفسير دور الوراثة والفرق بين -> و::.'],
        'example' => [
            'filename' => 'workshop.php',
            'intro' => 'يحفظ الصنف سعة ورشة ومقاعدها المحجوزة. جرّب الحجز حتى امتلائها.',
            'code' => <<<'EXAMPLE'
            <?php
            class Workshop
            {
                public const DEFAULT_CAPACITY = 2;
                private int $reserved = 0;

                public function __construct(private int $capacity) {}

                public function reserve(): bool
                {
                    if ($this->reserved >= $this->capacity) {
                        return false;
                    }
                    $this->reserved++;
                    return true;
                }
            }

            $workshop = new Workshop(Workshop::DEFAULT_CAPACITY);
            var_dump($workshop->reserve(), $workshop->reserve(), $workshop->reserve());
            EXAMPLE,
            'result' => 'ينجح الحجز الأول والثاني، ثم يُرفض الثالث لأن الورشة ممتلئة.',
        ],
        'practice' => [
            'task' => 'أضف طريقة seatsLeft تعيد السعة المتبقية، ثم أنشئ صنفًا فرعيًا اسمه OnlineWorkshop يضيف طريقة roomName.',
            'hint' => 'احسب السعة ناقص المحجوز داخل الصنف الأب. يستطيع الفرع استعمال الطريقة العامة التي يرثها.',
            'check' => 'عند استخدام سعة 2 وحجز واحد، تعيد seatsLeft الرقم 1 في الصنفين.',
        ],
        'questions' => [
            [
                'prompt' => 'لماذا تُحفظ قيمة reserved كخاصية private؟',
                'choices' => ['حتى تُعدّل مباشرة من أي ملف', 'حتى يضبط تعديلها الصنف عبر شروط الحجز', 'حتى تصبح مساوية للصفر دومًا'],
                'answer' => 1,
                'why' => 'الوصول الخاص يسمح للصنف بالتحقق من السعة كلما جرت محاولة حجز.',
            ],
        ],
    ],
];
