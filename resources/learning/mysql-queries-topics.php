<?php

return [
    'sql-language' => $defineTopic('لغة الاستعلام البنيوية SQL', 93, [
        'SQL لغة لتعريف بنية القاعدة والاستعلام عن البيانات وتعديلها وإدارة الصلاحيات والمعاملات. مثلًا، CREATE TABLE ينشئ جدولًا، وSELECT يقرأ صفوفه.',
        'يستخدم الدرس محرك InnoDB في التدريب لأنه يدعم المعاملات والمفاتيح الأجنبية.',
    ], syntax: [
        'التعبير والاستعلام' => [
            'SELECT columns FROM table_name;',
            ['SELECT' => 'الأعمدة التي تريد عرضها.', 'FROM' => 'الجدول الذي تقرأ منه.', ';' => 'نهاية التعليمة.'],
            'تسمية الأعمدة توضّح البيانات التي يحتاجها التطبيق.',
            'SELECT id, name FROM students;',
        ],
    ]),
    'sql-data-types' => $defineTopic('أنواع البيانات Data Types', 94, [
        'اختر النوع وفق معنى القيمة. اسم الطالب نص متفاوت الطول، وعمره عدد صحيح، وتاريخ التسجيل تاريخ. احتفظ بأرقام الهواتف كنص لتبقى الأصفار الأولى.',
        'يعطي DECIMAL دقة ثابتة للأسعار. ويُستخدم DATETIME لتخزين التاريخ والوقت، وDATE للتاريخ وحده.',
    ], syntax: [
        'VARCHAR وDECIMAL وDATE' => [
            'name VARCHAR(100), fee DECIMAL(8, 2), enrolled_on DATE',
            ['VARCHAR(100)' => 'نص متغيّر الطول حتى 100 محرف.', 'DECIMAL(8, 2)' => 'ثمانية أرقام إجمالًا، منها رقمان بعد الفاصلة.', 'DATE' => 'تاريخ من دون وقت.'],
            'يعبّر نوع العمود عن القيم المسموح بها ويسهّل استعمالها في الحساب والترتيب.',
            'CREATE TABLE fees (amount DECIMAL(8, 2), paid_on DATE);',
        ],
    ]),
    'sql-create-table' => $defineTopic('إنشاء جدول داخل قاعدة البيانات', 96, [
        'اختر قاعدة School في تبويب SQL أو نفّذ USE school. حدّد أسماء الأعمدة وأنواعها والقيود التي تنطبق عليها. استخدم DESCRIBE لفحص البنية بعد الإنشاء.',
    ], <<<'SQL'
    CREATE TABLE students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        age SMALLINT
    );
    DESCRIBE students;
    SQL, 'يظهر تعريف الأعمدة الأربعة وقيد المفتاح الأساسي.', syntax: [
        'CREATE TABLE وAUTO_INCREMENT' => [
            'CREATE TABLE table_name (column_name data_type constraint);',
            ['table_name' => 'اسم الجدول.', 'column_name data_type' => 'اسم الحقل ونوعه.', 'AUTO_INCREMENT' => 'يولّد قيمة متزايدة للمعرّف تلقائيًا.'],
            'يضمن تعريف الحقول مسبقًا أن تُخزّن قيم الطلاب في بنية متسقة.',
            'CREATE TABLE departments (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL);',
        ],
    ]),
    'sql-constraints' => $defineTopic('القيود', 98, [
        'يحمي المفتاح الأساسي هوية السجل. يفرض المفتاح الأجنبي سلامة العلاقة. يمنع NOT NULL غياب القيمة، ويمنع UNIQUE تكرار القيم المعيّنة. ويفحص CHECK شرطًا، ويحدّد DEFAULT القيمة الافتراضية.',
    ], <<<'SQL'
    CREATE TABLE persons (
        id INT PRIMARY KEY,
        email VARCHAR(150) NOT NULL UNIQUE,
        age INT CHECK (age >= 18),
        country VARCHAR(100) DEFAULT 'Palestine'
    );
    SQL, 'تطبّق القاعدة القيود عند تخزين الصفوف.', syntax: [
        'CHECK وDEFAULT' => [
            'age INT CHECK (age >= 18), country VARCHAR(100) DEFAULT "Palestine"',
            ['CHECK' => 'يبيّن الشرط المطلوب للقيمة.', 'DEFAULT' => 'القيمة التي تُستعمل إذا أُغفل الحقل في INSERT.'],
            'نكتب قواعد صحة البيانات في بنية الجدول حتى تطبقها القاعدة عند الإدخال والتحديث.',
            "country VARCHAR(100) NOT NULL DEFAULT 'Palestine'",
        ],
    ]),
    'sql-alter-table' => $defineTopic('تعديل جدول وحذف البيانات', 102, [
        'يغيّر ALTER TABLE بنية الجدول مع إمكان بقاء الصفوف. ويحذف DROP TABLE الجدول وبنيته، بينما يفرغ TRUNCATE TABLE جميع صفوفه. لتنفيذ حذف مشروط على صفوف محددة استخدم DELETE مع WHERE.',
        'طبّق أوامر التعديل والحذف على جدول تدريبي، وافحص بنيته بعد كل تجربة.',
    ], "ALTER TABLE students ADD COLUMN phone VARCHAR(20);\nDESCRIBE students;", 'تظهر phone في بنية students.', syntax: [
        'ALTER TABLE وADD COLUMN' => [
            'ALTER TABLE table_name ADD COLUMN column_name data_type;',
            ['ALTER TABLE' => 'يختار الجدول الذي ستتغير بنيته.', 'ADD COLUMN' => 'يضيف عمودًا جديدًا.'],
            'نضيف صفة جديدة للسجلات مع الاحتفاظ بالأعمدة الأخرى.',
            'ALTER TABLE students ADD COLUMN phone VARCHAR(20);',
        ],
    ]),
    'sql-insert' => $defineTopic('إدخال البيانات', 103, [
        'يُضيف INSERT صفًا جديدًا. اكتب أسماء الأعمدة صراحةً، ثم ضع القيم بالترتيب نفسه. إذا كان id يولّد تلقائيًا، يمكنك إغفاله.',
    ], "INSERT INTO students (name, email, age)\nVALUES ('Maya', 'maya@example.test', 17);", 'يُحفظ صف جديد عند توافر الجدول وعدم تكرار البريد.', syntax: [
        'INSERT INTO وVALUES' => [
            'INSERT INTO table_name (column1, column2) VALUES (value1, value2);',
            ['INTO' => 'الجدول الذي سيستقبل الصف.', 'column1, column2' => 'الأعمدة المستهدفة بالترتيب.', 'VALUES' => 'القيم في ترتيب الأعمدة نفسه.'],
            'كتابة الأعمدة تُظهر وجهة كل قيمة، وتتيح إغفال الحقول التي يولّدها MySQL.',
            "INSERT INTO students (name, email) VALUES ('Ali', 'ali@example.test');",
        ],
    ]),
    'sql-select' => $defineTopic('الاستعلام عن البيانات', 104, [
        'يقرأ SELECT الأعمدة المطلوبة. يصفّي WHERE الصفوف، ويرتّب ORDER BY الناتج. ويمكن استخدام COUNT وAVG وMIN وMAX وSUM لتلخيص البيانات.',
    ], "SELECT id, name, age\nFROM students\nWHERE age >= 16\nORDER BY name;", 'تظهر أسماء من أعمارهم 16 أو أكثر مرتبة حسب الاسم.', syntax: [
        'SELECT وWHERE وORDER BY' => [
            'SELECT columns FROM table_name WHERE condition ORDER BY column;',
            ['SELECT' => 'يحدّد الأعمدة.', 'WHERE' => 'يحدّد الصفوف التي تتحقق فيها القاعدة.', 'ORDER BY' => 'يحدّد ترتيب الناتج.'],
            'نفصل الأعمدة المطلوبة عن شرط الصفوف حتى نقرأ البيانات التي نحتاجها.',
            'SELECT COUNT(*) AS total FROM students;',
        ],
    ]),
    'sql-update' => $defineTopic('تحديث البيانات', 107, [
        'يكتب SET القيم الجديدة. استخدم WHERE مع المعرّف لتحديد السجل المراد، وجرّب شرط التحديد أولًا باستعلام SELECT.',
    ], "UPDATE students\nSET age = 18\nWHERE id = 3;", 'يتغيّر العمر في الصف المطابق للمعرّف 3 إن وُجد.', syntax: [
        'UPDATE وSET' => [
            'UPDATE table_name SET column_name = value WHERE condition;',
            ['SET' => 'يحدّد الحقول وقيمها الجديدة.', 'WHERE' => 'يختار الصفوف المطلوب تعديلها.'],
            'نضبط نطاق التغيير حتى لا يتغيّر العمر في سجلات طلاب آخرين.',
            'UPDATE students SET age = 18 WHERE id = 3;',
        ],
    ]),
    'sql-delete' => $defineTopic('حذف البيانات', 108, [
        'يحذف DELETE الصفوف التي تحقق الشرط. استعمل SELECT بالشرط نفسه قبل الحذف في قاعدة التدريب، ثم راجع القيود على الجداول المرتبطة.',
    ], 'DELETE FROM students WHERE id = 7;', 'يزول الصف المطابق للمعرّف 7 وتبقى بنية الجدول.', syntax: [
        'DELETE FROM' => [
            'DELETE FROM table_name WHERE condition;',
            ['FROM' => 'الجدول الذي تحذف منه الصفوف.', 'WHERE' => 'الشرط الذي يحدّد الصفوف.'],
            'نقصر العملية على سجل بعينه بواسطة معرّف فريد.',
            'DELETE FROM students WHERE id = 7;',
        ],
    ]),
    'sql-join' => $defineTopic('ربط الجداول باستخدام JOIN', 109, [
        'تجمع INNER JOIN الصفوف التي لها تطابق بين الجدولين. وتُبقي LEFT JOIN صفوف الجدول الأيسر ولو لم تجد تطابقًا. يحدّد ON عمودَي الربط.',
        'يفترض المثال وجود departments ومعرّف department_id في students كما في مخطط المشروع.',
    ], <<<'SQL'
    SELECT s.name AS student, d.name AS department
    FROM students AS s
    INNER JOIN departments AS d ON d.id = s.department_id
    ORDER BY s.name;
    SQL, 'تظهر أسماء الطلاب المطابقين مع اسم القسم المرتبط بكل طالب.', syntax: [
        'INNER JOIN وLEFT JOIN' => [
            'SELECT a.column FROM table_a AS a JOIN table_b AS b ON a.key = b.key;',
            ['AS' => 'اسم مختصر للجدول أو اسم ناتج للعمود.', 'JOIN' => 'الجدول الثاني.', 'ON' => 'شرط المطابقة بين الجدولين.'],
            'يأتي اسم القسم من سجلّه الأساسي، ويمكن عرضه مع اسم الطالب دون تكرار التخزين.',
            'SELECT d.name, s.name FROM departments d LEFT JOIN students s ON s.department_id = d.id;',
        ],
    ]),
    'sql-connection' => $defineTopic('الاتصال بقاعدة البيانات', 110, [
        'أربعة عناصر تعرّف الاتصال في الكتاب. عنوان الخادم واسم المستخدم وكلمة المرور واسم القاعدة. نستعمل MySQLi ونضبط utf8mb4 بعد الاتصال.',
        'اضبط SCHOOL_DB_USER وSCHOOL_DB_PASSWORD في بيئة التدريب لحساب مصرح له. احفظ الكود في config.php لاستخدامه من أمثلة الدرس.',
    ], <<<'PHP'
    <?php
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $user = getenv('SCHOOL_DB_USER');
    $password = getenv('SCHOOL_DB_PASSWORD');
    if ($user === false || $password === false) {
        throw new RuntimeException('اضبط بيانات الاتصال في بيئة التدريب.');
    }
    $database = getenv('SCHOOL_DB_NAME') ?: 'school';
    $db = new mysqli('localhost', $user, $password, $database);
    $db->set_charset('utf8mb4');
    PHP, 'يحمل $db الاتصال المفتوح بالقاعدة ويستخدم ترميزًا يدعم العربية.', syntax: [
        'MySQLi وset_charset' => [
            '$db = new mysqli(host, user, password, database);',
            ['host' => 'عنوان خادم القاعدة.', 'user, password' => 'بيانات الحساب المصرّح له.', 'database' => 'اسم القاعدة المراد فتحها.'],
            'نهيئ الاتصال في ملف مشترك لتستخدمه صفحات الإدخال والعرض والتعديل.',
            '$db->set_charset("utf8mb4");',
        ],
    ]),
    'sql-php-functions' => $defineTopic('دوال PHP للتحكم في قاعدة البيانات', 111, [
        'MySQLi امتداد PHP للاتصال بـ MySQL وتنفيذ الاستعلامات وقراءة نتائجها. تعرض الصفحة جدول دوال الكتاب، ثم تستخدم الدروس التالية طريقة الاستعلام المجهّز عند إدخال قيم متغيرة.',
    ], syntax: [
        'prepare وbind_param وexecute' => [
            '$stmt = $db->prepare("SELECT name FROM students WHERE id = ?");',
            ['?' => 'موضع قيمة تضاف بعد تجهيز الاستعلام.', 'bind_param("i", $id)' => 'يربط القيمة بوصفها عددًا صحيحًا. تستخدم s للنص.', 'execute()' => 'ينفّذ الأمر بالقيم التي ربطناها.'],
            'تبقى قيم الحقول بيانات منفصلة عن صيغة SQL.',
            '$stmt->bind_param("i", $id); $stmt->execute();',
        ],
    ]),
    'sql-php-insert' => $defineTopic('إدخال البيانات باستخدام PHP', 112, [
        'تستقبل صفحة الإدخال الاسم والبريد من النموذج وتتحقق منهما ثم تُدرج السجل. المقطع التالي يفترض اتصال config.php ووجود جدول students المذكور في الدرس.',
    ], <<<'PHP'
    <?php
    require 'config.php';
    $name = trim('Maya');
    $email = 'maya@example.test';
    $stmt = $db->prepare('INSERT INTO students (name, email) VALUES (?, ?)');
    $stmt->bind_param('ss', $name, $email);
    $stmt->execute();
    echo $db->insert_id;
    PHP, 'يُطبع المعرّف الجديد إذا نجحت العملية.', syntax: [
        'ربط قيمتين نصيتين' => ['$stmt->bind_param("ss", $name, $email);', ['ss' => 'كل حرف نوع لمعامل، s لكل نص.', 'المعاملات' => 'بالترتيب نفسه في VALUES.'], 'ترتبط القيمة الأولى بالموضع الأول والثانية بالموضع الثاني.', '$stmt->execute();'],
    ]),
    'sql-php-select' => $defineTopic('تحديد البيانات واسترجاعها باستخدام PHP', 114, [
        'بعد تشغيل SELECT، اقرأ كل صف بأسماء أعمدته واعرض القيم. عند وضع الاسم في HTML استخدم htmlspecialchars ليظهر كنص.',
    ], <<<'PHP'
    <?php
    require 'config.php';
    $rows = $db->query('SELECT id, name FROM students ORDER BY id');
    while ($row = $rows->fetch_assoc()) {
        echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . '<br>';
    }
    PHP, 'يظهر كل اسم في سطر مستقل.', syntax: [
        'fetch_assoc' => ['$row = $result->fetch_assoc();', ['fetch_assoc()' => 'يعيد الصف التالي بمفاتيح هي أسماء الأعمدة.', '$row["name"]' => 'يقرأ قيمة عمود name.'], 'يتيح لنا اختيار حقول العرض باسمها.', 'while ($row = $rows->fetch_assoc()) { /* عرض السجل */ }'],
    ]),
    'sql-php-update' => $defineTopic('تحديث البيانات باستخدام PHP', 116, [
        'اقرأ معرّف السجل واعرض بياناته الحالية في نموذج التعديل. بعد الحفظ تحقّق من القيمة الجديدة ومن صلاحية العملية واربط المعرّف بعامل WHERE.',
    ], <<<'PHP'
    <?php
    require 'config.php';
    $name = 'Maya';
    $id = 3;
    $stmt = $db->prepare('UPDATE students SET name = ? WHERE id = ?');
    $stmt->bind_param('si', $name, $id);
    $stmt->execute();
    PHP, 'يُعدّل الاسم في السجل المطابق إن وُجد.', syntax: [
        'ربط الاسم والمعرّف في UPDATE' => ['$stmt->bind_param("si", $name, $id);', ['s' => 'اسم نصي.', 'i' => 'معرّف صحيح.'], 'نربط القيم بترتيب مواضعها كي يضبط المعرّف نطاق العملية.', 'UPDATE students SET name = ? WHERE id = ?'],
    ]),
    'sql-php-delete' => $defineTopic('حذف البيانات باستخدام PHP', 118, [
        'في تطبيق الويب اجعل الحذف طلب POST محميًا وتحقّق من صلاحية المدير. بعد التحقق، مرّر معرّف السجل إلى استعلام الحذف المجهّز.',
    ], <<<'PHP'
    <?php
    require 'config.php';
    $id = 7; // معرّف في قاعدة التدريب
    $stmt = $db->prepare('DELETE FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    PHP, 'تنفّذ العملية على الصف المطابق للمعرّف وحده.', syntax: [
        'حذف سجل بمعرّف' => ['DELETE FROM students WHERE id = ?', ['id' => 'المفتاح الأساسي.', '?' => 'الموضع الذي نربط فيه المعرف.'], 'يظل نطاق الحذف مقصورًا على السجل الذي اختاره المدير.', '$stmt->bind_param("i", $id);'],
    ]),
    'sql-lesson-questions' => $defineTopic('أسئلة الدرس الثاني', 119, [
        'جرّب الإجابة عن أسئلة الكتاب قبل كشف الإجابة النموذجية. ورد اختصار SQL في السؤال الثالث بصيغة LQS في الكتاب.',
    ], review: [
        '1. أذكر ثلاثة من أنواع البيانات في قواعد البيانات.' => 'INT للأعداد الصحيحة وVARCHAR للنص وDATE للتاريخ.',
        '2. أعدّد أنواع القيود في قواعد البيانات.' => 'PRIMARY KEY وFOREIGN KEY وNOT NULL وUNIQUE وCHECK وDEFAULT.',
        '3. أذكر أشهر الدوال المستخدمة في LQS.' => 'من دوال SQL المستخدمة COUNT وAVG وSUM وMIN وMAX.',
        '4. ما المقصود بـ mysqli؟' => 'امتداد في PHP للتواصل مع MySQL وتنفيذ الأوامر واسترجاع البيانات.',
    ]),
];
