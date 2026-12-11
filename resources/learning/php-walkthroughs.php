<?php

return [
    'about' => [
        'لغة PHP (Hypertext PreProcesser)',
        [
            [
                'heading' => 'من مميّزات لغة (PHP)',
                'explanation' => 'فكّر في قائمة المقصف. لو غيّر البائع السعر مرة واحدة، تُظهر PHP السعر الجديد لمن يفتح القائمة. ويمكنك تعلّم اللغة محليًا على جهازك لأنها مفتوحة المصدر وتعمل على أنظمة متعددة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $juicePrice = 4;
                echo "Juice: $juicePrice";
                PHP_EXAMPLE,
                'prompt' => 'ماذا يعرض البرنامج إذا غيّرت السعر إلى 5؟',
                'answer' => 'يعرض Juice: 5. غيّرنا السعر في مكان واحد، فظهر الرقم الجديد في الناتج.',
            ],
            [
                'heading' => 'من وظائف لغة (PHP)',
                'explanation' => 'قد تستخدم صفحة تسجيل النشاط PHP لاستقبال الاسم، أو تستخدمها صفحة المكتبة لقراءة الكتب من قاعدة البيانات. تخيّل الخادم موظفًا يعطي كل زائر المعلومات التي طلبها.',
                'prompt' => 'إذا ضغطت «عرض الكتب»، من يستطيع قراءة البيانات وإرسالها إلى صفحتك؟',
                'answer' => 'خادم الموقع. يشغّل PHP لجلب البيانات، ثم يرسل للمتصفح صفحة أو بيانات جاهزة للعرض.',
            ],
        ],
    ],
    'setup' => [
        'تهيئة بيئة العمل',
        [
            [
                'heading' => 'الأدوات اللازمة لتعلّم لغة PHP',
                'explanation' => 'تحتاج إلى ثلاثة أشياء: محرّر تكتب فيه، وخادم ينفّذ PHP، ومتصفح يعرض النتيجة. يمكنك كتابة الملف في Visual Studio Code ثم تشغيله عبر Apache وفتحه في Chrome أو Firefox.',
                'prompt' => 'أين تعدّل جملة echo إذا كتبتها بشكل خاطئ؟',
                'answer' => 'في محرّر الأكواد. احفظ الملف بعدها، ثم حدّث الصفحة في المتصفح لترى النتيجة.',
            ],
            [
                'heading' => 'تنزيل وتنصيب Xampp',
                'explanation' => 'المحرّر مكان كتابة الملف، وXAMPP يشغّل Apache على جهازك. بعد التثبيت أنشئ مجلدًا جديدًا لتمرينك داخل htdocs.',
                'code' => <<<'PHP_EXAMPLE'
                htdocs/
                  school-lab/
                    index.php
                PHP_EXAMPLE,
                'prompt' => 'هل تحتاج إلى حجز موقع على الإنترنت حتى تجرب هذا الملف؟',
                'answer' => 'لا. تعمل التجربة على جهازك عبر localhost.',
            ],
            [
                'heading' => 'طريقة استخدام حزمة XAMPP',
                'explanation' => 'شغّل Apache من لوحة XAMPP، ثم افتح اسم مجلد التمرين من المتصفح. جرّب كتابة اسم المجلد كما هو في جهازك.',
                'code' => <<<'PHP_EXAMPLE'
                http://localhost/school-lab/
                PHP_EXAMPLE,
                'prompt' => 'إذا سمّيت المجلد club بدل school-lab، كيف يصبح الرابط؟',
                'answer' => 'http://localhost/club/. يطابق الجزء بعد localhost اسم المجلد.',
            ],
        ],
    ],
    'syntax' => [
        'البنية الأساسيّة للغة PHP (PHP SYNTAX)',
        [
            [
                'heading' => 'الصيغة العامّة',
                'explanation' => 'يخبر الوسم <?php الخادم أن الجزء التالي تعليمات PHP. ضع فاصلة منقوطة بعد التعليمة في هذا المثال، مثل نقطة في نهاية الجملة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                echo 'Ready';
                echo 6 * 2;
                PHP_EXAMPLE,
                'prompt' => 'ماذا يظهر إذا استبدلت 2 بالعدد 3؟',
                'answer' => 'يظهر Ready18؛ الطباعة هنا لا تضيف مسافة أو سطرًا بين التعليمتين تلقائيًا.',
            ],
        ],
    ],
    'output' => [
        'جملة الطباعة بلغة PHP',
        [
            [
                'heading' => 'جملة الطباعة بلغة PHP',
                'explanation' => 'اطلب من البرنامج أن يكتب جملة باستخدام echo أو print. استعمل فاصلة مع echo لإرسال أكثر من جزء، أو النقطة . لربط الأجزاء في نص واحد.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                echo 'Score: ', 7 + 2, PHP_EOL;
                print 'Well done!';
                PHP_EXAMPLE,
                'prompt' => 'ما الرقم الذي يظهر؟',
                'answer' => 'يظهر 9، لأن PHP يجمع 7 و2 قبل الطباعة.',
            ],
            [
                'heading' => 'كتابة التعليقات بلغة PHP',
                'explanation' => 'التعليق رسالة تتركها لنفسك أو لصديق يقرأ الكود. تستطيع كتابة تعليق بسطر واحد أو بعدة أسطر.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                // echo 'Red';
                echo 'Blue';
                /* هذه ملاحظة
                   من سطرين. */
                PHP_EXAMPLE,
                'prompt' => 'أي لون سيظهر؟',
                'answer' => 'Blue فقط؛ سطر Red تعليق، لذلك لا ينفّذه PHP.',
            ],
        ],
    ],
    'includes' => [
        'استدعاء الملفّات وتحميلها (include, require)',
        [
            [
                'heading' => 'الصيغة العامّة لاستدعاء الملفّات وتحميلها',
                'explanation' => 'تخيّل أن ثلاث صفحات لها نفس القائمة. اكتب القائمة في menu.php، ثم استدعِها في كل صفحة. يشير __DIR__ إلى مجلد الملف الحالي في المثال.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                require __DIR__ . '/menu.php';
                echo '<p>أخبار الصف</p>';
                PHP_EXAMPLE,
                'prompt' => 'أين تغيّر اسم القائمة لتظهر التسمية الجديدة في الصفحات الثلاث؟',
                'answer' => 'في menu.php. أما إذا كان هذا الملف ضروريًا ولا يمكن إكمال الصفحة دونه، فاستعمل require.',
            ],
        ],
    ],
    'variables' => [
        'المتغيّرات (Variables) بلغة PHP',
        [
            [
                'heading' => 'أهمّ ميّزات المتغيّرات بلغة PHP',
                'explanation' => 'المتغيّر مثل بطاقة تحمل اسمًا ورقمًا. عند زيادة نقاطك يمكن تبديل الرقم على البطاقة دون تغيير اسمها.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $score = 4;
                $score = $score + 3;
                PHP_EXAMPLE,
                'prompt' => 'ما قيمة $score الآن؟',
                'answer' => '7، لأن السطر الثاني قرأ القيمة القديمة وأضاف إليها 3.',
            ],
            [
                'heading' => 'شروط تعريف المتغيّرات بلغة PHP',
                'explanation' => 'ابدأ اسم المتغير بـ $ ثم بحرف أو شرطة سفلية. اكتب اسمًا يساعدك على تذكّر ما يحمله، وتجنب المسافات داخل الاسم.',
                'prompt' => 'أيّهما يصلح: $team2 أم $2team؟',
                'answer' => '$team2 يصلح؛ الرقم يأتي بعد حرف. $2team يبدأ برقم بعد علامة $.',
            ],
            [
                'heading' => 'جملة طباعة المتغيّرات (Variables) بلغة PHP',
                'explanation' => 'إذا أردت إظهار ما في المتغير، أعط اسمه إلى echo. تستطيع وضع وصف بجانبه بدل إظهار الرقم وحده.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $points = 8;
                echo 'Points: ' . $points;
                PHP_EXAMPLE,
                'prompt' => 'ماذا يظهر؟',
                'answer' => 'Points: 8. النقطة تصل النص بالرقم عند إخراجه.',
            ],
        ],
    ],
    'types' => [
        'أنواع البيانات في لغة PHP',
        [
            [
                'heading' => 'أنواع البيانات في لغة PHP',
                'explanation' => 'استخدم نصًا لاسم الطالب، وعددًا صحيحًا لعدد محاولاته، وعددًا عشريًا لقياس طوله، وقيمة منطقية لتحديد مشاركته. استخدم مصفوفة لقائمة علاماته، وكائنًا لبطاقته، وnull إذا لم تحصل على قيمة بعد. وبعض الموارد التي تديرها PHP، مثل بعض مقابض الملفات، لها نوع resource.',
                'prompt' => 'ما الفرق بين 0 وnull عند حفظ عدد المحاولات؟',
                'answer' => '0 يعني أنك تعرف العدد وأنه صفر. null قد تعني أن العدد لم يُسجّل بعد.',
            ],
            [
                'heading' => 'معرفة نوع البيانات',
                'explanation' => 'هل «12» عدد تجمعه أم نص تعرضه على البطاقة؟ في PHP تغيّر علامتا الاقتباس النوع. ابدأ بفحص var_dump، ثم استخدم gettype إذا أردت اسم النوع فقط.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                var_dump(12, '12', 2.5, true);
                echo gettype('12');
                PHP_EXAMPLE,
                'prompt' => 'لماذا يظهر نوع \'12\' على أنه string؟',
                'answer' => 'لأن علامتي الاقتباس تجعلان 1 و2 حرفين داخل نص.',
            ],
        ],
    ],
    'constants' => [
        'الثوابت بلغة PHP (PHP Constants)',
        [
            [
                'heading' => 'الصيغة العامّة لتعريف الثابت',
                'explanation' => 'في مسابقة العلامة الكاملة ثابتة، لكن علامة كل مشارك تختلف. سمِّ الحد الأقصى باسم يمكن قراءته بسهولة، ولا تضف $ عند طباعة الثابت.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                define('MAX_SCORE', 20);
                $score = 14;
                echo $score . '/' . MAX_SCORE;
                PHP_EXAMPLE,
                'prompt' => 'إذا أصبحت علامة الطالب 17، أي قيمة تعدّل؟',
                'answer' => 'عدّل $score إلى 17. قيمة MAX_SCORE تظل 20.',
            ],
        ],
    ],
    'operators' => [
        'العمليّات بلغة PHP',
        [
            [
                'heading' => 'العمليّات الحسابيّة (Arithmetic operators)',
                'explanation' => 'لو وزّعت 11 ملصقًا على مجموعات من 4، يبقى 3. العامل % يعطيك الباقي فقط.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                echo 11 % 4;
                PHP_EXAMPLE,
                'prompt' => 'ماذا يحدث إذا وزعت 12 بدل 11؟',
                'answer' => 'تصبح النتيجة 0؛ تُقسم 12 على 4 من دون باقٍ.',
            ],
            [
                'heading' => 'عمليّات تعيين القيم والإحالة (Assignment operators)',
                'explanation' => 'اكتب += لإضافة قيمة جديدة إلى القيمة المخزنة. كأنك تزيد العدد على بطاقة النقاط بدل وضع بطاقة جديدة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $points = 5;
                $points += 2;
                echo $points;
                PHP_EXAMPLE,
                'prompt' => 'ما الرصيد الجديد؟',
                'answer' => '7. كتابة $points += 2 لها نفس الأثر هنا مثل $points = $points + 2.',
            ],
            [
                'heading' => 'عمليّات المقارنة (Comparison operators)',
                'explanation' => 'اسأل مثلًا: هل وصل الطالب إلى حد النجاح؟ تعطي المقارنة true أو false. تستخدم === عندما يهمك تطابق القيمة والنوع معًا.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                var_dump(50 >= 50, 5 === '5');
                PHP_EXAMPLE,
                'prompt' => 'أي المقارنتين تعطي true؟',
                'answer' => 'الأولى؛ تشمل >= المساواة. الثانية تقارن عددًا بنص، فنوعاهما مختلفان.',
            ],
            [
                'heading' => 'العمليّات المنطقيّة (Logical operators)',
                'explanation' => 'للمشاركة في الرحلة قد تحتاج موافقة ومقعدًا. الرمز && يطلب تحقق الشرطين؛ || يكفيه أحدهما.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $permission = true;
                $seat = false;
                var_dump($permission && $seat);
                PHP_EXAMPLE,
                'prompt' => 'هل يمكنه المشاركة وفق هذا الشرط؟',
                'answer' => 'لا. الشرط أعاد false لأن المقعد غير متاح.',
            ],
            [
                'heading' => 'العمليّات النصّيّة (String operators)',
                'explanation' => 'تعمل النقطة . مثل لصق كلمتين في شريط واحد. اكتب المسافة بنفسك إذا أردت الفصل بينهما.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                echo 'Web' . '12';
                PHP_EXAMPLE,
                'prompt' => 'هل الناتج 12 أم Web12؟',
                'answer' => 'Web12؛ النقطة تربط النصوص هنا.',
            ],
        ],
    ],
    'forms' => [
        'إرسال البيانات get & post',
        [
            [
                'heading' => 'طريقة POST',
                'explanation' => 'تخيّل أنك تضغط «أرسل اسمي». يرسل المتصفح الاسم مع الطلب، ويقرأ PHP المفتاح الذي كتبته في name.',
                'code' => <<<'PHP_EXAMPLE'
                <form method="post">
                    <input name="player" aria-label="اسم اللاعب">
                    <button>إرسال</button>
                </form>
                PHP_EXAMPLE,
                'prompt' => 'ماذا تكتب في PHP لقراءة الاسم إن وُجد؟',
                'answer' => 'تقرأ $_POST[\'player\'] ?? \'\'. تحقّق من النص قبل استعماله، واستعمل htmlspecialchars إذا عرضته في صفحة.',
            ],
            [
                'heading' => 'طريقة GET',
                'explanation' => 'رابط البحث يشبه ورقة تحمل كلمة البحث. هذا مفيد عندما ترسل الرابط لصديق ليحصل على نفس البحث.',
                'code' => <<<'PHP_EXAMPLE'
                http://localhost/school-lab/?q=books
                PHP_EXAMPLE,
                'prompt' => 'ما اسم مفتاح البحث وما قيمته؟',
                'answer' => 'المفتاح q، والقيمة books. يمكنك قراءتها من $_GET[\'q\'].',
            ],
        ],
    ],
    'conditions' => [
        'الجمل الشرطيّة بلغة PHP',
        [
            [
                'heading' => 'الجملة الشرطيّة (if Statement)',
                'explanation' => 'إذا تحقّق الشرط تُنفّذ الجملة الموجودة بين الأقواس المعقوفة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $score = 7;
                if ($score >= 5) { echo 'Pass'; }
                PHP_EXAMPLE,
                'prompt' => 'ماذا يظهر عندما score تساوي 4؟',
                'answer' => 'لا يظهر شيء من هذه الجملة؛ 4 أقل من 5.',
            ],
            [
                'heading' => 'الجملة الشرطيّة (if...else Statement)',
                'explanation' => 'ضع عملًا للحالة الأولى، وعملًا بديلًا بعد else إن لم تتحقق.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $score = 4;
                if ($score >= 5) { echo 'Pass'; } else { echo 'Try again'; }
                PHP_EXAMPLE,
                'prompt' => 'ما الناتج؟',
                'answer' => 'Try again. نفّذ PHP فرع else.',
            ],
            [
                'heading' => 'الجملة الشرطيّة (if...elseif…else Statement)',
                'explanation' => 'عند وجود أكثر من مستوى، افحص الأعلى أولًا ثم الأدنى منه.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $score = 9;
                if ($score >= 9) { echo 'Gold'; }
                elseif ($score >= 5) { echo 'Silver'; }
                else { echo 'Practice'; }
                PHP_EXAMPLE,
                'prompt' => 'لماذا لا تظهر Silver أيضًا؟',
                'answer' => 'يكتفي PHP بأول فرع تحقّق؛ فحص 9 نجح أولًا.',
            ],
            [
                'heading' => 'الجملة الشرطيّة (switch Statement)',
                'explanation' => 'عند الاختيار بين قيم محددة، ضع كل قيمة بعد case. استخدم break لإنهاء الحالة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $day = 'Tue';
                switch ($day) {
                    case 'Mon': echo 'PHP'; break;
                    case 'Tue': echo 'Lab'; break;
                    default: echo 'Rest';
                }
                PHP_EXAMPLE,
                'prompt' => 'ماذا يظهر إذا صار اليوم Fri؟',
                'answer' => 'Rest؛ لا توجد حالة باسم Fri فاختار PHP الفرع default.',
            ],
        ],
    ],
    'loops' => [
        'جمل التكرار بلغة PHP',
        [
            [
                'heading' => 'حلقة التكرار while',
                'explanation' => 'تفحص الشرط قبل أول دورة. كرّر حتى لا يبقى شيء تريد معالجته.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $n = 2;
                while ($n > 0) { echo $n; $n--; }
                PHP_EXAMPLE,
                'prompt' => 'ما الرقمان اللذان يظهران؟',
                'answer' => '2 ثم 1. عند 0 يتوقف التكرار.',
            ],
            [
                'heading' => 'جملة التكرار do…while',
                'explanation' => 'تجرب الأمر مرة على الأقل، ثم تقرّر هل تكرره.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $n = 0;
                do { echo 'Try'; } while ($n > 0);
                PHP_EXAMPLE,
                'prompt' => 'هل يظهر Try؟',
                'answer' => 'نعم مرة واحدة. فحص الشرط يأتي بعد تنفيذ الأمر.',
            ],
            [
                'heading' => 'جملة التكرار forLoop',
                'explanation' => 'استخدم for عندما تعرف البداية والنهاية وكيف يتغير العداد.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                for ($n = 1; $n <= 3; $n++) { echo $n; }
                PHP_EXAMPLE,
                'prompt' => 'كيف تجعل الحلقة تعرض 1 و2 فقط؟',
                'answer' => 'استبدل <= بـ < ليصبح الشرط $n < 3.',
            ],
            [
                'heading' => 'Foreach',
                'explanation' => 'إذا كانت لديك قائمة جاهزة، تعطيك foreach كل عنصر بالتتابع.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                foreach (['PHP', 'SQL'] as $subject) { echo $subject . ' '; }
                PHP_EXAMPLE,
                'prompt' => 'ماذا يحدث إذا أضفت HTML للقائمة؟',
                'answer' => 'ستطبع الحلقة HTML أيضًا دون تعديل شرط أو عدّاد.',
            ],
        ],
    ],
    'functions' => [
        'الدوال PHP function',
        [
            [
                'heading' => 'الدوال الأساسيّة البسيطة',
                'explanation' => 'احفظ مجموعة أوامر داخل اسم تستطيع استدعاءه وقت الحاجة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                function sayHello() { echo 'Hello'; }
                sayHello();
                PHP_EXAMPLE,
                'prompt' => 'ماذا لو حذفت سطر الاستدعاء؟',
                'answer' => 'لن يظهر Hello. تعريف الدالة وحده لا يشغّلها.',
            ],
            [
                'heading' => 'دالّة تستقبل قيمة أو أكثر',
                'explanation' => 'المعاملات مثل المكونات التي تسلّمها للدالة. في كل استدعاء يمكنك إرسال قيم مختلفة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                function showPrice(int $price, int $count = 1) { echo $price * $count; }
                showPrice(3, 2);
                PHP_EXAMPLE,
                'prompt' => 'ماذا يظهر إذا ناديت showPrice(3) فقط؟',
                'answer' => '3؛ أغفلت العدد فاستعمل PHP القيمة الافتراضية 1.',
            ],
            [
                'heading' => 'دالّة تعيد قيمة أو أكثر',
                'explanation' => 'تستطيع الدالة إرجاع الناتج بدل عرضه، فتستخدمه في عملية أخرى. وعندما تحتاج أكثر من قيمة، ضعها في مصفوفة وأعد المصفوفة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                function square(int $n): int { return $n * $n; }
                $total = square(3) + 1;
                echo $total;
                PHP_EXAMPLE,
                'prompt' => 'ما الناتج النهائي؟',
                'answer' => '10؛ الدالة أعادت 9، ثم أضفنا 1 خارجها.',
            ],
        ],
    ],
    'arrays' => [
        'المصفوفة array',
        [
            [
                'heading' => 'المصفوفة array',
                'explanation' => 'بدل إنشاء متغيّر لكل لاعب، اجمع أسماء الفريق في قائمة واحدة. الرقم الأول في القائمة العادية هو 0.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $team = ['Mona', 'Sami'];
                $team[] = 'Omar';
                echo $team[1];
                PHP_EXAMPLE,
                'prompt' => 'أي اسم سيظهر؟',
                'answer' => 'Sami. المفتاح 1 يقرأ العنصر الثاني، وإضافة Omar لا تغيّر مكانه.',
            ],
        ],
    ],
    'array-types' => [
        'أنواع المصفوفات بلغة PHP',
        [
            [
                'heading' => 'المصفوفات البسيطة',
                'explanation' => 'يمكنك أن تصل إلى عنصر باستعمال رقمه. هذا مفيد عندما يكون ترتيب القائمة أهم من اسم كل موضع.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $colors = ['Red', 'Blue', 'Green'];
                echo $colors[0];
                PHP_EXAMPLE,
                'prompt' => 'ما أول عنصر؟',
                'answer' => 'Red؛ القائمة تبدأ بالفهرس 0.',
            ],
            [
                'heading' => 'دالّة العدّ The count () Function',
                'explanation' => 'تخبرك count كم عنصرًا في المصفوفة. إذا تغيّرت القائمة فحدّ التكرار يتغير معها.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $snacks = ['Apple', 'Dates'];
                echo count($snacks);
                PHP_EXAMPLE,
                'prompt' => 'ما الناتج بعد إضافة عنصر ثالث؟',
                'answer' => '3؛ تحسب count العناصر الموجودة.',
            ],
            [
                'heading' => 'مصفوفات ذات المفاتيح',
                'explanation' => 'استخدم مفتاحًا واضحًا مثل math للوصول إلى علامة الرياضيات بدل حفظ ترتيب المواد.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $marks = ['math' => 85, 'php' => 91];
                $marks['math'] = 88;
                echo $marks['math'];
                PHP_EXAMPLE,
                'prompt' => 'لماذا لا تصبح المصفوفة ثلاثة عناصر؟',
                'answer' => 'لأن مفتاح math موجود أصلًا؛ الإسناد غيّر قيمته بدل إضافة مفتاح جديد.',
            ],
            [
                'heading' => 'خصائص مصفوفة ذات المفاتيح',
                'explanation' => 'اختر مفاتيح واضحة. في PHP، المفتاح \'8\' يتحول إلى العدد 8، لكن \'08\' يبقى نصًا.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $items = ['8' => 'A', '08' => 'B'];
                echo count($items);
                PHP_EXAMPLE,
                'prompt' => 'هل تتوقع عنصرًا واحدًا أم عنصرين؟',
                'answer' => 'عنصران؛ 8 و\'08\' مفتاحان مختلفان.',
            ],
        ],
    ],
    'textbook-questions' => [
        'الأسئلة',
        [
            [
                'heading' => 'الأسئلة',
                'explanation' => 'جرّب شرح الفكرة لشخص آخر بجملة واحدة. إذا تعثرت، افتح الإجابة ثم اكتب مثالًا من عندك.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                $names = ['Rami', 'Lina'];
                foreach ($names as $name) { echo $name . ' '; }
                PHP_EXAMPLE,
                'prompt' => 'ما نوع المصفوفة هنا؟ وما ناتج الحلقة؟',
                'answer' => 'مصفوفة بسيطة مفهرسة، والناتج Rami Lina. راجع إجابات أسئلة الكتاب أدناه بعد محاولتك.',
            ],
        ],
    ],
    'oop-concept' => [
        'البرمجة الكينونيّة (Object-oriented Programming (OOP))',
        [
            [
                'heading' => 'البرمجة الكينونيّة',
                'explanation' => 'تخيّل أنك تبني لعبة فيها لاعبان. لكل لاعب اسم ونقاط وأفعال مثل تسجيل هدف. عندما يرتب البرنامج هذه الأشياء معًا، يسهل عليك معرفة مَن تغيّرت نقاطه.',
                'prompt' => 'لو سجّل اللاعب الأول هدفًا، أي بيانات تتغير؟',
                'answer' => 'نقاط اللاعب الأول فقط. فكّر في كل لاعب على أنه كائن مستقل.',
            ],
            [
                'heading' => 'الحالة أو الوضع (state) والسلوكيّات (behavior)',
                'explanation' => 'حالة المصباح هي مضاء أو مطفأ. أما تشغيله وإطفاؤه فهما أفعال تغيّر حالته.',
                'prompt' => 'صنّف «مفتوح» و«إغلاق» في مثال الباب.',
                'answer' => 'مفتوح حالة الباب، والإغلاق سلوك يغيّر هذه الحالة.',
            ],
        ],
    ],
    'class-object' => [
        'الكيان (Object) والصنف (Class)',
        [
            [
                'heading' => 'الكيان (Object)',
                'explanation' => 'الكيان نسخة محددة، مثل كرة فريقك. قد تتشابه كرتان في شكل الصنع وتختلفان في اللون.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Ball { public string $color = 'Blue'; }
                $first = new Ball();
                $second = new Ball();
                $first->color = 'Red';
                echo $second->color;
                PHP_EXAMPLE,
                'prompt' => 'ما لون الكرة الثانية؟',
                'answer' => 'Blue. تغيير لون الأولى لم يصل إلى النسخة الثانية.',
            ],
            [
                'heading' => 'الصنف (Class)',
                'explanation' => 'الصنف يشبه قالب البسكويت. يحدد شكل كل القطع، ويمكن أن تختلف القطع في الزينة.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Badge { public int $points = 0; }
                $badge = new Badge();
                echo $badge->points;
                PHP_EXAMPLE,
                'prompt' => 'أيُّ كلمة تنشئ نسخة من الصنف؟',
                'answer' => 'new. السطر class يصف القالب، وnew يصنع منه كائنًا.',
            ],
            [
                'heading' => 'مفهوم البرمجة الكينونيّة (Object-oriented)',
                'explanation' => 'قسّم المسؤوليات. يمكن لكائن البطاقة أن يعرف نقاطه، ويمكن لكائن الفريق أن يعرف أعضاءه. لكل كائن دور مفهوم.',
                'prompt' => 'لماذا تفصل اللاعب عن الفريق في الكود؟',
                'answer' => 'حتى تتغيّر نقاط اللاعب في الكائن المناسب، بينما يحتفظ الفريق بقائمة أعضائه.',
            ],
            [
                'heading' => 'خاصيّة الوصول لعناصر الصنف (الخصائص (المتغيّرات) والدوال)',
                'explanation' => 'فكّر في باب غرفة الأجهزة: public مثل باب مسموح للجميع، وprivate مثل باب لا يفتحه إلا المسؤول داخل الغرفة، وprotected يسمح به داخل العائلة البرمجية أيضًا.',
                'prompt' => 'أي كلمة تجعل قيمة داخلية يستعملها الصنف نفسه فقط؟',
                'answer' => 'private. ستطبّق ذلك مرة أخرى في موضوع التغليف.',
            ],
        ],
    ],
    'constructor' => [
        'الباني (Constructor)',
        [
            [
                'heading' => 'الباني (Constructor)',
                'explanation' => 'الباني مثل موظف استقبال يكتب اسمك على بطاقتك عند استلامها. عند استعمال new يصل الاسم إلى الباني فيجهّز الكائن فورًا.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Ticket
                {
                    public function __construct(public string $name) {}
                }
                $ticket = new Ticket('Lina');
                echo $ticket->name;
                PHP_EXAMPLE,
                'prompt' => 'ماذا يظهر إذا أنشأت بطاقة باسم Sami؟',
                'answer' => 'يظهر Sami؛ قيمة المعامل الذي أعطيته للباني أصبحت اسم البطاقة.',
            ],
        ],
    ],
    'destructor' => [
        'الهدّام (Destructor)',
        [
            [
                'heading' => 'الهدّام (Destructor)',
                'explanation' => 'تخيّل عامل المختبر يعيد الأدوات إلى أماكنها عند انتهاء النشاط. يمكن للهدّام أداء تنظيف مشابه عندما ينتهي عمر الكائن.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class BorrowedTool
                {
                    public function __destruct() { echo 'Returned'; }
                }
                $tool = new BorrowedTool();
                unset($tool);
                PHP_EXAMPLE,
                'prompt' => 'متى يظهر Returned هنا؟',
                'answer' => 'عند إتلاف الكائن بعد إزالة مرجعه الوحيد باستعمال unset.',
            ],
        ],
    ],
    'inheritance' => [
        'الوراثة (Inheritance)',
        [
            [
                'heading' => 'تعريف الوراثة (Inheritance)',
                'explanation' => 'الدراجة نوع من المركبات. يمكنك استعمال حركة المركبة في صنف الدراجة بدل تكرارها.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Vehicle { public function move() { echo 'Moving'; } }
                class Bike extends Vehicle {}
                (new Bike())->move();
                PHP_EXAMPLE,
                'prompt' => 'هل تحتاج إلى كتابة move مرة ثانية داخل Bike؟',
                'answer' => 'لا. Bike يرث الطريقة العامة من Vehicle بفضل extends.',
            ],
        ],
    ],
    'overriding' => [
        'إعادة الاستخدام (Overriding)',
        [
            [
                'heading' => 'إعادة الاستخدام (Overriding)',
                'explanation' => 'الفرع يستطيع تخصيص طريقة لديه. مثلًا، جميع التنبيهات تعرض رسالة، وتنبيه الصف يمكنه عرض رسالة تلائم الطلاب.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Notice { public function text(): string { return 'New notice'; } }
                class ClassNotice extends Notice
                {
                    public function text(): string { return 'Class starts now'; }
                }
                echo (new ClassNotice())->text();
                PHP_EXAMPLE,
                'prompt' => 'أي نص يظهر؟',
                'answer' => 'Class starts now؛ استدعينا الطريقة على كائن من الفرع الذي أعاد تعريفها.',
            ],
        ],
    ],
    'scope' => [
        'عامل تحليل النطاق (::) في PHP',
        [
            [
                'heading' => 'عامل تحليل النطاق (::) في PHP',
                'explanation' => 'إذا كان الحد الأقصى يخص صنف الفريق نفسه، يمكنك قراءته من اسم الصنف مباشرة. قد تستعمل self:: داخل الصنف وparent:: للرجوع إلى الأب.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Team { public const MAX_PLAYERS = 5; }
                echo Team::MAX_PLAYERS;
                PHP_EXAMPLE,
                'prompt' => 'هل يلزم إنشاء كائن Team قبل الوصول إلى هذا الثابت؟',
                'answer' => 'لا. MAX_PLAYERS ثابت تابع للصنف؛ نستعمل Team::MAX_PLAYERS مباشرة.',
            ],
        ],
    ],
    'final' => [
        'دلالة كلمة (final keyboard)',
        [
            [
                'heading' => 'دلالة كلمة (final keyboard)',
                'explanation' => 'تخيّل قاعدة تمنع النادي من تغيير طريقة حساب الحضور. تستخدم final لتثبيت تنفيذ طريقة، أو لتمنع إنشاء فرع من صنف كامل.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Club
                {
                    final public function category(): string { return 'School club'; }
                }
                class ChessClub extends Club {}
                echo (new ChessClub())->category();
                PHP_EXAMPLE,
                'prompt' => 'أيمكن لصنف ChessClub استعمال category؟ وهل يمكنه استبدالها؟',
                'answer' => 'يستطيع استخدامها ويظهر School club. لا يستطيع إعادة تعريفها لأنها final.',
            ],
        ],
    ],
    'encapsulation' => [
        'التغليف Encapsulation',
        [
            [
                'heading' => 'التغليف Encapsulation',
                'explanation' => 'تخيّل صندوق تذاكر لا تفتحه مباشرة. تستعمل زر الحجز، والبرنامج يتحقق من وجود تذكرة قبل تسليمها. private تحمي العداد وطريقة الحجز العامة تتحكم فيه.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Tickets
                {
                    private int $left = 1;

                    public function take(): bool
                    {
                        if ($this->left === 0) { return false; }
                        $this->left--;
                        return true;
                    }
                }
                $tickets = new Tickets();
                var_dump($tickets->take(), $tickets->take());
                PHP_EXAMPLE,
                'prompt' => 'لماذا تختلف النتيجة في المحاولة الثانية؟',
                'answer' => 'في الأولى بقيت تذكرة فأعاد true وخصمها. في الثانية لم تبقَ تذاكر فأعاد false.',
            ],
        ],
    ],
    'project-structure' => [
        'ترتيب ملفّات مشروع php',
        [
            [
                'heading' => 'أهمّ خطوات تحويل وترتيب المشروع',
                'explanation' => 'ابدأ بصفحة بسيطة. انقل رأس الصفحة إلى مكان مشترك، ثم استدعِه في الصفحات التي تحتاجه. كرّر الفكرة مع التذييل.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                require __DIR__ . '/includes/header.php';
                echo '<main>برنامج النادي</main>';
                require __DIR__ . '/includes/footer.php';
                PHP_EXAMPLE,
                'prompt' => 'إذا أردت تغيير شعار الصفحات، أي ملف تفحص أولًا؟',
                'answer' => 'includes/header.php؛ فيه الجزء المشترك الذي تعرضه الصفحات قبل محتواها.',
            ],
        ],
    ],
    'oop-review' => [
        'الأسئلة وأسئلة الوحدة',
        [
            [
                'heading' => 'الأسئلة',
                'explanation' => 'اقرأ التعريف ثم قُلْه بطريقتك. اختبر هل تتذكر الصنف والكائن عندما ترى مثالًا صغيرًا.',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                class Desk {}
                $blueDesk = new Desk();
                PHP_EXAMPLE,
                'prompt' => 'حدّد الصنف والكائن في المثال.',
                'answer' => 'Desk اسم الصنف. $blueDesk متغير يشير إلى كائن أنشأه new من ذلك الصنف.',
            ],
            [
                'heading' => 'أسئلة الوحدة',
                'explanation' => 'ارجع إلى مفاهيم الدرسين معًا. جرّب معرفة نوع الأمر قبل الحكم على الناتج: هل يطبع، أم يقرّر، أم يكرّر؟',
                'code' => <<<'PHP_EXAMPLE'
                <?php
                for ($i = 1; $i <= 2; $i++) { echo 'PHP '; }
                PHP_EXAMPLE,
                'prompt' => 'أي جزء يكرّر؟ وأي جزء يطبع؟',
                'answer' => 'for تدير التكرار، وecho تطبع. تظهر PHP مرتين.',
            ],
        ],
    ],
    'unit-project' => [
        'دراسة الحالة ومشروع الوحدة ونموذج التقويم الذاتي',
        [
            [
                'heading' => 'دراسة الحالة',
                'explanation' => 'تخيّل أن النادي المدرسي يحتاج موقعًا يعرض ورشاته. اسأل: ما الصفحات؟ ما المعلومات المشتركة؟ وما الذي يتغير عند الضغط على البحث؟',
                'prompt' => 'اقترح ثلاث صفحات للموقع.',
                'answer' => 'مثلًا: الرئيسية، الورش، التسجيل. حدّد وظيفة كل صفحة قبل كتابة الكود.',
            ],
            [
                'heading' => 'مشروع الوحدة',
                'explanation' => 'اختر تصميمًا بسيطًا وحوّله إلى ملفات PHP. ضع الترويسة في ملف مشترك، وابدأ بنموذج GET للبحث عن ورشة، ثم جرّب نموذج POST لإرسال تسجيل تدريبي.',
                'prompt' => 'كيف تتأكد أن البحث يستخدم GET؟',
                'answer' => 'بعد إرسال البحث يظهر مفتاح البحث وقيمته في الرابط، وتتمكن من إعادة فتح الرابط لعرض البحث نفسه.',
            ],
            [
                'heading' => 'نموذج التقويم الذاتي',
                'explanation' => 'أعطِ نفسك درجة من 1 إلى 3 في كل خطوة: المحاولة، تنفيذ جيد، تنفيذ متقن تستطيع شرحه. ركّز على خطوة واحدة تحتاج لتحسينها.',
                'prompt' => 'أين تبدأ إذا نجحت الصفحات وفشل إرسال النموذج؟',
                'answer' => 'افحص method ثم name للحقل، واطبع قيمة الاختبار بعد أن تتأكد من قراءة $_GET أو $_POST المناسبة.',
            ],
        ],
    ],
];
