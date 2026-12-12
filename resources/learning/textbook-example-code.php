<?php

return [
    'web-hosting-1-172' => [
        'sequence' => [
            'المراحل التي يمرّ بها تصفّح موقع جوجل (www.google.com) بعد الضغط على زرّ الإدخال (Enter) حتى ظهور الصفحة على شاشة المتصفّح، كما يأتي:',
            '١. يرسل المتصفّح العنوان www.google.com إلى خادم DNS.',
            '٢. يحوّل خادم DNS العنوان إلى IP يفهمه المتصفّح (216.58.207.68) ويعيده إليه.',
            '٣. يتمّ الاتصال مع الخادم الخاصّ في IP المرسل، وتظهر الصفحة المطلوبة على المتصفّح.',
            'عنوان IP هنا هو عنوان مثال الكتاب. قد يختلف العنوان عند الاستعلام اليوم.',
        ],
    ],
    'web-hosting-2-174' => [
        'sequence' => [
            'لو كان الموقع الإلكترونيّ محلًّا تجاريًّا جديدًا، وزبائن هذا المحلّ هم زوّار الموقع، وهناك عناصر تمثّل الحدّ الأدنى لافتتاحه، وفقدان أيٍّ من هذه العناصر يحول دون ذلك، كما هو موضّح في الجدول الآتي:',
            ['table' => 'متطلّبات افتتاح المحلّ التجاريّ والموقع الإلكترونيّ', 'sectionTitle' => 'جدول المثال'],
        ],
    ],
    'web-hosting-3-186' => [
        'sequence' => [
            'إذا كان عنوان الموقع الإلكترونيّ هو (www.webdesignbook.edu.ps)، فإنّ عنوان الوصول إلى البريد الإلكترونيّ عبر متصفّح الإنترنت هو:',
            ['caption' => 'مسار webmail في الكتاب', 'code' => 'www.webdesignbook.edu.ps/webmail'],
            'للدخول في التطبيق، استخدم رابط Webmail المشفّر الذي يقدّمه مضيف موقعك.',
        ],
    ],
    'wordpress-editorial-1-237' => [
        'sequence' => [
            'إذا كان هناك مدوّنة شخصيّة يكتب فيها عن تجارب الحياة، فإنّه يمكن إضافة تصنيفات مثل: الغذاء، والسفر، والأفلام، وعندما يكتب منشور عن مكان سفر، يضاف في تصنيف السفر، ويمكن إضافة وسوم أو علامات، مثل: تركيّا، الأردن، السعوديّة، رحلة عمرة، استراحة أريحا، …إلخ.',
        ],
    ],
    'wordpress-editorial-2-241' => [
        'sequence' => [
            'صفحة معلومات الاتصال، والصفحة الرئيسيّة، وصفحة المعلومات القانونيّة، وما إلى ذلك، وهي صفحات ذات محتوى ثابت في كلّ مرّة يتمّ استعراضها فيها.',
        ],
    ],
    'mysql-lab-schema-1-97' => [
        'intro' => 'أنشئ جدول الأخبار وحدّد مفتاحًا رئيسيًا لكل خبر، ثم أضف أعمدة العنوان والمحتوى والكاتب.',
        'blocks' => [
            'CREATE TABLE news' => <<<'SQL'
            CREATE TABLE news (
                ID INT PRIMARY KEY,
                title VARCHAR(70),
                content TEXT,
                author VARCHAR(30)
            );
            SQL,
        ],
    ],
    'mysql-lab-schema-2-99' => [
        'intro' => 'في مخطط الكتاب يمثّل P_Id معرّف الشخص. جرّب أحد تعريفَي جدول Persons في قاعدة تدريب منفصلة. التعريف الأول يستخدم عمودًا واحدًا، والثاني يسمّي قيدًا يجمع عمودين.',
        'blocks' => [
            'مفتاح رئيسي من عمود واحد' => <<<'SQL'
            CREATE TABLE Persons (
                P_Id INT NOT NULL,
                LastName VARCHAR(255) NOT NULL,
                FirstName VARCHAR(255),
                Address VARCHAR(255),
                Age INT,
                PRIMARY KEY (P_Id)
            );
            SQL,
            'مفتاح رئيسي مركّب' => <<<'SQL'
            CREATE TABLE Persons (
                P_Id INT NOT NULL,
                LastName VARCHAR(255) NOT NULL,
                FirstName VARCHAR(255),
                Address VARCHAR(255),
                CONSTRAINT PK_Person PRIMARY KEY (P_Id, LastName)
            );
            SQL,
        ],
        'illustrations' => ['mysql-persons-erd-99'],
        'result' => 'في المثال الثاني يجب أن يكون الزوج المكوّن من P_Id وLastName فريدًا لكل سجل.',
    ],
    'mysql-lab-schema-3-100' => [
        'intro' => 'يمكن إلغاء خيار السماح بـ Null في phpMyAdmin، أو كتابة قيد NOT NULL في تعريف العمود.',
        'blocks' => [
            'قيد NOT NULL' => <<<'SQL'
            CREATE TABLE Persons (
                ID INT NOT NULL,
                LastName VARCHAR(255) NOT NULL,
                FirstName VARCHAR(255) NOT NULL,
                Age INT
            );
            SQL,
        ],
        'illustrations' => ['mysql-not-null-100'],
        'result' => 'يمنع القيد تخزين NULL في معرّف الشخص أو اسمه الأول أو اسم عائلته.',
    ],
    'mysql-lab-schema-4-100' => [
        'intro' => 'لإضافة القيد بالواجهة اختر العمود ثم UNIQUE. يوضّح الكود كيفية تعريف القيد على ID عند إنشاء الجدول.',
        'blocks' => [
            'قيد UNIQUE' => <<<'SQL'
            CREATE TABLE Persons (
                ID INT NOT NULL UNIQUE,
                LastName VARCHAR(255) NOT NULL,
                FirstName VARCHAR(255) NOT NULL,
                Age INT
            );
            SQL,
        ],
        'illustrations' => ['mysql-lab-schema-4-100'],
        'result' => 'يرفض الجدول تكرار قيمة ID.',
    ],
    'mysql-lab-schema-5-101' => [
        'intro' => 'أضف شرطًا يتأكد من أن العمر المصرّح به لا يقل عن 18.',
        'blocks' => [
            'قيد CHECK' => <<<'SQL'
            CREATE TABLE Persons (
                ID INT NOT NULL,
                LastName VARCHAR(255) NOT NULL,
                FirstName VARCHAR(255),
                Age INT CHECK (Age >= 18)
            );
            SQL,
        ],
    ],
    'mysql-lab-schema-6-101' => [
        'intro' => 'تختار الواجهة قيمة العمود الافتراضية من Default. يُظهر الكود طريقة تحديد القيمة الافتراضية لعمود Country.',
        'blocks' => [
            'القيمة الافتراضية DEFAULT' => <<<'SQL'
            CREATE TABLE Persons (
                P_Id INT NOT NULL,
                LastName VARCHAR(255) NOT NULL,
                FirstName VARCHAR(255),
                Country VARCHAR(255) DEFAULT 'Palestine'
            );
            SQL,
        ],
        'illustrations' => ['mysql-lab-schema-6-101'],
        'result' => 'إذا لم تُذكر قيمة Country عند إدراج السجل، تُستخدم Palestine.',
    ],
    'mysql-queries-7-108' => [
        'intro' => 'في جدول التدريب student، غيّر البريد والعمر للسجل الذي يطابق المعرّف 3.',
        'blocks' => [
            'UPDATE student' => <<<'SQL'
            UPDATE student
            SET email = 'star@example.test',
                age = 18
            WHERE SID = 3;
            SQL,
        ],
        'result' => 'يحدّد WHERE الصف المعني بالتعديل. يستخدم المثال النصي بريدًا تجريبيًا.',
    ],
    'mysql-queries-8-108' => [
        'intro' => 'في جدول التدريب student، استهدف السجل الذي يطابق المعرّف 7.',
        'blocks' => [
            'DELETE FROM student' => <<<'SQL'
            DELETE FROM student
            WHERE SID = 7;
            SQL,
        ],
        'result' => 'يحدّد WHERE الصف المطلوب حذفه.',
    ],
    'php-mysql-link-9-110' => [
        'intro' => 'أنشئ config.php للاتصال بقاعدة التدريب school. عيّن اسم المستخدم وكلمة المرور الخاصين ببيئتك في متغيّرات البيئة قبل التشغيل.',
        'blocks' => [
            'config.php' => <<<'CODE'
            <?php
            $servername = "localhost";
            $username = getenv("SCHOOL_DB_USER");
            $password = getenv("SCHOOL_DB_PASSWORD");
            $dbname = "school";

            if ($username === false || $password === false) {
                exit("اضبط بيانات حساب قاعدة التدريب أولًا");
            }

            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            try {
                $conn = mysqli_connect($servername, $username, $password, $dbname);
                echo "تم نجاح الاتصال";
            } catch (mysqli_sql_exception $exception) {
                echo "فشل الاتصال بقاعدة البيانات";
            }
            CODE,
        ],
        'result' => 'يبيّن المثال نجاح الاتصال أو فشله. تستخدم النسخة النصية إعدادات خارج الملف وتعالج خطأ الاتصال دون إظهار تفاصيله في الصفحة.',
    ],
];
