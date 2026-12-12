<?php

$code = fn (string $caption, string $code): array => compact('caption', 'code');
$result = fn (string $result): array => compact('result');

return [
    'class-object' => [
        1 => ['pages' => [49, 50], 'sequence' => [
            'عمليّ: اكتب برنامجًا بسيطًا لتشغيل وإغلاق الإنارة باستخدام البرمجة الكينونيّة.',
            'أشغّل السيرفر، ثمّ أنشئ ملفًّا جديدًا، وأسمّيه على برنامج الفيجوال ستوديو كود، وأكتب كالآتي:',
            $code('Lamp', <<<'PHP'
            <?php
            class Lamp {
                public $isOn = False;
                // الحالة الأولى الإنارة
                function turnOne()
                {
                    $this->$isOn = True;
                }

                // الحالة الثانية الإغلاق
                function turnOf()
                {
                    $this->$isOn = False;
                }

                function displayLightStatus($lamp) {
                    if ($this->$isOn == True) {
                        echo "</br> $lamp : الإنارة مضيئة";
                    } else {
                        echo "</br>$lamp : الإنارة مغلقة";
                    }
                }
            }
            $lamp1 = new Lamp(); // إنشاء كائن من الصنف Lamp
            $lamp2 = new Lamp(); // إنشاء كائن من الصنف Lamp

            $lamp1->turnOf();
            $lamp2->turnOne();

            $lamp1->displayLightStatus("lamp1");
            $lamp2->displayLightStatus("lamp2");
            ?>
            PHP),
            $result("lamp1 : الإنارة مغلقة\nlamp2 : الإنارة مضيئة"),
            'التوضيح:',
            'أنشأت صنفًا (class) سمّيته Lamp.',
            'عرّفت متغيّرًا isOn من نوع Boolean، ويُعدّ خاصيّة للصنف Lamp الذي سيوضّح حال الإنارة.',
            'أنشأت ثلاث دوال:',
            '1- turnOn() لتمثّل وضع تشغيل الإنارة، وأسندت قيمة True للمتغيّر isOn.',
            '2- turnOff() لتمثّل وضع إغلاق الإنارة، وأسندت قيمة False للمتغيّر isOn.',
            '3- displayLightStatus($lamp) وتستقبل اسم الإنارة للتمييز بين الإنارات إذا كان هناك أكثر من إنارة.',
            'خارج الصنف أنشأت كائنين (objects) من الصنف Lamp اسميهما l1، l2 (l1: تعبّر عن الإنارة 1، l2: تعبّر عن الإنارة 2)، وأستطيع إنشاء عدد لا نهائيّ من الكائنات من الصنف نفسه.',
            'عند إنشاء كائن من صنف معيّن أستطيع الوصول لجميع الدوال والمتغيّرات التي في داخل ذلك الصنف، ما دام لم يأخذ صفة private التي سأشرحها لاحقًا، هنا استدعيت الدالّة turnOn() من خلال الكائن l1 لتعطي الإنارة الأولى وضع التشغيل، واستدعيت turnOff() من خلال الكائن l2 لإغلاق الإنارة الثانية، ثمّ استدعيت الدالّة displayLightStatus() من خلال l1 و l2.',
            'للوصول إلى دالّة أو متغيّر داخل الصنف من خلال كائن ما أستخدم (->) بعد الصنف المنشأ.',
            'كلمة this تشير إلى الصنف الحاليّ الذي تقع فيه.',
        ]],
    ],
    'constructor' => [
        2 => ['pages' => [52], 'sequence' => [
            'عمليّ: أعدّل على الكود الآتي لجعل البناء يستقبل قيمتين:',
            $code('Fruit', <<<'PHP'
            <?php
            class Fruit {
                public $name;
                public $color;

                function __construct($name) {
                    $this->name = $name;
                }
                function get_name() {
                    return $this->name;
                }
            }

            $apple = new Fruit("Apple");
            echo $apple->get_name();
            ?>
            PHP),
        ]],
    ],
    'inheritance' => [
        3 => ['pages' => [56], 'sequence' => [
            'نظريّ: أناقش مع زملائي فائدة الوراثة من المثال السابق.',
        ]],
    ],
    'final' => [
        4 => ['pages' => [58], 'sequence' => [
            'عمليّ: اكتب الكود البرمجيّ الآتي ونفّذه ولاحظ النتيجة:',
            '1- استخدم كلمة final لمنع الوراثة من الصنف.',
            $code('final class', <<<'PHP'
            <?php
            final class Fruit {
            }

            class Strawberry extends Fruit {
            }
            ?>
            PHP),
            '2- استعمل كلمة final لمنع إعادة الكتابة.',
            $code('final public function', <<<'PHP'
            <?php
            class Fruit {
                final public function intro() {
                }
            }

            class Strawberry extends Fruit {
                // النتيجة وجود خطأ
                public function intro() {
                }
            }
            ?>
            PHP),
        ]],
    ],
    'encapsulation' => [
        5 => ['pages' => [61], 'sequence' => [
            'عمليّ: أنشئ صنفًا باسم person وأضف إليه الخصائص والأفعال التي في الصورة، وعرّفها بطريقة التغليف:',
            [
                'image' => 'oop-person-activity-61',
                'width' => 561,
                'height' => 471,
                'alt' => 'رسم الصنف Person وخصائص الاسم والجنس والوظيفة والعمر وأربعة كائنات منه',
            ],
        ]],
    ],
    'project-structure' => [
        6 => ['pages' => [62, 63], 'sequence' => [
            'عمليّ: إنشاء مشروع php، كما يأتي:',
            'أولًا- إنشاء مجلّد جديد باسم المشروع، مثلًا (test)، كالآتي:',
            'test',
            'ثانيًا- إنشاء ملفّ أسمّيه index.php، وأكتب فيه كالآتي:',
            $code('index.php', <<<'PHP'
            <!DOCTYPE html>
            <html dir="rtl" lang="ar">
                <head>
                    <meta charset="utf-8"/>
                    <title></title>
                </head>
                <body>
                    <?php
                    include "include/header.php";
                    ?>
                    <hr>
                    <main id="about">
                        <article>
                            <h4></h4>
                            <section>

                            </section>
                        </article>
                    </main>
                    <hr>
                    <main id="msg">
                        <article>
                            <h4></h4>
                            <section>

                            </section>
                        </article>
                    </main>
                    <hr>
                    <main id="p">
                        <article>
                            <h4></h4>
                            <section>

                            </section>
                        </article>
                    </main>
                    <hr>
                    <?php
                    include "include/footer.php";
                    ?>
                </body>
            </html>
            PHP),
            'استدعاء ملفَّي header و footer اللذين سأنشئهما في الخطوات الآتية بواسطة include، ووضع مسار الملفّين.',
            'ثالثًا- عمل مجلّد جديد باسم include، وإنشاء ملفّين باسم (header.php) و (footer.php) كما يأتي:',
            'include: header.php وfooter.php',
            'رابعًا- أكتب في الملفّين الآتي، أو ما يناسب الصفحة المنشأة:',
            $code('header.php', <<<'HTML'
            <header>
                <mark><b> </b></mark>
                <nav>
                    <ul>
                        <li><a href="#about"><strong> </strong></a></li>
                        <li><a href="#msg"><strong> </strong></a></li>
                        <li><a href="#p"><strong> </strong></a></li>
                    </ul>
                </nav>
            </header>
            HTML),
            $code('footer.php', <<<'HTML'
            <footer>
                <span>
                    <small>حقوق النشر محفوظة @ مصدر المعلومات</small>
                </span>
            </footer>
            HTML),
            'خامسًا- اختبار المشروع.',
        ]],
        7 => ['pages' => [64], 'sequence' => [
            'عمليّ: أحوّل النشاط (14) من كتاب الصف الحادي عشر الوحدة الرابعة إلى ملفّ php، وأعمل الترتيبات اللازمة.',
        ]],
    ],
];
