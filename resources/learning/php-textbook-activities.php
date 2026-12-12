<?php

$code = fn (string $caption, string $code): array => compact('caption', 'code');
$result = fn (string $result): array => compact('result');

return [
    'about' => [
        1 => ['pages' => [9], 'sequence' => [
            'نظريّ: كيف يمكن استخدام لغة PHP لإنشاء موقع إنترنت تفاعليّ مع المستخدم؟',
        ]],
        2 => ['pages' => [10], 'sequence' => [
            'نظريّ: باستخدام إحدى مصادر المعرفة أبحث في إصدارات لغة PHP، وإضافات الإصدار (7).',
        ]],
    ],
    'output' => [
        3 => ['pages' => [14], 'sequence' => [
            'عمليّ: أنشئ صفحات الإنترنت التالية، باستخدام echo و print:',
            '1- استخدام جملة الطباعة echo: أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه (first.php)، ثمّ أكتب كما يأتي، وألاحظ النتيجة:',
            $code('first.php', <<<'PHP'
            <?php
            echo "<h2>النجاح</h2>";
            echo "الحياة مليئة بالحجارة <br>";
            echo ".....فلا تتعثر بها..... <br>";
            echo ".....بل اجمعها ... <br>";
            echo ".....وابن بها سلمًا.. <br>";
            echo ".... تصعد به نحو النجاح ....";
            ?>
            PHP),
            $result("النجاح\nالحياة مليئة بالحجارة\n..... فلا تتعثر بها .....\n..... بل اجمعها ...\n..... وابن بها سلمًا ..\n.... تصعد به نحو النجاح ...."),
            '2- استخدام جملة الطباعة print: أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه (second.php)، ثمّ أكتب كما يأتي وألاحظ النتائج:',
            $code('second.php', <<<'PHP'
            <?php
            print "<h2>العلم</h2>";
            print "من ذاق ظلمة الجهل <br>";
            print "أدرك أن العلم نور";
            ?>
            PHP),
            $result("العلم\nمن ذاق ظلمة الجهل\nأدرك أن العلم نور"),
        ]],
    ],
    'syntax' => [
        4 => ['pages' => [15], 'sequence' => [
            'عمليّ: أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه، ثمّ أكتب كما يأتي، وألاحظ النتيجة، وأدوّنها:',
            $code('الكود البرمجي', <<<'PHP'
            <?php
            $y = 6 -22 + 40/2;
            echo $y;
            ?>
            PHP),
        ]],
    ],
    'includes' => [
        5 => ['pages' => [16, 17], 'sequence' => [
            'عمليّ: أنشئ صفحة إنترنت تحتوي على قائمة التنقّل الرئيسيّة للموقع، ثمّ أستدعيها بملفّات صفحات الإنترنت الأخرى باستخدام جمل التضمين (include, require)، وألاحظ النتيجة.',
            '1- أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه (menu.php)، ثمّ أكتب كما يأتي:',
            $code('menu.php', <<<'PHP'
            <?php
            echo '<a href="/main.php">الرئيسية</a> -
            <a href="/html.php">HTML</a> -
            <a href="/css.php">CSS</a> -
            <a href="/js.php">JavaScript</a> -
            <a href="/php.php">PHP</a>';
            ?>
            PHP),
            '2- أنشئ ملفًّا جديدًا باسم main.php، وأستدعي ملفّ القائمة (menu.php) كما يأتي:',
            $code('main.php', <<<'PHP'
            <!DOCTYPE html>
            <html dir="rtl">
            <meta charset="utf-8">
            <body>
            <div class="main">
                <?php
                include 'menu.php'
                ?>
                <h1>الصفحة الرئيسية</h1>
            </div>
            </body>
            </html>
            PHP),
            $result("الرئيسية - PHP - JavaScript - CSS - HTML\nالصفحة الرئيسية"),
            '3- أستخدم الدالّة require بدلًا من الدالّة include، لاستدعاء الملفّات وتحميلها وألاحظ النتائج.',
            '4- أستخدم الدالّة include، لاستدعاء ملفّ (noFileExists.php) غير الموجود، وأنفّذ الكود البرمجي الآتي، وألاحظ النتيجة:',
            $code('تجربة include مع ملف غائب', <<<'PHP'
            <!DOCTYPE html>
            <html>
            <body>

            <h1>Welcome to my home page!</h1>
            <?php include 'noFileExists.php';
            echo "I have a $color $car.";
            ?>

            </body>
            </html>
            PHP),
            $result("Welcome to my home page!\nI have a ."),
            '5- أستخدم الدالّة require، لاستدعاء ملفّ (noFileExists.php) غير الموجود، وألاحظ النتيجة.',
        ]],
        6 => ['pages' => [18], 'sequence' => [
            'عمليّ: أنشئ صفحة إنترنت تحتوي على بيت الشعر (وما نيل المطالب بالتمنّي ****** ولكن تؤخذ الدنيا غلابا)، باستخدام لغة PHP، وأستخدم جمل التضمين لأستدعي ملفّ الصفحة بصفحات إنترنت أخرى.',
        ]],
    ],
    'variables' => [
        7 => ['pages' => [19], 'sequence' => [
            'نظريّ: أصنّف أسماء المتغيّرات الآتية إلى اسم متغيّر مسموح، أو غير مسموح تعريفه، مع ذكر السبب:',
            ['table' => 'النشاط 7 • تصنيف أسماء المتغيّرات'],
        ]],
    ],
    'types' => [
        8 => ['pages' => [20], 'sequence' => [
            'عمليّ: معرفة نوع بيانات قيم المتغيّر بلغة PHP.',
            '1- باستخدام الدالّة var_dump(): أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه، ثمّ أكتب كما يأتي:',
            $code('var_dump()', <<<'PHP'
            <?php
            $a = 5.234; // عدد بفاصلة عشرية
            var_dump($a);
            echo "<br>";
            $b = -214; // رقم سالب
            var_dump($b);
            echo "<br>";
            $c = "العلم بالصغر كالنقش بالحجر"; // نصوص
            var_dump($c);
            echo "<br>";
            $boo = true; // قيم منطقية
            var_dump($boo);
            echo "<br>";
            ?>
            PHP),
            $result("float(5.234)\nint(-214)\nstring(49) \"العلم بالصغر كالنقش بالحجر\"\nbool(true)"),
            '2- باستخدام الدالّة gettype(): أستبدلها مكان الدالّة var_dump() في الكود السابق، ثمّ أنفّذ الكود، وألاحظ النتيجة.',
        ]],
    ],
    'constants' => [
        9 => ['pages' => [21], 'sequence' => [
            'عمليّ: أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه، ثمّ أكتب الكود الآتي، وأنفّذه:',
            $code('تعريف الثابتين NAME1 وNAME2', <<<'PHP'
            <?php
            const NAME1 = "User1";
            define("NAME2", "User2");
            echo NAME1."  ".NAME2;
            ?>
            PHP),
            'أعدّل على جملة الطباعة في الكود البرمجي السابق، كما يأتي:',
            $code('تعديل جملة الطباعة', 'echo NAME1."  ".name2;'),
            'ألاحظ حدوث خطأ عند تنفيذ الكود السابق؛ لأنّه تمّ تعريف اسم الثابت NAME2 كحالة حسّاسة لكتابة الحرف case-sensitive.',
            'أعيد تعريف اسم الثابت NAME2 ليصبح غير حسّاس لحالة كتابة الأحرف case-insensitive، كما يأتي:',
            $code('الصيغة الواردة في الكتاب', <<<'PHP'
            <?php
            const NAME1 = "User1";
            define("NAME2", "User2", true);
            echo NAME1."  ".name2;
            ?>
            PHP),
        ]],
    ],
    'operators' => [
        10 => ['pages' => [23], 'sequence' => [
            'عمليّ: أستخدم فيجوال ستوديو كود، وأنشئ ملفًّا جديدًا، وأكتب الكود الآتي، ثمّ أنفّذه، وألاحظ النتيجة:',
            $code('عمليّات تعيين القيم', <<<'PHP'
            <?php
            $a = 40;
            echo $a; echo "<br>";
            $a += 8;
            echo $a; echo "<br>";
            $a -= 6;
            echo $a; echo "<br>";
            $a *= 4;
            echo $a; echo "<br>";
            $a /= 4;
            echo $a; echo "<br>";
            $a %= 4;
            echo $a; echo "<br>";
            $a **= 4;
            echo $a; echo "<br>";
            ?>
            PHP),
        ]],
        11 => ['pages' => [24], 'sequence' => [
            'عمليّ: أستخدم فيجوال ستوديو كود، وأنشئ ملفًّا جديدًا، وأكتب الكود الآتي، ثمّ أنفّذه، وألاحظ النتيجة:',
            $code('عمليّات المقارنة', <<<'PHP'
            <?php
            $a = 12;
            $b = '12';
            var_dump($a == $b); echo "<br>";
            var_dump($a === $b); echo "<br>";
            var_dump($a != $b); echo "<br>";
            var_dump($a <> $b); echo "<br>";
            var_dump($a !== $b); echo "<br>";

            $x = 30;
            $y = 7;
            var_dump($x > $y); echo "<br>";
            var_dump($x < $y); echo "<br>";
            var_dump($x >= $y); echo "<br>";
            var_dump($x <= $y); echo "<br>";
            ?>
            PHP),
            'var_dump: تظهر معلومات عن المتغيّرات، نوعها وقيمتها.',
        ]],
        12 => ['pages' => [25], 'sequence' => [
            'عمليّ: أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه، ثمّ أكتب كما يأتي، وألاحظ النتيجة بعد تنفيذه:',
            $code('الزيادة والنقصان', <<<'PHP'
            <?php
            $a = 44;
            echo ++$a; echo "<br>";
            echo $a++; echo "<br>";
            echo $a; echo "<br>";
            echo --$a; echo "<br>";
            echo $a--; echo "<br>";
            echo $a; echo "<br>";
            ?>
            PHP),
        ]],
        13 => ['pages' => [26], 'sequence' => [
            'عمليّ:',
            'أ- أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه، ثمّ أكتب كما يأتي:',
            $code('العمليّات الحسابيّة', <<<'PHP'
            <?php
            $a = 20; $b = 4;
            echo $a + $b; echo "عملية جمع<br>"; // عملية جمع
            // عملية طرح
            echo $a - $b; echo "عملية طرح <br>";
            // عملية ضرب
            echo $a * $b; echo "عملية ضرب <br>";
            // عملية قسمة
            echo $a / $b; echo "عملية قسمة<br>";
            // عملية Modulus
            echo $a % $b; echo "الباقي <br>";
            // عملية أسية Exponentiation
            echo $a ** $b; echo "<br>";
            echo $a; echo "<br>";
            // بعد تنفيذ عملية جمع تعيين قيمة جديدة للمتغير a
            $a += 2;
            echo $a; echo "<br>";
            // بعد تنفيذ عملية طرح تعيين قيمة جديدة للمتغير a
            $a -= 2; echo $a; echo "<br>";
            ?>
            PHP),
            $result("24 عملية جمع\n16 عملية طرح\n80 عملية ضرب\n5 عملية قسمة\n0 الباقي\n160000\n20\n22\n20"),
            'ب- أبحث عن أكواد أخرى للعمليّات المختلفة بلغة PHP.',
        ]],
    ],
    'forms' => [
        14 => ['pages' => [29], 'sequence' => [
            'عمليّ: أعدّل على المثال السابق باستخدام GET، مع العلم أنّ البيانات تنقل عن طريق الرابط كالآتي:',
            $code('رابط الطلب كما يظهر في الكتاب', 'data.php?name=test&email=test%40test&password=1234&gender=male&country=palestine&football=كرة+القدم'),
            'بعد اختبار الطريقة، هل تُعدّ GET أكثر أمانًا في هذا المثال، ولماذا؟',
        ]],
    ],
    'conditions' => [
        15 => ['pages' => [31], 'sequence' => [
            'عمليّ:',
            'أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه، ثمّ أكتب كما يأتي، وألاحظ النتيجة بعد تنفيذه:',
            $code('العمليّات المنطقيّة', <<<'PHP'
            <?php
            $a = 200; $b = 77;
            if ($a == 200 and $b == 77) {
                echo "ليس الجمال بأثواب تزيننا، إن الجمال جمال العلم والأدب";
                echo "<br>";
            }
            if ($a == 200 or $b == 10) {
                echo "العلم نور";
                echo "<br>";
            }
            if ($a == 200 xor $b == 10) {
                echo "الجهل ظلام";
                echo "<br>";
            }
            if ($a == 200 && $b == 77) {
                echo "بالعلم والأخلاق ترتقي الأمم";
                echo "<br>";
            }
            if ($a == 90 || $b == 77) {
                echo "الضيق مفتاح الفرج";
                echo "<br>";
            }
            if ($a != 28) {
                echo "القناعة كنز لا يفنى";
                echo "<br>";
            }
            ?>
            PHP),
            'أعدّل على قيم المتغيّرات السابقة، وألاحظ النتيجة.',
        ]],
        16 => ['pages' => [31], 'sequence' => [
            'عمليّ: أنفّذ الكود البرمجيّ الآتي، وألاحظ النتيجة:',
            $code('if…else', <<<'PHP'
            <?php
            $time = 15;
            if ($time < 12) {
                echo "صباح الخير";
            } else {
                echo "مساء الخير";
            }
            ?>
            PHP),
        ]],
        17 => ['pages' => [32], 'sequence' => [
            'عمليّ: أنفّذ الكود البرمجيّ الآتي، وألاحظ النتيجة:',
            $code('if…elseif…else', <<<'PHP'
            $avg = 85;
            if ($avg >= 90) {
                echo "ممتاز";
            } elseif ($avg >= 80 && $avg < 90) {
                echo "جيد جدًا";
            } else {
                echo "راسب";
            }
            PHP),
        ]],
        18 => ['pages' => [33], 'sequence' => [
            'عمليّ: أنفّذ الكود البرمجيّ الآتي، ثمّ أكتب قيمًا مختلفة للمتغيّر ($favcolor) وألاحظ النتيجة، وأدوّنها في كلّ مرّة:',
            $code('switch', <<<'PHP'
            <?php
            $favcolor = "green";

            switch ($favcolor) {
                case "red":
                    echo "اللون المفضل هو اللون الأحمر";
                    break;
                case "blue":
                    echo "اللون المفضل هو اللون الأزرق";
                    break;
                case "green":
                    echo "اللون المفضل هو اللون الأخضر";
                    break;
                default:
                    echo "لونك المفضل ليس اللون الأحمر أو الأزرق أو الأخضر";
            }
            PHP),
            $result('اللون المفضل هو اللون الأخضر'),
        ]],
    ],
    'loops' => [
        19 => ['pages' => [34], 'sequence' => [
            'عمليّ:',
            'أ- أكتب الكود البرمجيّ الآتي باستخدام do…while loop، ثمّ أنفّذه، وألاحظ النتيجة:',
            $code('do…while', <<<'PHP'
            <?php
            $y = 2;
            do {
                echo "The number is: $y <br>";
                $y++;
            }
            while ($y <= 10)
            ?>
            PHP),
            $result("The number is: 2\nThe number is: 3\nThe number is: 4\nThe number is: 5\nThe number is: 6\nThe number is: 7\nThe number is: 8\nThe number is: 9\nThe number is: 10"),
            'ب- أعدّل على الكود السابق بأن يبدأ المتغيّر y بالقيمة التي تساوي 11، ثمّ أنفّذ النشاط، وأفسّر النتيجة.',
        ]],
        20 => ['pages' => [35], 'sequence' => [
            'عمليّ:',
            'أكتب الكود البرمجيّ الآتي باستخدام For loop لإظهار الأعداد الزوجيّة المحصورة بين الأعداد من (0) إلى (10)، ثمّ أنفّذه، وألاحظ النتيجة:',
            $code('For loop', <<<'PHP'
            <?php
            for ($z = 0; $z <= 10; $z += 2) {
                echo "The even number is: $z <br>";
            }
            ?>
            PHP),
            $result("The even number is: 0\nThe even number is: 2\nThe even number is: 4\nThe even number is: 6\nThe even number is: 8\nThe even number is: 10"),
        ]],
        21 => ['pages' => [35], 'sequence' => [
            'عمليّ: أعدّل على الكود السابق لطباعة الأعداد الفرديّة.',
        ]],
    ],
    'functions' => [
        22 => ['pages' => [36], 'sequence' => [
            'عمليّ: أعدّل على المثال السابق باستدعاء الدالّة قبلها.',
        ]],
        23 => ['pages' => [37], 'sequence' => [
            'عمليّ:',
            'أ- أكتب الكود البرمجيّ الآتي، وأضيف ($firstname) لجعل الدالّة أكثر مرونة بحيث تطبع نصوصًا نحدّدها عند استدعاء الدالّة، وألاحظ النتيجة:',
            $code('الدالّة مع معامل واحد', <<<'PHP'
            <?php
            username("User1");
            username("User2");
            username("User3");
            function username($firstname) {
                echo "hello $firstname ! <br>";
            }
            ?>
            PHP),
            $result("hello User1 !\nhello User2 !\nhello User3 !"),
            'ب- أضيف مدخلًا جديدًا باسم ($age) للكود البرمجيّ السابق كالآتي:',
            $code('إضافة معامل العمر', <<<'PHP'
            <?php
            username("User1", 18);
            username("User2", 20);
            username("User3", 30);
            function username($firstname, $age) {
                echo "$firstname, $age year old <br>";
            }
            ?>
            PHP),
            $result("User1, 18 year old\nUser2, 20 year old\nUser3, 30 year old"),
        ]],
    ],
    'array-types' => [
        24 => ['pages' => [40], 'sequence' => [
            'عمليّ: أنشئ مصفوفة تحتوي أسماء ثلاثة أنواع سيارات.',
            'الطريقة الأولى: تعيين الفهرس تلقائيًّا (لأنّ المفاتيح دائمًا تبدأ بصفر). أفتح الفيجوال ستوديو كود، وأنشئ ملفًّا جديدًا وأسمّيه، ثمّ أكتب كما يأتي:',
            $code('تعيين الفهرس تلقائيًّا', <<<'PHP'
            <?php
            $cars = array("Volvo", "BMW", "Toyota");
            ?>
            PHP),
            'الطريقة الثانية: تعيين قيمة للفهرس والمفاتيح بشكل يدويّ، كما يأتي:',
            $code('تعيين الفهرس يدويًّا', <<<'PHP'
            <?php
            $cars[0] = "Volvo";
            $cars[1] = "BMW";
            $cars[2] = "Toyota";
            ?>
            PHP),
            'طباعة نصّ يحتوي على قيم المصفوفة، كما يأتي:',
            $code('طباعة القيم', <<<'PHP'
            <?php
            $cars = array("Volvo", "BMW", "Toyota");
            echo "I like " . $cars[0] . ", " . $cars[1] . " and " . $cars[2] . ".";
            ?>
            PHP),
            $result('I like Volvo, BMW and Toyota.'),
        ]],
        25 => ['pages' => [41], 'sequence' => [
            'عمليّ: أستخدم دالّة العدّ count() لمعرفة عدد عناصر المصفوفة $cars.',
            $code('count()', <<<'PHP'
            <?php
            $cars = array("Volvo", "BMW", "Toyota");
            echo count($cars);
            ?>
            PHP),
            $result('3'),
        ]],
        26 => ['pages' => [41], 'sequence' => [
            'عمليّ: أستخدم الحلقة For loop على عناصر المصفوفة $cars لطباعة عناصرها، كما في الكود الآتي:',
            $code('طباعة عناصر المصفوفة بحلقة for', <<<'PHP'
            <?php
            $cars = array("Volvo", "BMW", "Toyota");
            $arrlength = count($cars);

            for ($x = 0; $x < $arrlength; $x++) {
                echo $cars[$x];
                echo "<br>";
            }
            ?>
            PHP),
            $result("Volvo\nBMW\nToyota"),
        ]],
    ],
];
