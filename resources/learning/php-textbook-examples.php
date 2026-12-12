<?php

$code = fn (string $caption, string $code): array => compact('caption', 'code');
$result = fn (string $result): array => compact('result');

return [
    'php-first-page-1-13' => ['sequence' => [
        'أنشئ صفحة باسم test.php تحتوي على النصّ («مرحبا بك»):',
        'أوّلًا- تشغيل الخادم في XAMPP.',
        'ثانيًا- عمل مجلّد جديد بالمسار التالي C:\xampp\htdocs، مثلًا: (test).',
        'ثالثًا- فتح برنامج الفيجوال ستوديو كود، وإنشاء ملفّ جديد، ثمّ حفظه باسم test.php داخل المجلّد الذي أنشئ في الخطوة السابقة.',
        'رابعًا- أكتب الكود الآتي:',
        $code('test.php', <<<'PHP'
        <!DOCTYPE html>
        <html dir="rtl">
        <meta charset="utf-8">
        <?php
            echo "مرحبا بك";
        ?>
        </html>
        PHP),
        '1- أكتب الجملة باستدعاء كلمة الطباعة echo داخل وسم php.',
        '2- فتح المتصفّح وكتابة localhost/test.php في شريط العنوان، والضغط على entre من لوحة المفاتيح.',
        '3- ظهور الناتج، فإذا ظهرت الكتابة على شكل رموز أضع كود php داخل وسم html وأستخدم العنصر meta، كما في المثال.',
        $result('مرحبا بك'),
    ]],
    'php-first-page-2-18' => ['sequence' => [
        'تعريف عدّة متغيّرات في لغة PHP:',
        $code('تعريف المتغيّرات', <<<'PHP'
        <?php
        $txt = "تعلم لغة PHP";
        $x = 12;
        $y = 1.275;
        ?>
        PHP),
    ]],
    'php-first-page-3-25' => ['sequence' => [
        'توضيح العمليّات النصيّة، كما يأتي:',
        $code('العمليّات النصيّة', <<<'PHP'
        <?php
        $text1 = 'العلم زين فكن للعلم مكتسبا';
        $text2 = 'وكن له طالبا ما عشت مقتبسا';

        // ربط النص الأول بالثاني
        echo $text1 . $text2; echo "<br>";
        // إضافة قيمة المتغير الثاني إلى المتغير الأول
        $text1 .= $text2;
        echo $text1;
        ?>
        PHP),
    ]],
    'php-first-page-4-27' => [
        'extraPages' => [29],
        'sequence' => [
            'أنشئ صفحة تسجيل في موقع، وإرسال البيانات المسجّلة لصفحة أخرى باستخدام post.',
            'أوّلًا- أنشئ مجلّدًا وأسمّيه، ثمّ أنشئ ملفًّا جديدًا في الفيجوال ستوديو كود، وأسمّيه (registration.html)، ثمّ أكتب كما يأتي:',
            $code('registration.html', <<<'HTML'
            <!DOCTYPE html>
            <html>
            <head>
                <meta charset="utf-8">
                <title>post</title>
            </head>
            <body>
                <form action="data.php" method="POST">
                    <input type="text" name="name" placeholder="name"/><br/>
                    <input type="email" name="email" placeholder="example@mail.com"/><br/>
                    <input type="password" name="password" placeholder="password"/><br/>
                    الجنس:
                    <br/>
                    <input type="radio" name="gender" value="male"/>ذكر<br/>
                    <input type="radio" name="gender" value="fmale"/>أنثى<br/>
                    الدولة:
                    <select name="country">
                        <option value="palestine">فلسطين</option>
                        <option value="egpt">مصر</option>
                        <option value="jordan">الأردن</option>
                    </select><br/>
                    الهوايات:
                    <br/>
                    <input type="checkbox" name="football" value="كرة القدم"/>
                    كرة القدم<br/>
                    <input type="checkbox" name="swim" value="السباحة"/>
                    السباحة<br/>
                    <input type="checkbox" name="sleep" value="النوم"/>
                    النوم<br/>
                    <input type="checkbox" name="read" value="القراءة"/>
                    القراءة<br/>
                    <input type="submit" value="إرسال"/>
                </form>
            </body>
            </html>
            HTML),
            'السطر 8 يكتب في الخاصيّة action اسم الصفحة التي سترسل البيانات إليها، والخاصيّة method تستقبل الطريقة التي سترسل بها.',
            'السطر 32 استخدام submit وليس button؛ لأنّ الأولى وظيفتها جلب جميع البيانات الموجودة داخل form.',
            'ثانيًا- إنشاء ملفّ جديد، وتسميته data.php، وأكتب فيه كالآتي:',
            $code('data.php', <<<'PHP'
            <?php
            echo $_POST['name']."<br/>";
            echo $_POST['email']."<br/>";
            echo $_POST['password']."<br/>";
            echo $_POST['gender']."<br/>";
            echo $_POST['country']."<br/>";
            echo $_POST['football']."<br/>";
            echo $_POST['swim']."<br/>";
            echo $_POST['sleep']."<br/>";
            echo $_POST['read']."<br/>";
            ?>
            PHP),
            'بما أنّه تمّ استخدام post أكتب المتغيّر $_POST لاستقبال البيانات المرسلة من النموذج.',
            'للوصول إلى البيانات أستخدم المكتوب داخل الخاصيّة name في كلّ مرّة.',
            'ثالثًا- أفتح صفحة التسجيل، وأملأ البيانات، ثمّ أضغط على أرسل، وألاحظ النتائج كما يأتي:',
            $result("تطبيقات ويب\ntest@test\n123456789\nmale\npalestine\nكرة القدم\nالسباحة\nالنوم\nالقراءة"),
        ],
    ],
    'php-first-page-5-30' => ['sequence' => [
        'أنشئ صفحة تسجيل في موقع، وإرسال البيانات المسجّلة لصفحة أخرى باستخدام post.',
        'أكتب الكود البرمجيّ المناسب لطباعة جملة (صباح يوم سعيد مليء بالتفاؤل)، إذا كانت القيمة أقلّ من 12، كما يأتي:',
        $code('جملة if', <<<'PHP'
        $time = 7;
        if ($time < 12) {
            echo "صباح يوم سعيد مليء بالتفاؤل";
        }
        PHP),
        $result('صباح يوم سعيد مليء بالتفاؤل'),
    ]],
    'php-first-page-6-34' => ['sequence' => [
        'أكتب الكود البرمجيّ الآتي باستخدام while loop، ثمّ أنفّذه، وألاحظ النتيجة:',
        $code('حلقة while', <<<'PHP'
        <!DOCTYPE html>
        <html>
        <body>

        <?php
        $y = 2;

        while ($y <= 10) {
            echo "The number is: $y <br>";
            $y++;
        }
        ?>

        </body>
        </html>
        PHP),
        $result("The number is: 2\nThe number is: 3\nThe number is: 4\nThe number is: 5\nThe number is: 6\nThe number is: 7\nThe number is: 8\nThe number is: 9\nThe number is: 10"),
        'تعريف متغيّر باسم y، وإسناد القيمة 2 له، يعمل كعدّاد.',
        'داخل جملة while وُضع شرط أن تكون قيمة المتغيّر y أقلّ، أو تساوي 10.',
        'تتكرّر عمليّة تنفيذ الكود والأوامر داخل while، ما دام ناتج الشرط صحيحًا.',
        'داخل جملة while تزداد قيمة العدّاد y بواحد، بعد كلّ تنفيذ لجملة الشرط، من خلال المعامل ++.',
        'بعد تنفيذ حلقة للمرّة التاسعة تصبح قيمة y تساوي 11، وعند التحقّق من أوامر الشرط تكون خاطئةً false، وبالتالي لا تُنفّذ جملة while.',
    ]],
    'php-first-page-7-36' => ['sequence' => [
        'أكتب الكود البرمجيّ الآتي في ملفّ PHP جديد:',
        $code('تعريف writeMsg()', <<<'PHP'
        <?php
        function writeMsg() {
            echo "المعرفة أساس النجاح";
        }
        PHP),
        'عرّفت دالّة جديدة باسم writeMsg، تطبع رسالة جديدة، ولكن لا تعمل هذه الدالّة حتّى يتمّ استدعاؤها من خلال كتابة اسم الدالّة متبوعة بأقواس ( )، إمّا قبل الدالّة أو بعدها، كما في الكود الآتي:',
        $code('استدعاء writeMsg()', <<<'PHP'
        <?php
        function writeMsg() {
            echo "المعرفة أساس النجاح";
        }

        writeMsg(); // استدعاء الدالة writeMsg
        ?>
        PHP),
        $result('المعرفة أساس النجاح'),
    ]],
    'php-first-page-8-37' => ['sequence' => [
        'أهميّة القيم الافتراضيّة:',
        '1- أكتب الكود البرمجيّ الآتي، ثمّ أنفّذه، وألاحظ نتيجة عدم كتابة إحدى القيم للمدخلات:',
        $code('قبل إضافة القيمة الافتراضيّة', <<<'PHP'
        <?php
        function username($firstname, $age)
        {
            echo "$firstname, $age year old <br>";
        }
        username("User1");
        username("User2", 20);
        username("User3", 30);
        ?>
        PHP),
        'الناتج: سيظهر خطأ على المتصفّح، يشير إلى مكان الخطأ في الكود، وتظهر باقي النتائج.',
        '2- أضيف قيمة افتراضيّة للمدخل ($age) بالتعديل على الكود البرمجيّ:',
        $code('بعد إضافة القيمة الافتراضيّة', <<<'PHP'
        <?php
        function username($firstname, $age = 22)
        {
            echo "$firstname, $age year old <br>";
        }
        username("User1");
        username("User2", 20);
        username("User3", 30);
        ?>
        PHP),
        $result("User1, 22 year old\nUser2, 20 year old\nUser3, 30 year old"),
    ]],
    'php-first-page-9-38' => ['sequence' => [
        'حساب مساحة مربّع، كما يأتي:',
        $code('square()', <<<'PHP'
        function square($num)
        {
            return $num * $num;
        }
        echo square(4); // الناتج 16
        ?>
        PHP),
        'يمكن تعريف متغيّر جديد، وإسناد العمليّة الحسابيّة له ($z = $num * $num)، ثمّ إرجاع قيمة المتغيّر (return $z).',
    ]],
    'php-first-page-10-39' => ['sequence' => [
        'التعديل على المثال السابق كالآتي:',
        $code('square() مع نوع الإرجاع', <<<'PHP'
        function square($num): int
        {
            $z = $num * $num;
            return $z;
        }

        echo square(4); // الناتج 16
        PHP),
        'إضافة نوع القيمة بعد اسم الدالّة.',
    ]],
    'php-first-page-11-39' => ['sequence' => [
        'التعديل على المثال السابق كالآتي:',
        'لو أردت إنشاء قائمة بأسماء ثلاثة طلّاب في مدرسة معيّنة، وتخزينهم على شكل متغيّرات كما يأتي:',
        $code('أسماء الطلّاب', <<<'PHP'
        $student1 = "student1";
        $student2 = "student2";
        $student3 = "student3";
        PHP),
        'لكن ماذا لو أردت في المثال إدخال بيانات 100 طالب، فمن الصعب جدًّا إنشاء متغيّرات لعدد كبير من العناصر، من هنا أتت فكرة المصفوفة التي تحتوي عددًا كبيرًا من المتغيّرات تحت مسمّى متغيّر واحد.',
    ]],
    'php-first-page-12-42' => [
        'extraPages' => [43],
        'sequence' => [
            'إنشاء مصفوفة ذات المفاتيح لعلامات ثلاث موادّ:',
            'أ- تعريف اسم المفتاح وتخزين قيمة فيه من خلال (=>).',
            $code('تعريف المصفوفة', <<<'PHP'
            $mark = array (
                "English" => 85,
                "Arabic" => 90,
                "Math" => 95,
            )
            PHP),
            'ب- لطباعة علامة مادّة اللغة العربيّة أضيف كالآتي:',
            $code('طباعة علامة العربيّة', <<<'PHP'
            $mark = array (
                "English" => 85,
                "Arabic" => 90,
                "Math" => 95,
            );
            echo $mark['Arabic']; // الناتج 90
            PHP),
            'ج- التعديل على علامة الرياضيّات وطباعتها، كما يأتي:',
            $code('تعديل علامة الرياضيّات', <<<'PHP'
            $mark = array (
                "English" => 85,
                "Arabic" => 90,
                "Math" => 95,
            );
            $mark['Math'] = 80;
            echo $mark['Math']; // الناتج 80
            PHP),
            'د- إضافة علامة جديدة، ثمّ طباعة جميع عناصر المصفوفة باستخدام حلقة التكرار foreach loop:',
            $code('إضافة علامة وطباعة العناصر', <<<'PHP'
            $mark = array (
                "English" => 85,
                "Arabic" => 90,
                "Math" => 95,
            );
            $mark['Web'] = 93; // تضاف قيمة جديدة للمصفوفة
            foreach ($mark as $index => $value) {
                echo $index." = ".$value."<br>";
            }
            PHP),
            $result("English = 85\nArabic = 90\nMath = 95\nWeb = 93"),
        ],
    ],
    'php-objects-4-51' => ['sequence' => [
        $code('Person والباني', <<<'PHP'
        <?php
        class Person {
            public $name;
            public $age;
            // دالة البناء
            function __construct($n, $a) {
                // ربط متغيرات البناء مع متغيرات الصنف
                $this->name = $n;
                $this->age = $a;
            }

            // إنشاء دوال تستخدم المتغيرات
            function get_name() {
                return $this->name;
            }
            function get_age() {
                return $this->age;
            }
        }
        // إنشاء كائن من الصنف وإضافة قيم
        $person1 = new Person("Salem", 18);
        echo $person1->get_name();
        echo "</br>";
        echo $person1->get_age();
        ?>
        PHP),
        '1- عرّفت متغيّرين، واحدًا لتخزين قيمة String والآخر Int.',
        '2- أنشأت بانيًا (__construct دالّة جاهزة من الضروريّ أن تبدأ بشرطتين سفليّتين)، يستقبل قيمتين، وبداخله أسندت للمتغيّرات التي عرّفتها في الخطوة الأولى القيمتين التي يستقبلها هذا الباني.',
        '3- أنشأت دالّتين لإرجاع قيمة كلّ متغيّر.',
        '4- خارج الصنف أنشأت كائنًا من الصنف Person، وأعطيته قيمتين، ثمّ كتبت جملة طباعة لطباعة قيم المتغيّرات (Name, Age) الجديدة الموجودة في الصنف Person.',
    ]],
    'php-objects-5-52' => [
        'extraPages' => [53],
        'sequence' => [
            'أستخدم دالّة الهدم في المثال السابق:',
            $code('Person والهدّام', <<<'PHP'
            <?php
            class Person {
                public $name;
                public $age;
                // دالة البناء
                function __construct($n, $a) {
                    // ربط متغيرات البناء مع متغيرات الصنف
                    $this->name = $n;
                    $this->age = $a;
                }
                // دالة الهدم
                function __destruct() {
                    echo "finish";
                }
                // إنشاء دوال تستخدم المتغيرات
                function get_name() {
                    return $this->name;
                }
                function get_age() {
                    return $this->age;
                }
            }
            // إنشاء كائن من الصنف وإضافة قيم
            $person1 = new Person("Salem", 18);
            echo $person1->get_name();
            echo "</br>";
            echo $person1->get_age();
            echo "</br>";
            ?>
            PHP),
            'عند تنفيذ الكود السابق تظهر نتيجة الهدّام بعد آخر موضوع في الصفحة، كالآتي:',
            $result("Salem\n18\nfinish"),
        ],
    ],
    'php-objects-6-55' => ['sequence' => [
        'في هذا المثال أريد ترجمة ما كتبته سابقًا إلى كود برمجيّ، كما يأتي:',
        'أوّلًا- أنشئ ملفًّا جديدًا، وأسمّيه، مثلًا: (project.php) وأكتب كما يأتي:',
        $code('project.php', <<<'PHP'
        <?php
        class Person { // الصنف الرئيسي
            private $name;
            private $age;
            function __construct($name, $age) {
                $this->name = $name;
                $this->age = $age;
            }
            protected function get_info() {
                echo "Name : {$this->name} , Age : {$this->age}</br>";
            }
        }
        // إنشاء ثلاثة أصناف ترث الصنف الرئيسي
        class Teacher extends Person {
            function teach() {
                echo "He teach Math in school</br>";
                $this->get_info(); // استدعاء الدالة من الصنف الرئيسي
            }
        }
        class Businessman extends Person {
            function business() {
                echo "He is a Businessman</br>";
                $this->get_info();
            }
        }
        class Footballer extends Person {
            function football() {
                echo "He is a Footballer</br>";
                $this->get_info();
            }
        }
        $teacher = new Teacher("Hassan", 55);
        $teacher->teach();
        $business = new Businessman("Jod", 45);
        $business->business();
        $footballer = new Footballer("Mar", 20);
        $footballer->football();
        ?>
        PHP),
        $result("He teach Math in school\nName : Hassan , Age : 55\nHe is a Businessman\nName : Jod , Age : 45\nHe is a Footballer\nName : Mar , Age : 20"),
        'أنشأت صنفًا رئيسيًّا يحتوي على بانٍ يستقبل قيمتين: الاسم والعمر، ودالّة تحتوي على جملة طباعة لهما.',
        'أنشأت ثلاثة أصناف ترث الصنف الرئيسيّ، وتحتوي كلّ منها على دالّة خاصّة بها، باستخدام كلمة extends.',
        'أنشأت كائنات من الأصناف الثلاثة، وبما أنّها ترث صنفًا يستقبل قيمتين أدخلها.',
    ]],
    'php-objects-7-56' => ['sequence' => [
        'إنشاء صنف للسيّارات يحتوي على دالّة بخصائص السيّارة، واستخدامها في صنف وريث بشكل مختلف كالآتي:',
        $code('إعادة تعريف properties()', <<<'PHP'
        <?php
        class car {
            public $type;
            public $color;
            public $model;
            function __construct($type, $color, $model) {
                $this->type = $type;
                $this->color = $color;
                $this->model = $model;
            }
            public function properties() {
                echo "Car type : {$this->type} , color : {$this->color} , model : {$this->model} <br>";
            }
        }
        class Xcar extends car {
            private $number;
            function __construct($type, $color, $model, $num) {
                $this->number = $num;
                $this->type = $type;
                $this->color = $color;
                $this->model = $model;
            }
            public function properties() {
                echo "Car type : {$this->type} , color : {$this->color} , model : {$this->model} , number : {$this->number} <br>";
                echo "يمكن إضافة أو إزالة أي بيانات داخل الدالة";
            }
        }
        $xcar = new Xcar("c12", "Black", 2020, 123456);
        $xcar->properties();
        ?>
        PHP),
        $result("Car type : c12 , color : , model : 2020 , number : 123456\nيمكن إضافة أو إزالة أي بيانات داخل الدالة"),
        'عند إنشاء صنف الأب أنشأت بانيًا من ثلاثة متغيّرات، ثمّ أنشأت دالّة لإعادة استخدامها لاحقًا.',
        'إنشاء صنف يرث الصنف الرئيسيّ، وإعادة استخدام الدالّة فيه، ولكن أضفت قيمة جديدة في الباني الخاصّ بهذا الصنف، واستخدمته في الدالّة.',
    ]],
    'php-objects-8-57' => ['sequence' => [
        'استخدام الرمز (::) خارج الصنف:',
        $code('استخدام :: خارج الصنف', <<<'PHP'
        <?php
        class MyClass {
            const CONST_VALUE = 'قيمة ثابتة';
        }

        $classname = 'MyClass';
        // من الإصدار 5.3.0
        echo $classname::CONST_VALUE . "</br>";

        echo MyClass::CONST_VALUE;
        ?>
        PHP),
        $result("قيمة ثابتة\nقيمة ثابتة"),
    ]],
    'php-objects-9-57' => ['sequence' => [
        'استخدام الرمز (::) من داخل الصنف:',
        $code('استخدام :: داخل الصنف', <<<'PHP'
        <?php
        class MyClass {
            const CONST_VALUE = 'قيمة ثابتة';
        }

        $classname = 'MyClass';
        // منذ الإصدار 5.3.0
        echo $classname::CONST_VALUE . "</br>";
        echo MyClass::CONST_VALUE . "</br>";
        ?>
        <?php
        class OtherClass extends MyClass
        {
            public static $my_static = 'static var';

            public static function doubleColon() {
                echo parent::CONST_VALUE . "</br>"; // الاستدعاء داخل الصنف
                echo self::$my_static . "</br>";
            }
        }

        $classname = 'OtherClass';
        // منذ الإصدار 5.3.0
        $classname::doubleColon();
        OtherClass::doubleColon();
        ?>
        PHP),
    ]],
    'php-objects-11-60' => ['sequence' => [
        'توضيح مفهوم التغليف على شركة ما:',
        'أنشئ صنفًا باسم الطالب، وعرّف فيه المتغيّرات: الاسم الأوّل ونوعه، كما يأتي:',
        $code('Student', <<<'PHP'
        <?php
        class Student {
            private $firstname;
            private $gender;

            public function getFirstName() {
                return $this->firstname;
            }
            public function setFirstName($firstname) {
                $this->firstname = $firstname;
                echo("First name is set to ".$firstname);
                echo("<br>");
            }

            public function getGender() {
                return $this->gender;
            }
            public function setGender($gender) {
                $this->gender = $gender;
                echo("Gender is set to ".$gender);
                echo("<br>");
            }
        }
        $student = new Student();
        $student->setFirstName('Ahmad');
        $student->setGender('Male'); ?>
        PHP),
    ]],
];
