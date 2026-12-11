<?php
declare(strict_types=1);

return [
    'php' => [
        'technology' => 'PHP', 'icon' => '&lt;?&gt;', 'title' => 'أساسيات PHP',
        'description' => 'تعرّف كيف يعالج الخادم البيانات ويولّد صفحات ديناميكية باستخدام PHP.',
        'lesson' => 'تُنفَّذ شيفرة PHP على الخادم. ابدأ بمتغير يحمل اسم الطالب، ثم اعرضه داخل صفحة HTML. عند إدراج نص في HTML، استخدم htmlspecialchars لتحويل الرموز الخاصة إلى نص آمن.',
        'file' => 'welcome.php',
        'code' => <<<'CODE'
<?php
$student = 'Web 12';
?>
<h1>مرحباً، <?= htmlspecialchars($student, ENT_QUOTES, 'UTF-8') ?></h1>
CODE,
        'task' => 'أضف متغيراً لاسم الدرس واعرضه داخل فقرة أسفل العنوان.',
        'questions' => [
            ['أين تُنفّذ شيفرة PHP عادةً في تطبيق ويب؟', ['على الخادم', 'في CSS', 'في المتصفح مباشرةً'], 0, 'يعالج الخادم شيفرة PHP ويرسل الناتج إلى المتصفح.'],
            ['بأي رمز يبدأ اسم المتغير في PHP؟', ['#', '$', '@'], 1, 'تبدأ المتغيرات بعلامة الدولار، مثل $student.'],
            ['كيف تعرض نصاً داخل HTML مع حماية رموزه الخاصة؟', ['echo فقط', 'trim', 'htmlspecialchars'], 2, 'تحوّل htmlspecialchars الرموز الخاصة إلى كيانات HTML.'],
        ],
    ],
    'forms' => [
        'technology' => 'PHP', 'icon' => '{ }', 'title' => 'النماذج والطلبات',
        'description' => 'استقبل بيانات النماذج باستخدام POST وتحقق منها قبل معالجتها.',
        'lesson' => 'يرسل نموذج HTML حقوله إلى الخادم. استخدم خاصية name لتسمية الحقل، ثم اقرأ القيمة الموافقة من POST. تحقق من نوع البيانات وصحتها على الخادم حتى إذا كان المتصفح يتحقق منها.',
        'file' => 'form.php',
        'code' => <<<'CODE'
<form method="post">
    <label>البريد الإلكتروني <input type="email" name="email" required></label>
    <button>إرسال</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    echo is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)
        ? 'البريد صالح' : 'تحقق من البريد';
}
CODE,
        'task' => 'أضف حقلاً للاسم وتأكد على الخادم من أن الاسم نص غير فارغ.',
        'questions' => [
            ['ما المصفوفة التي تحتوي حقول النموذج المرسل بطريقة POST؟', ['$_POST', '$_SERVER', '$_GET'], 0, 'تحتوي $_POST حقول النماذج المرسلة بطريقة POST.'],
            ['أين يجب التحقق من البيانات قبل قبولها؟', ['في CSS', 'على الخادم', 'في المتصفح فقط'], 1, 'يمكن إرسال الطلب بطرق تتجاوز تحقق المتصفح.'],
            ['ما الخاصية التي تحدد مفتاح الحقل المرسل؟', ['class', 'placeholder', 'name'], 2, 'تتحول قيمة name إلى مفتاح عند إرسال الحقل.'],
        ],
    ],
    'mysql' => [
        'technology' => 'MySQL', 'icon' => 'SQL', 'title' => 'قواعد بيانات MySQL',
        'description' => 'أنشئ جدولاً واقرأ سجلاته باستعلامات SQL، ثم اربطه بصفحة PHP.',
        'lesson' => 'تخزّن MySQL البيانات في جداول. يعرّف المفتاح الأساسي كل صف بشكل فريد. عند تمرير قيم من المستخدم إلى الاستعلام في PHP، استخدم استعلاماً محضّراً من خلال PDO.',
        'file' => 'lessons.sql',
        'code' => <<<'CODE'
CREATE TABLE lessons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL
);

INSERT INTO lessons (title) VALUES ('أساسيات PHP');
SELECT id, title FROM lessons ORDER BY id;
CODE,
        'task' => 'أضف صفاً جديداً، ثم اعرض صفاً واحداً باستخدام WHERE مع معرّف الدرس.',
        'questions' => [
            ['أي تعليمة تقرأ سجلات جدول؟', ['INSERT', 'SELECT', 'CREATE'], 1, 'تقرأ SELECT الصفوف والأعمدة المحددة.'],
            ['ما وظيفة المفتاح الأساسي؟', ['ترجمة العناوين', 'تكرار السجل', 'تمييز كل صف بقيمة فريدة'], 2, 'المفتاح الأساسي يعرّف كل صف بشكل فريد.'],
            ['كيف تمرر قيمة من المستخدم إلى SQL في PHP؟', ['باستعلام محضّر ومعامل', 'بدمج النص في SQL', 'باستخدام CSS'], 0, 'تفصل معاملات الاستعلام المحضّر القيم عن بنية SQL.'],
        ],
    ],
];
