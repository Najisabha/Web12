<?php

return [
    'oop-concept' => [
        'الحالة والسلوك في الكائن' => [
            '$object->property; $object->method();',
            [
                '$object' => 'نسخة محددة مثل مصباح القاعة الأولى.',
                'property' => 'خاصية تصف حالته، مثل هل هو مضاء.',
                'method()' => 'طريقة تمثّل سلوكًا، مثل تشغيل المصباح.',
            ],
            'نجمع الحالة والسلوك في كائن لأن أمر تشغيل مصباح واحد يجب أن يغيّر حالة ذلك المصباح تحديدًا.',
            '$lamp->turnOn(); // Turn on this lamp',
        ],
    ],
    'class-object' => [
        'class والخاصية والطريقة' => [
            <<<'PHP'
            class ClassName {
                public bool $property = false;

                public function method(): void {
                    ...
                }
            }
            PHP,
            [
                'class ClassName' => 'يعرّف صنفًا باسم نختاره. بين القوسين المعقوفين نكتب أعضاءه.',
                'public bool $property' => 'خاصية عامة من النوع Boolean تخزّن قيمة لكل كائن.',
                'public function method(): void' => 'طريقة عامة يمكن استدعاؤها. تعني void أنها لا تعيد قيمة.',
            ],
            'نعرّف ما تشترك فيه كل الكائنات مرة واحدة. يمكن لكل نسخة أن تحتفظ بقيمها رغم استعمال تعريف الصنف نفسه.',
            <<<'PHP'
            class Lamp {
                public bool $on = false;

                public function turnOn(): void {
                    $this->on = true;
                }
            }
            PHP,
        ],
        'إنشاء كائن بواسطة new' => [
            '$object = new ClassName($argument);',
            [
                'new' => 'تنشئ نسخة من الصنف.',
                'ClassName(...)' => 'يحدّد الصنف والقيم المرسلة إلى الباني إن وجدت.',
                '$object' => 'المتغيّر الذي نستخدمه للوصول إلى الكائن الجديد.',
            ],
            'يمكن أن ننشئ مصباحين من الصنف نفسه ثم نشغّل واحدًا فقط. كل استدعاء لـ new ينتج كائنًا مستقلًا.',
            '$hallLamp = new Lamp(); $labLamp = new Lamp();',
        ],
        'عامل الوصول -> داخل الكائن وخارجه' => [
            '$object->property; $object->method(); $this->property;',
            [
                '->' => 'تصل إلى عضو من كائن محدد إذا سمحت صلاحيته.',
                'property' => 'اسم خاصية. عند القراءة المباشرة نكتب الاسم الثابت دون علامة $ بعد السهم.',
                'method()' => 'الأقواس تعني استدعاء الطريقة.',
                '$this' => 'الكائن الذي تعمل طريقته حاليًا.',
            ],
            'نستخدم السهم عندما تعتمد العملية على نسخة بعينها. وداخل الطريقة يربط $this التغيير بالنسخة التي استدعت الطريقة.',
            '$lamp = new Lamp(); $lamp->turnOn(); var_dump($lamp->on); // bool(true)',
        ],
    ],
    'constructor' => [
        'الباني __construct' => [
            'public function __construct(string $name) { $this->name = $name; }',
            [
                'public' => 'يسمح باستدعاء الباني من خارج الصنف عبر new.',
                '__construct' => 'اسم خاص يتعرّف إليه PHP ويستدعيه عند إنشاء الكائن.',
                'string $name' => 'المعامل الذي يأتي من أقواس new.',
                '$this->name = $name' => 'ينقل قيمة المعامل المؤقتة إلى خاصية الكائن الحالي.',
            ],
            'نضع التهيئة في الباني لأن اسم الكائن مطلوب منذ لحظة إنشائه. تُصرَّح خاصية name داخل الصنف قبل استخدامها في المثال.',
            <<<'PHP'
            class Student {
                public string $name;

                public function __construct(string $name) {
                    $this->name = $name;
                }
            }

            $student = new Student("Maya");
            PHP,
        ],
        'ترقية خاصية في معاملات الباني' => [
            'public function __construct(private string $name) {}',
            [
                'private' => 'يعلن أن الخاصية تخصّ الصنف المعرّف فقط.',
                'string $name' => 'يصف نوع القيمة التي يستقبلها الباني ويحفظها.',
                '{}' => 'يمكن أن يبقى فارغًا لأن PHP يهيّئ الخاصية المرقّاة تلقائيًا.',
            ],
            'منذ PHP 8، يمكن اختصار التصريح عن الخاصية والإسناد إليها عندما يكون المطلوب تخزين الوسيط نفسه.',
            'class Student { public function __construct(private string $name) {} } $student = new Student("Maya");',
        ],
    ],
    'destructor' => [
        'الهدّام __destruct وunset' => [
            'public function __destruct() { cleanup(); } unset($object);',
            [
                '__destruct()' => 'طريقة خاصة بلا معاملات ينفذها PHP عند إتلاف الكائن، أو أثناء إنهاء الطلب إذا بقي الكائن حيًا.',
                'cleanup()' => 'يمثّل أمر تنظيف نكتبه داخل الطريقة، مثل إغلاق مورد فتحه الكائن.',
                'unset($object)' => 'يزيل مرجع هذا المتغيّر، وقد تبقي مراجع أخرى الكائن حيًا.',
            ],
            'نستخدم الهدّام لتنظيف مورد مرتبط بعمر الكائن. عندما يلزم التنظيف في لحظة محددة نوفّر طريقة واضحة مثل close ونستدعيها عند الانتهاء.',
            'class Timer { public function __destruct() { echo "Done"; } } $timer = new Timer(); unset($timer); // Done',
        ],
    ],
    'inheritance' => [
        'الوراثة بواسطة extends' => [
            'class ChildClass extends ParentClass { ... }',
            [
                'ChildClass' => 'اسم الصنف الأكثر تخصصًا.',
                'extends' => 'تربط الصنف الفرعي بصنف أب واحد في PHP.',
                'ParentClass' => 'الصنف الذي نعيد استخدام سلوكه المشترك. يستطيع الفرع الوصول إلى الأعضاء العامة والمحمية.',
            ],
            'نختار الوراثة عندما يمكن استعمال الفرع بوصفه نوعًا من الأب. الحاسوب نوع من الأجهزة، لذلك يمكن إعادة استخدام تشغيل الجهاز.',
            <<<'PHP'
            class Device {
                public function start(): string {
                    return "Started";
                }
            }

            class Laptop extends Device {}
            echo (new Laptop())->start(); // Started
            PHP,
        ],
        'استدعاء باني الأب بواسطة parent::__construct' => [
            'public function __construct(string $name) { parent::__construct($name); }',
            [
                'parent::' => 'يحدّد أن الاستدعاء موجّه إلى تعريف الصنف الأب.',
                '__construct($name)' => 'يمرّر القيمة إلى باني الأب كي يهيّئ الخصائص التي يديرها.',
            ],
            'إذا كتبنا بانيًا خاصًا بالفرع، نستدعي باني الأب صراحة عندما نحتاج إلى تشغيل خطوات التهيئة المشتركة.',
            'class Device { public function __construct(protected string $name) {} } class Laptop extends Device { public function __construct(string $name) { parent::__construct($name); } }',
        ],
    ],
    'overriding' => [
        'إعادة تعريف طريقة موروثة وparent::method' => [
            'public function method(): string { return parent::method() . " extra"; }',
            [
                'method()' => 'تأخذ اسم طريقة الأب نفسها، مع توقيع متوافق.',
                'public' => 'يحافظ على إمكانية استدعاء الطريقة العامة من الخارج.',
                'parent::method()' => 'يستدعي تنفيذ الأب عند الحاجة إلى إعادة استخدام جزء منه.',
            ],
            'نُبقي طريقة الاستدعاء مألوفة، ونخصّص ما تفعله للنوع الفرعي. استدعاء الأب اختياري عندما نريد توسيع سلوكه.',
            <<<'PHP'
            class Device {
                public function label(): string {
                    return "Device";
                }
            }

            class Laptop extends Device {
                public function label(): string {
                    return parent::label() . " Laptop";
                }
            }

            echo (new Laptop())->label(); // Device Laptop
            PHP,
        ],
    ],
    'scope' => [
        'عامل النطاق :: وثابت الصنف' => [
            'ClassName::CONSTANT; self::CONSTANT;',
            [
                '::' => 'يحدّد النطاق عند الوصول إلى ثابت الصنف أو عضو ساكن.',
                'ClassName' => 'اسم الصنف المطلوب صراحةً.',
                'self' => 'الصنف الذي كُتبت فيه الطريقة أو التعريف.',
                'CONSTANT' => 'اسم ثابت الصنف بلا علامة $.',
            ],
            'الثابت قيمة تتبع تعريف الصنف نفسه. نستخدم اسم الصنف مع :: للحصول عليها دون إنشاء كائن.',
            'class Lab { public const CAPACITY = 20; } echo Lab::CAPACITY; // 20',
        ],
        'خاصية وطريقة ساكنة static' => [
            'ClassName::$property; ClassName::method();',
            [
                'static' => 'يعلن أن العضو يتبع الصنف ويمكن استعماله دون كائن معيّن.',
                '::$property' => 'الوصول إلى خاصية ساكنة، مع علامة $ قبل اسم الخاصية.',
                '::method()' => 'استدعاء طريقة ساكنة. داخلها لا يوجد كائن حالي يشير إليه $this.',
            ],
            'نستخدم عضوًا ساكنًا لوظيفة أو قيمة مشتركة لا تحتاج إلى حالة كائن بعينه. نعتمد على -> عندما تؤثر حالة الكائن في النتيجة.',
            'class Lab { public static int $capacity = 20; public static function seats(): int { return self::$capacity; } } echo Lab::seats(); // 20',
        ],
        'الفرق بين self:: وparent:: وstatic::' => [
            'self::VALUE; parent::VALUE; static::VALUE;',
            [
                'self::' => 'يشير إلى الصنف الذي كُتب فيه الكود.',
                'parent::' => 'يُحيل صراحةً إلى الأب من داخل الصنف الفرعي.',
                'static::' => 'يستخدم الصنف المستدعى فعليًا حتى عندما تكون الطريقة موروثة.',
            ],
            'نختار static:: إذا أردنا أن تستخدم الطريقة الموروثة القيمة التي يحددها الصنف الفرعي عند الاستدعاء.',
            'class Device { public const KIND = "Device"; public static function kind(): string { return static::KIND; } } class Laptop extends Device { public const KIND = "Laptop"; } echo Laptop::kind();',
        ],
    ],
    'final' => [
        'منع الوراثة بواسطة final class' => [
            'final class ClassName { ... }',
            [
                'final' => 'قبل class، تمنع إنشاء صنف يرث من هذا الصنف.',
                'ClassName' => 'اسم الصنف، ويمكن إنشاء كائن منه إذا سمح باقي تعريفه بذلك.',
            ],
            'نغلق الوراثة عندما نريد اعتماد الصنف على عقد ثابت لا يغيّره صنف فرعي، مع إبقاء استعماله المباشر ممكنًا.',
            'final class Ticket {} $ticket = new Ticket();',
        ],
        'منع إعادة تعريف طريقة بواسطة final' => [
            'final public function method(): string { ... }',
            [
                'final' => 'قبل تعريف الطريقة، تمنع الصنف الفرعي من استبدال تنفيذها.',
                'public function' => 'يبقي استدعاء الطريقة متاحًا بحسب محدد الوصول المذكور.',
            ],
            'يمكن السماح بتوسيع الصنف مع حماية تنفيذ طريقة محددة، مثل تعريف رقم تصنيف نريد ثباته.',
            'class Ticket { final public function kind(): string { return "ticket"; } } class LibraryTicket extends Ticket {}',
        ],
    ],
    'encapsulation' => [
        'محددات الوصول public وprotected وprivate' => [
            'public string $title; protected int $limit; private int $count;',
            [
                'public' => 'يسمح بالوصول من خارج الصنف ما دام العضو قابلًا لذلك.',
                'protected' => 'يسمح بالوصول داخل الصنف وعائلته في الوراثة.',
                'private' => 'يقصر الوصول على الصنف الذي عرّف العضو.',
            ],
            'نحدّد من يحق له قراءة الحالة أو تعديلها. نجعل العدد خاصًا مثلًا كي يبقى التعديل محكومًا بطريقة تتحقق من القواعد.',
            'class Counter { private int $count = 0; public function add(): void { $this->count++; } }',
        ],
        'طريقة قراءة Getter وطريقة كتابة Setter' => [
            'public function getName(): string { return $this->name; }',
            [
                'getName()' => 'اسم متعارف عليه لطريقة تعيد قيمة خاصية.',
                'setName($value)' => 'اسم متعارف عليه لطريقة تستقبل قيمة وتتحقق منها قبل تخزينها عند الحاجة.',
                '$this->name' => 'خاصية الكائن التي تُقرأ أو تُعدّل داخل الصنف.',
            ],
            'تمنحنا الطريقة العامة مكانًا نضبط فيه التعديل. يمكن إتاحة القراءة وحدها عندما لا توجد حاجة إلى تعديل القيمة من الخارج.',
            <<<'PHP'
            class Student {
                private string $name = "";

                public function setName(string $name): void {
                    if ($name !== "") {
                        $this->name = $name;
                    }
                }

                public function getName(): string {
                    return $this->name;
                }
            }

            $student = new Student();
            $student->setName("Maya");
            echo $student->getName(); // Maya
            PHP,
        ],
        'صنف مجرّد abstract وطريقة مجرّدة' => [
            'abstract class Shape { abstract public function area(): float; }',
            [
                'abstract class' => 'صنف أساس يمكن أن يضم خصائص وطرقًا مشتركة، ولا ننشئ منه كائنًا مباشرة.',
                'abstract public function' => 'تصرّح بطريقة يوفّر الصنف الفرعي القابل للإنشاء تنفيذها. ينتهي التصريح بـ ;.',
            ],
            'نستخدم الصنف المجرّد عندما توجد بنية مشتركة وتختلف طريقة التنفيذ حسب النوع، مثل حساب مساحة أشكال مختلفة.',
            'abstract class Shape { abstract public function area(): float; } class Square extends Shape { public function area(): float { return 4.0; } }',
        ],
        'واجهة interface وتطبيقها بواسطة implements' => [
            'interface Printable { public function label(): string; } class Ticket implements Printable { ... }',
            [
                'interface Printable' => 'تعرّف عقدًا يبيّن ما يجب أن يستطيع الصنف فعله.',
                'label(): string;' => 'توقيع طريقة عامة مطلوبة، ينتهي بفاصلة منقوطة دون جسم.',
                'implements Printable' => 'يُلزم الصنف القابل للإنشاء بتوفير الطرق المطلوبة بتواقيع متوافقة.',
            ],
            'نستخدم الواجهة لكي نعتمد على سلوك مشترك من أصناف قد لا ترث من الأب نفسه.',
            'interface Printable { public function label(): string; } class Ticket implements Printable { public function label(): string { return "Ticket"; } }',
        ],
    ],
    'project-structure' => [
        'فصل الترويسة والمحتوى والتذييل' => [
            "include 'include/header.php';\n// Page content\ninclude 'include/footer.php';",
            [
                'include' => 'تستدعي الملف في موضع الجملة داخل الصفحة.',
                'include/header.php' => 'مسار الترويسة من index.php إلى مجلد include.',
                'include/footer.php' => 'مسار التذييل، ويأتي استدعاؤه بعد محتوى الصفحة.',
            ],
            'نفصل الأجزاء المشتركة لتعديلها مرة واحدة. مطابقة ترتيب الاستدعاء لترتيب HTML تجعل الترويسة تسبق المحتوى والتذييل يتبعه.',
            "include 'include/header.php';\necho '<h1>Home</h1>';\ninclude 'include/footer.php';",
        ],
        'namespace وuse' => [
            "namespace School;\nuse School\\Reports\\Report;",
            [
                'namespace School' => 'يضع الأصناف المعرّفة في الملف ضمن نطاق School.',
                '\\' => 'يفصل أجزاء الاسم المؤهّل من نطاق إلى آخر.',
                'use' => 'يتيح استعمال اسم Report المختصر بعد أن يصبح الصنف متاحًا بالتحميل المناسب.',
            ],
            'تسمح النطاقات بوجود أصناف لها الاسم القصير نفسه في أجزاء مختلفة من المشروع. نستعمل use حتى لا نكرر المسار الكامل في كل استدعاء.',
            "use School\\Reports\\Report;\n\$report = new Report(); // After loading the class",
        ],
    ],
    'oop-review' => [
        'قراءة تعبير ينشئ كائنًا ثم يستدعي طريقة' => [
            '(new ClassName($argument))->method();',
            [
                'new ClassName($argument)' => 'ينشئ كائنًا ويهيّئه قبل باقي التعبير.',
                '( ... )' => 'يجمع تعبير إنشاء الكائن الذي سنستخدمه.',
                '->method()' => 'ينفّذ طريقة على ذلك الكائن.',
            ],
            'اقرأ المثال حسب ترتيب العمل. أنشئ الكائن أولًا، ثم نفّذ السلوك عليه. لو أردت استعمال الكائن مرة أخرى، خزّنه في متغيّر.',
            'class Badge { public function label(): string { return "PHP"; } } echo (new Badge())->label(); // PHP',
        ],
    ],
    'unit-project' => [
        'جمع الإدخال وإنشاء الكائن وعرض النتيجة' => [
            '$input = $_POST["title"] ?? ""; $page = new Page($input); echo $page->title();',
            [
                '$_POST["title"] ?? ""' => 'يقرأ حقل النموذج أو يستعمل قيمة افتراضية. افحص القيمة قبل قبولها.',
                'new Page($input)' => 'يمرّر القيمة المتحقق منها إلى الباني.',
                '$page->title()' => 'يقرأ عنوان الكائن عبر طريقة واضحة.',
                'htmlspecialchars(...)' => 'يحوّل المحارف الخاصة عند عرض النص داخل HTML.',
            ],
            'نفصل قراءة الطلب عن إدارة البيانات وعن عرضها. بهذا نستطيع فحص كل خطوة على حدة، ويظل كود الصنف قابلًا للاستخدام مع مصادر بيانات أخرى.',
            'class Page { public function __construct(private string $name) {} public function title(): string { return $this->name; } } $page = new Page("PHP"); echo htmlspecialchars($page->title());',
        ],
    ],
];
