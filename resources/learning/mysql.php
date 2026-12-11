<?php

return [
    'database-model' => [
        'title' => 'من البيانات إلى النموذج العلائقي',
        'summary' => 'حوّل احتياجًا مدرسيًا إلى جداول ومفاتيح وعلاقات واضحة.',
        'minutes' => 25,
        'pages' => [71, 82],
        'tags' => ['DBMS', 'RDBMS', 'Primary Key', 'Foreign Key', 'علاقات', 'واحد لمتعدد', 'كثير لكثير', '1:N'],
        'objectives' => ['تمييز الحقل والسجل والجدول ودور نظام إدارة قواعد البيانات.', 'تعيين المفاتيح ورسم علاقة واحد لمتعدد وعلاقة متعدد لمتعدد.'],
        'sections' => [
            'كيف ننظّم البيانات؟' => 'يضم الجدول سجلات من النوع نفسه. السجل صف، والحقل عمود يصف قيمة واحدة، مثل عنوان الورشة. يدير DBMS التخزين والاستعلام والصلاحيات. في النموذج العلائقي تنظّم الجداول بيانات مختلفة ويمكن ربطها عبر قيم المفاتيح.',
            'اختيار المفتاح' => 'المفتاح الأساسي يميّز كل سجل دون تكرار. يشير المفتاح الخارجي إلى سجل في الجدول المرتبط، مثل department_id في جدول الورش. يحتفظ جدول الأقسام باسم القسم في مكان واحد ويتيح استعماله عبر أكثر من ورشة.',
            'تحديد عدد الأطراف' => 'ترتبط ورش متعددة بقسم واحد، فتلك علاقة واحد لمتعدد. عندما يستطيع الطالب الانضمام إلى عدة ورش وتضم كل ورشة عدة طلاب، نضيف جدول تسجيلات يربط المعرّفين. ويمكن فرض عدم تكرار الزوج نفسه.',
        ],
        'example' => [
            'filename' => 'relational-model.txt',
            'intro' => 'اقرأ هذا المخطط النصي لمختبر المدرسة وحدّد أين يُحفظ اسم كل كيان.',
            'code' => <<<'EXAMPLE'
            departments (id PK, name)
            workshops   (id PK, department_id FK -> departments.id, title, seats)
            learners    (id PK, name)
            enrollments (learner_id FK -> learners.id, workshop_id FK -> workshops.id)

            departments 1 ---- N workshops
            learners    1 ---- N enrollments N ---- 1 workshops
            enrollments PK: (learner_id, workshop_id)
            EXAMPLE,
            'result' => 'يرتبط كل تسجيل بطالب وورشة، ويمنع المفتاح المركّب تكرار التسجيل نفسه.',
        ],
        'practice' => [
            'task' => 'ارسم نموذجًا لكتب المختبر وإعاراتها. لكل طالب عدة إعارات ويمكن إعارة الكتاب أكثر من مرة عبر الزمن.',
            'hint' => 'أنشئ جدول إعارات له معرّف مستقل وتاريخ بداية. اربطه بجدولي الطلاب والكتب.',
            'check' => 'تستطيع تحديد الطالب والكتاب لكل عملية، والاحتفاظ بإعارتين للطالب والكتاب نفسيهما في تاريخين مختلفين.',
        ],
        'questions' => [
            [
                'prompt' => 'أين تضع معرّف القسم في علاقة القسم مع الورش؟',
                'choices' => ['داخل كل ورشة كمفتاح خارجي', 'داخل اسم القسم كمجموعة نصية', 'في كل عنوان ورشة بدل معرفها'],
                'answer' => 0,
                'why' => 'يتكرر معرف القسم في جانب المتعدد، وبذلك تُربط ورش مختلفة بالقسم نفسه.',
            ],
        ],
    ],
    'mysql-lab-schema' => [
        'title' => 'تهيئة MySQL وإنشاء الجداول',
        'summary' => 'ابدأ قاعدة تدريب منفصلة، وأنشئ جدولين مترابطين من phpMyAdmin أو MySQL.',
        'minutes' => 30,
        'pages' => [83, 102],
        'tags' => ['phpMyAdmin', 'CREATE DATABASE', 'CREATE TABLE', 'utf8mb4', 'DDL', 'AUTO_INCREMENT', 'نسخ احتياطي', 'Import Export'],
        'objectives' => ['اختيار أنواع الحقول وقيودها أثناء إنشاء جدول.', 'تنفيذ مخطط SQL وتصدير نسخة من قاعدة التدريب.'],
        'sections' => [
            'بيئة التدريب' => 'شغّل MySQL وافتح phpMyAdmin من بيئتك المحلية. تحتاج واجهة phpMyAdmin إلى خادم ويب أيضًا. اختر تبويب SQL لتنفيذ الملف في قاعدة تدريب مستقلة. يدعم utf8mb4 النص العربي والرموز متعددة البايتات.',
            'قيود الجدول' => 'يمثل INT أعدادًا صحيحة، وتضبط VARCHAR طول النص، ويحدد DATE حقلًا للتاريخ. يطلب NOT NULL قيمة للحقل، وينشئ AUTO_INCREMENT معرّفًا تلقائيًا. يضمن قيد المفتاح الخارجي أن القسم المذكور موجود.',
            'الصلاحيات والنسخ' => 'امنح حساب التدريب الصلاحيات اللازمة فقط لقاعدة التدريب. جرّب Export لحفظ البنية والبيانات، ثم تحقق من الاستيراد عبر Import في قاعدة أخرى مخصصة للاستعادة.',
        ],
        'example' => [
            'filename' => '01-lab-schema.sql',
            'intro' => 'نفّذ الملف أولًا؛ سيستخدم درس أوامر SQL الجدولين اللذين ينشئهما.',
            'code' => <<<'EXAMPLE'
            CREATE DATABASE IF NOT EXISTS web12_learning_lab CHARACTER SET utf8mb4;
            USE web12_learning_lab;

            CREATE TABLE IF NOT EXISTS departments (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL UNIQUE
            ) ENGINE=InnoDB;

            CREATE TABLE IF NOT EXISTS workshops (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                department_id INT UNSIGNED NOT NULL,
                title VARCHAR(120) NOT NULL,
                seats INT UNSIGNED NOT NULL DEFAULT 0,
                FOREIGN KEY (department_id) REFERENCES departments(id)
            ) ENGINE=InnoDB;

            SHOW TABLES;
            EXAMPLE,
            'result' => 'تعرض SHOW TABLES جدولَي departments وworkshops؛ جدول الورش يعتمد على معرّف القسم.',
        ],
        'practice' => [
            'task' => 'أضف جدول equipment إلى قاعدة التدريب باسم الجهاز وتاريخ شرائه ومعرّف القسم.',
            'hint' => 'استخدم VARCHAR للاسم، وDATE للتاريخ، وINT UNSIGNED لمعرّف القسم الخارجي كما في جدول workshops.',
            'check' => 'تظهر ثلاثة جداول ويمكن ربط جهاز بقسم صحيح بعد إضافة قسم.',
        ],
        'questions' => [
            [
                'prompt' => 'ما النوع الذي تستخدمه لتاريخ شراء جهاز دون حاجة إلى ساعة الشراء؟',
                'choices' => ['INT', 'DATE', 'BOOLEAN'],
                'answer' => 1,
                'why' => 'يخزن DATE تاريخًا دون وقت ويمكن مقارنته وترتيبه زمنيًا.',
            ],
        ],
    ],
    'mysql-queries' => [
        'title' => 'إضافة البيانات والاستعلام والتعديل',
        'summary' => 'جرّب أوامر SQL على الورش واسترجع اسم القسم باستخدام JOIN.',
        'minutes' => 30,
        'pages' => [103, 109],
        'tags' => ['INSERT', 'SELECT', 'WHERE', 'ORDER BY', 'JOIN', 'UPDATE', 'DELETE', 'DML', 'CRUD'],
        'objectives' => ['كتابة استعلام بمرشح وترتيب وإظهار بيانات من جدولين.', 'تعديل سجل محدد والتحقق من الصفوف التي ينطبق عليها الشرط.'],
        'sections' => [
            'إضافة واسترجاع' => 'يضيف INSERT سجلًا وتطابق القيم ترتيب الأعمدة التي تحددها. استخدم SELECT لتحديد الأعمدة التي تحتاجها، ثم WHERE لتصفية الصفوف وORDER BY لترتيبها.',
            'تعديل وحذف في المختبر' => 'يغيّر UPDATE الحقول المذكورة بعد SET، ويحذف DELETE الصفوف المطابقة. شغّل SELECT بنفس الشرط أولًا لتتأكد من نطاق العملية. عند استعمال معرّف فريد في WHERE تستهدف سجلًا واحدًا.',
            'عرض بيانات مرتبطة' => 'يزوج INNER JOIN بين الصفوف المتطابقة على شرط ON. يحدد المثال اسم القسم من جدوله بدل تخزين نسخة منه مع كل عنوان ورشة.',
        ],
        'example' => [
            'filename' => '02-lab-queries.sql',
            'intro' => 'بعد تنفيذ ملف المخطط، نفّذ هذا الملف مرة واحدة في قاعدة تدريب جديدة، ثم أعد تشغيل أوامر SELECT وحدها للمقارنة.',
            'code' => <<<'EXAMPLE'
            USE web12_learning_lab;

            INSERT INTO departments (name) VALUES ('Digital Skills');
            SET @department_id = LAST_INSERT_ID();

            INSERT INTO workshops (department_id, title, seats)
            VALUES (@department_id, 'PHP Basics', 12),
                   (@department_id, 'Data Lab', 8),
                   (@department_id, 'Practice Row', 0);
            SET @first_workshop_id = LAST_INSERT_ID();

            SELECT id, title, seats FROM workshops WHERE id = @first_workshop_id;
            UPDATE workshops SET seats = 14 WHERE id = @first_workshop_id;

            DELETE FROM workshops
            WHERE department_id = @department_id AND title = 'Practice Row' AND seats = 0;

            SELECT w.title, w.seats, d.name AS department
            FROM workshops AS w
            INNER JOIN departments AS d ON d.id = w.department_id
            WHERE w.seats >= 8
            ORDER BY w.seats DESC, w.id;
            EXAMPLE,
            'result' => 'تظهر PHP Basics بسعة 14 ثم Data Lab بسعة 8. الصف التدريبي المؤقت لا يظهر بعد حذفه.',
        ],
        'practice' => [
            'task' => 'عدّل استعلام العرض ليعيد الورش ذات 10 مقاعد على الأقل، ثم أعده لعرض الأصغر سعة أولًا.',
            'hint' => 'غيّر المقارنة في WHERE، واستبدل DESC بـ ASC عند اختبار الترتيب.',
            'check' => 'بشرط 10 يظهر PHP Basics فقط. بعد الرجوع للحد 8 والترتيب التصاعدي يظهر Data Lab أولًا.',
        ],
        'questions' => [
            [
                'prompt' => 'كيف يظهر اسم القسم مع كل ورشة في استعلام المثال؟',
                'choices' => ['عن طريق ربط معرف القسم الخارجي بالمفتاح الأساسي للقسم', 'عن طريق حذف WHERE', 'بترتيب العمود seats'],
                'answer' => 0,
                'why' => 'يحدد ON العلاقة بين المعرف المخزن في الورشة ومعرف قسمها.',
            ],
        ],
    ],
    'php-mysql-link' => [
        'title' => 'ربط PHP بقاعدة البيانات',
        'summary' => 'استخدم MySQLi واستعلامًا مجهزًا لقراءة بيانات من خلال PHP.',
        'minutes' => 30,
        'pages' => [110, 119],
        'tags' => ['mysqli', 'prepare', 'bind_param', 'utf8mb4', 'استعلام مجهز', 'INSERT', 'SELECT', 'UPDATE', 'DELETE'],
        'objectives' => ['إنشاء اتصال MySQLi ببيانات اتصال من بيئة التشغيل.', 'تمرير قيمة متغيرة إلى SQL بمعامل مجهّز بدل وضعها داخل صياغة الاستعلام.'],
        'sections' => [
            'الاتصال والترميز' => 'يتطلب MySQLi عنوان الخادم واسم الحساب وكلمة المرور واسم القاعدة. استخدم حساب تدريب له صلاحية مناسبة واضبط utf8mb4 على الاتصال. خزّن بيانات الوصول في بيئة التشغيل لكي تستطيع تعديلها خارج ملفات المثال.',
            'الاستعلام المجهّز' => 'تحدد علامة ? موضع القيمة في SQL. تربط bind_param النوع والقيمة قبل التنفيذ. يرسل i عددًا صحيحًا وs نصًّا. تستخدم الآلية نفسها لعمليات الإضافة والتعديل والحذف، مع شروط مناسبة وتحقق من الصلاحيات في تطبيق الويب.',
            'عرض النتائج' => 'بعد التنفيذ، اربط الأعمدة بمتغيرات باستخدام bind_result ومرّ على الصفوف باستخدام fetch. في صفحة HTML حوّل النصوص القادمة من القاعدة إلى نص صالح للعرض قبل دمجها في الوسوم.',
        ],
        'example' => [
            'filename' => 'workshops-mysqli.php',
            'intro' => 'جهّز قاعدة الدرسين السابقين، وفعّل PHP MySQLi. اضبط LAB_DB_HOST وLAB_DB_USER وLAB_DB_PASSWORD لحساب قراءة في مختبرك، ثم نفّذ الملف بالأمر php workshops-mysqli.php 10.',
            'code' => <<<'EXAMPLE'
            <?php
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            $user = getenv('LAB_DB_USER');
            if ($user === false || $user === '') {
                exit("Set LAB_DB_USER for your local training database.\n");
            }

            $host = getenv('LAB_DB_HOST') ?: '127.0.0.1';
            $password = getenv('LAB_DB_PASSWORD');
            $database = new mysqli($host, $user, $password === false ? '' : $password, 'web12_learning_lab');
            $database->set_charset('utf8mb4');

            $minimum = filter_var($argv[1] ?? 8, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000]]);
            if ($minimum === false) {
                exit("Enter a whole number from 0 to 1000.\n");
            }

            $statement = $database->prepare('SELECT title, seats FROM workshops WHERE seats >= ? ORDER BY seats DESC');
            $statement->bind_param('i', $minimum);
            $statement->execute();
            $statement->bind_result($title, $seats);

            while ($statement->fetch()) {
                echo "$title: $seats" . PHP_EOL;
            }
            EXAMPLE,
            'result' => 'عند تمرير 10 على البيانات التجريبية يعرض البرنامج PHP Basics بسعة 14.',
        ],
        'practice' => [
            'task' => 'أضف اختبارًا لحالة عدم وجود ورش، ثم عدّل الاستعلام ليعرض اسم القسم مع عنوان الورشة.',
            'hint' => 'استخدم متغيرًا يبدأ بـ false ويتغير عند جلب صف، واستعن بـ JOIN من الدرس السابق وأضف متغيرًا ثالثًا إلى bind_result.',
            'check' => 'مع حد 100 يظهر تنبيه خلو النتائج، ومع حد 10 يظهر اسم القسم بجانب الورشة.',
        ],
        'questions' => [
            [
                'prompt' => 'أين تضع الحد الأدنى للمقاعد في الاستعلام المجهّز؟',
                'choices' => ['في bind_param المرتبطة بالرمز ?', 'داخل اسم الجدول', 'في سلسلة SQL مباشرة قبل التنفيذ'],
                'answer' => 0,
                'why' => 'يبقى قالب الاستعلام ثابتًا وتُرسل القيمة كمعامل من النوع المتوقع.',
            ],
        ],
    ],
    'interactive-school-project' => [
        'title' => 'مشروع مصغّر: موقع تفاعلي للمختبر',
        'summary' => 'اربط التصميم بالبيانات واعرض دليل ورش يتغير عند البحث.',
        'minutes' => 40,
        'pages' => [120, 162],
        'tags' => ['مشروع', 'MVC', 'session_start', 'لوحة التحكم', 'البحث', 'النماذج', 'Bootstrap', 'header footer'],
        'objectives' => ['تصميم صفحات عامة ومنطقة إدارة منفصلة للمشروع.', 'ربط النموذج بالاستعلام وعرض حالة النجاح أو خلو النتائج.', 'وضع خطة واضحة للتحقق من الجلسة والصلاحية عند إضافة وظائف الإدارة.'],
        'sections' => [
            'خريطة الموقع' => 'ابدأ بصفحة رئيسية، وصفحة أقسام، ودليل ورش، ومساحة إدارة. شارك الترويسة والتذييل بين الصفحات. صمّم واجهة العرض باستخدام بيانات اختبار صغيرة حتى تستطيع فحص اختلاف أطوال العناوين وحالات خلو النتائج.',
            'تسلسل طلب البحث' => 'يستقبل التطبيق حد المقاعد عبر نموذج GET. يتحقق منه، ثم يمرره إلى الاستعلام المجهّز ويعرض الورش المطابقة. جهّز حالات فحص مستقلة لمدخل خاطئ، ومدخل صالح دون نتائج، ومدخل يعطي عدة صفوف.',
            'مسؤوليات لوحة التحكم' => 'دوّن العمليات التي تخص المشرف فقط، مثل إضافة ورشة وتحديث سعتها. على الخادم تحقّق من الجلسة ودور المستخدم قبل كل عملية، واستعمل POST للعمليات التي تغيّر البيانات مع التحقق من CSRF. احتفظ بكلمات المرور مجزّأة في تطبيق الإدارة.',
        ],
        'example' => [
            'filename' => 'workshop-directory.php',
            'intro' => 'شغّل المثال على خادم PHP المحلي بعد تجهيز قاعدة التدريب ومتغيرات الاتصال في الدرس السابق. استخدم حسابًا يملك قراءة قاعدة التدريب.',
            'code' => <<<'EXAMPLE'
            <?php
            header('Content-Type: text/html; charset=UTF-8');
            $raw = $_GET['minimum'] ?? '0';
            $minimum = is_string($raw) ? filter_var($raw, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 1000],
            ]) : false;
            $workshops = [];
            $message = '';

            if ($minimum === false) {
                $message = 'أدخل عددًا صحيحًا بين 0 و1000.';
            } else {
                try {
                    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                    $user = getenv('LAB_DB_USER');
                    if ($user === false || $user === '') {
                        throw new RuntimeException('Missing lab database account');
                    }
                    $password = getenv('LAB_DB_PASSWORD');
                    $database = new mysqli(
                        getenv('LAB_DB_HOST') ?: '127.0.0.1',
                        $user,
                        $password === false ? '' : $password,
                        'web12_learning_lab'
                    );
                    $database->set_charset('utf8mb4');
                    $statement = $database->prepare('SELECT title, seats FROM workshops WHERE seats >= ? ORDER BY title');
                    $statement->bind_param('i', $minimum);
                    $statement->execute();
                    $statement->bind_result($title, $seats);
                    while ($statement->fetch()) {
                        $workshops[] = ['title' => $title, 'seats' => $seats];
                    }
                    if ($workshops === []) {
                        $message = 'لا توجد ورش مطابقة.';
                    }
                } catch (RuntimeException) {
                    $message = 'تعذّر الاتصال بقاعدة التدريب أو قراءة البيانات.';
                }
            }
            ?>
            <!doctype html>
            <html lang="ar" dir="rtl">
            <meta charset="utf-8">
            <title>دليل الورش</title>
            <h1>دليل الورش</h1>
            <form method="get">
                <label>الحد الأدنى للمقاعد
                    <input name="minimum" type="number" min="0" max="1000" value="<?= $minimum === false ? '' : $minimum ?>">
                </label>
                <button>عرض الورش</button>
            </form>
            <p><?= $message ?></p>
            <ul>
            <?php foreach ($workshops as $workshop): ?>
                <li><bdi><?= htmlspecialchars($workshop['title'], ENT_QUOTES, 'UTF-8') ?></bdi> · <?= $workshop['seats'] ?> مقعدًا</li>
            <?php endforeach; ?>
            </ul>
            </html>
            EXAMPLE,
            'result' => 'تظهر ورشتان في البداية. يعرض الحد 10 ورشة واحدة، والحد 100 يعرض حالة خلو النتائج.',
        ],
        'practice' => [
            'task' => 'أضف اسم القسم إلى كل ورشة، وصمّم نموذجًا أوليًا لصفحة الإدارة مع قائمة بالعمليات التي تتطلب صلاحية مشرف.',
            'hint' => 'أضف JOIN في استعلام الدليل. ارسم مسارًا يمر من جلسة المستخدم إلى فحص الدور قبل الوصول إلى أوامر الكتابة.',
            'check' => 'يظهر القسم مع كل ورشة. توثق الخطة كيفية منع الطالب من تعديل السعة، وكيف تظهر رسائل النجاح أو الخطأ.',
        ],
        'questions' => [
            [
                'prompt' => 'أين يُفحص دور المستخدم قبل تغيير سعة ورشة؟',
                'choices' => ['على الخادم قبل تنفيذ التحديث', 'في CSS بإخفاء الزر فقط', 'في اسم الملف'],
                'answer' => 0,
                'why' => 'طلب التعديل يصل إلى الخادم حتى لو أخفت الواجهة الزر، لذا يتحقق الخادم من الصلاحية قبل الكتابة.',
            ],
        ],
    ],
];
