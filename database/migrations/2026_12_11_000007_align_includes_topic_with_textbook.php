<?php

use App\Models\LessonTopic;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $this->replaceDefaults($this->oldContent(), $this->textbookContent());
    }

    public function down(): void
    {
        $this->replaceDefaults($this->textbookContent(), $this->oldContent());
    }

    private function replaceDefaults(array $from, array $to): void
    {
        $topic = LessonTopic::query()->where('lesson_slug', 'php-first-page')->where('slug', 'includes')->first();

        if ($topic === null) {
            return;
        }

        foreach ($from as $field => $value) {
            if ($topic->{$field} == $value) {
                $topic->{$field} = $to[$field];
            }
        }

        $topic->save();
    }

    private function oldContent(): array
    {
        $topic = (require resource_path('learning/php-basics-topics.php'))['includes'];
        [, $walkthrough] = (require resource_path('learning/php-walkthroughs.php'))['includes'];
        [$takeaway, $prompt, $choices, $answer, $explanation] = (require resource_path('learning/php-study-aids.php'))['includes'];

        return [
            'paragraphs' => $topic['paragraphs'],
            'code' => $topic['code'],
            'result' => $topic['result'],
            'walkthrough' => $walkthrough,
            'takeaway' => $takeaway,
            'knowledge_check' => compact('prompt', 'choices', 'answer', 'explanation'),
        ];
    }

    private function textbookContent(): array
    {
        return [
            'paragraphs' => [
                'تستدعي include وrequire ملفًا عند الوصول إلى جملة التضمين. يعرض PHP النص وHTML وينفّذ كود PHP الموجود في الملف المستدعى. ويمكن استدعاء ملف القائمة نفسه في عدة صفحات لتعديلها من مكان واحد.',
                'إذا غاب الملف، تصدر include تحذيرًا (E_WARNING) ويستمر التنفيذ. في PHP 8، يؤدي فشل require إلى خطأ يوقف التنفيذ إذا لم يُعالج. يعتمد ظهور رسائل الخطأ في المتصفح على إعدادات الخادم.',
            ],
            'code' => null,
            'result' => null,
            'takeaway' => 'أنشئ قائمة التنقّل في menu.php، ثم استدعها في main.php وقارن نتيجة include وrequire عند وجود الملف وعند غيابه.',
            'walkthrough' => [
                [
                    'heading' => 'الصيغة العامة لاستدعاء ملف',
                    'explanation' => 'اكتب اسم الملف بين علامتي اقتباس. في هذا النشاط، احفظ ملفات PHP في مجلد واحد داخل خادمك المحلي.',
                    'code' => <<<'PHP'
                    include 'filename';
                    require 'filename';
                    PHP,
                ],
                [
                    'heading' => 'النشاط 5 • إنشاء قائمة التنقّل في menu.php',
                    'explanation' => 'أضف روابط الرئيسية وHTML وCSS وJavaScript وPHP كما في الصفحة 16 من الكتاب. انسخ هذا الكود في ملف menu.php.',
                    'code' => <<<'PHP'
                    <?php
                    echo '<a href="/main.php">الرئيسية</a> -
                    <a href="/html.php">HTML</a> -
                    <a href="/css.php">CSS</a> -
                    <a href="/js.php">JavaScript</a> -
                    <a href="/php.php">PHP</a>';
                    PHP,
                ],
                [
                    'heading' => 'استدعاء القائمة في main.php',
                    'explanation' => 'افتح main.php عبر الخادم المحلي. تظهر روابط القائمة قبل عنوان «الصفحة الرئيسية». بدّل include بـ require وأعد التحميل. ما دام menu.php موجودًا، تظهر القائمة في الحالتين.',
                    'code' => <<<'PHP'
                    <!DOCTYPE html>
                    <html lang="ar" dir="rtl">
                    <head>
                        <meta charset="utf-8">
                        <title>الصفحة الرئيسية</title>
                    </head>
                    <body>
                        <div class="main">
                            <?php include 'menu.php'; ?>
                            <h1>الصفحة الرئيسية</h1>
                        </div>
                    </body>
                    </html>
                    PHP,
                ],
                [
                    'heading' => 'تجربة ملف غير موجود',
                    'explanation' => 'جرّب المقطع الآتي في ملف مستقل مع التأكد من عدم وجود noFileExists.php. تستمر include بعد التحذير، لكن المتغيرين color وcar يبقيان غير معرّفين. عند تبديل include بـ require، يظهر ما طُبع قبل الاستدعاء ويتوقّف التنفيذ عنده قبل تنفيذ echo.',
                    'code' => <<<'PHP'
                    <h1>Welcome to my home page!</h1>
                    <?php
                    include 'noFileExists.php';
                    echo "I have a $color $car.";
                    PHP,
                ],
                [
                    'heading' => 'النشاط 6 • تضمين صفحة تحتوي على بيت شعر',
                    'explanation' => 'أنشئ ملف PHP يعرض البيت «وما نيل المطالب بالتمنّي، ولكن تؤخذ الدنيا غلابًا»، ثم استدعِ الملف بجملة تضمين من صفحات أخرى كما في الصفحة 18.',
                ],
            ],
            'knowledge_check' => [
                'prompt' => 'ما الذي يحدث لجملة echo التالية لـ require إذا كان الملف المطلوب غائبًا؟',
                'choices' => ['تُنفَّذ كالمعتاد', 'تُنفَّذ بعد تحذير فقط', 'يتوقف التنفيذ قبل بلوغها'],
                'answer' => 2,
                'explanation' => 'تؤدي require إلى خطأ عند غياب الملف، أما include فتصدر تحذيرًا وتتيح متابعة التنفيذ.',
            ],
        ];
    }
};
