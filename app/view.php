<?php
$title = match ($page) {
    'lesson' => $course['title'],
    'missing' => 'الصفحة غير موجودة',
    'forbidden' => 'الوصول غير مسموح',
    'unavailable' => 'الخدمة غير متاحة حالياً',
    default => $pages[$page],
};
$active = match ($page) {
    'lesson' => 'lessons', 'quiz' => 'quizzes', default => $page,
};
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7fc">
    <title><?= e($title) ?> | Web 12</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Space+Mono:wght@400;700&display=swap">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header class="site-header">
    <div class="shell header-inner">
        <a class="brand" href="./"><span class="brand-mark" aria-hidden="true">&lt;/&gt;</span><b dir="ltr">Web <em>12</em></b></a>
        <nav aria-label="التنقل الرئيسي">
            <?php foreach (['home', 'lessons', 'quizzes', 'projects'] as $item): ?>
                <a href="<?= $item === 'home' ? './' : '?page=' . $item ?>" <?= $active === $item ? 'aria-current="page"' : '' ?>><?= e($pages[$item]) ?></a>
            <?php endforeach; ?>
        </nav>
        <a class="button outline" href="?page=<?= $viewer ? 'account' : 'login' ?>"><?= $viewer ? 'حسابي' : 'تسجيل الدخول' ?> <span aria-hidden="true">↗</span></a>
    </div>
</header>
<main class="shell">
<?php if ($page === 'home'): ?>
    <section class="hero">
        <div class="hero-copy">
            <p class="kicker"><span></span> منصة طلاب <bdi>Web 12</bdi></p>
            <h1>طوّر مهاراتك<br>في <em>برمجة الويب.</em></h1>
            <p class="intro">تعلّم <bdi>PHP</bdi> و<bdi>MySQL</bdi> بالتطبيق. اقرأ الدرس، جرّب الكود، واختبر فهمك قبل الانتقال إلى مشروعك الأول.</p>
            <div class="actions"><a class="button primary" href="?page=lessons">تصفّح الدروس <span aria-hidden="true">←</span></a><a class="button outline" href="?page=quizzes">الاختبارات التدريبية</a></div>
        </div>
        <div class="hero-art" aria-hidden="true">
            <div class="terminal" dir="ltr">
                <div class="terminal-bar"><i></i><i></i><i></i><span>index.php</span></div>
                <div class="terminal-code">
                    <div><small>01</small><span class="purple">&lt;?php</span></div>
                    <div><small>02</small><span class="sky">$course</span> = <span class="mint">"Web 12"</span>;</div>
                    <div><small>03</small><span class="sky">$skills</span> = [<span class="mint">"PHP"</span>, <span class="mint">"MySQL"</span>];</div>
                    <div><small>04</small><span class="purple">echo</span> <span class="mint">"Hello, $course!"</span>;</div>
                </div>
                <div class="terminal-output"><span>↳</span> Hello, Web 12!</div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if (in_array($page, ['home', 'lessons', 'quizzes'], true)): ?>
    <section class="<?= $page === 'home' ? 'library' : 'page-section' ?>">
        <div class="section-heading">
            <div><h2><?= $page === 'quizzes' ? 'الاختبارات التدريبية' : 'مكتبة الدروس' ?></h2>
                <p><?= $page === 'quizzes' ? 'اختر اختباراً وراجع الإجابات بعد التسليم. تُحفظ محاولاتك في حسابك.' : 'شروحات عملية وأمثلة برمجية قابلة للتنزيل.' ?></p></div>
            <?php if ($page === 'home'): ?><a class="text-link" href="?page=lessons">كل الدروس ←</a><?php endif; ?>
        </div>
        <div class="cards">
            <?php foreach ($courses as $key => $item): ?>
            <article class="card">
                <div class="card-top"><span class="topic-icon <?= e($key) ?>" dir="ltr" aria-hidden="true"><?= $item['icon'] ?></span><bdi class="tag"><?= e($item['technology']) ?></bdi></div>
                <h3><?= e($item['title']) ?></h3>
                <p><?= $page === 'quizzes' ? e(count($item['questions'])) . ' أسئلة مع تصحيح فوري.' : e($item['description']) ?></p>
                <a class="text-link" href="?page=<?= $page === 'quizzes' ? 'quiz' : 'lesson' ?>&amp;id=<?= e($key) ?>"><?= $page === 'quizzes' ? 'ابدأ الاختبار' : 'افتح الدرس' ?> ←</a>
            </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php if (in_array($page, ['home', 'projects'], true)): ?>
    <section class="project <?= $page === 'projects' ? 'project-page' : '' ?>">
        <div>
            <p class="kicker">مشروع تطبيقي</p>
            <h2>ابنِ مكتبة دروس صغيرة</h2>
            <p>أنشئ جدولاً للدروس في MySQL، ثم اعرض العناوين في صفحة PHP وأضف نموذج بحث.</p>
        </div>
        <?php if ($page === 'home'): ?><a class="button outline" href="?page=projects">عرض المشروع ←</a><?php endif; ?>
    </section>
    <?php if ($page === 'projects'): ?>
    <section class="panel project-steps">
        <h2>خطوات التنفيذ</h2>
        <ol>
            <li>أنشئ جدول الدروس باستخدام <a href="?page=lesson&amp;id=mysql">مثال MySQL</a> وأضف ثلاثة عناوين.</li>
            <li>اتصل بقاعدة البيانات عبر PDO واقرأ الدروس. اعرضها في قائمة مع ترميز النص بواسطة htmlspecialchars.</li>
            <li>أضف نموذج بحث يرسل كلمة البحث باستخدام GET. استخدم استعلاماً محضّراً للبحث في العناوين.</li>
            <li>اعرض رسالة عند غياب النتائج، وجرّب النموذج بقيمة فارغة وأخرى تحتوي نصاً عربياً.</li>
        </ol>
        <a class="button primary" href="?page=download&amp;id=mysql">تنزيل ملف SQL ↓</a>
    </section>
    <?php endif; ?>
<?php endif; ?>

<?php if ($page === 'lesson'): ?>
    <article class="page-section narrow">
        <a class="text-link" href="?page=lessons">→ مكتبة الدروس</a>
        <h1><?= e($course['title']) ?></h1>
        <p class="intro"><?= e($course['lesson']) ?></p>
        <figure class="code-example" dir="ltr"><figcaption><?= e($course['file']) ?></figcaption><pre><code><?= e($course['code']) ?></code></pre></figure>
        <div class="panel"><h2>جرّب بنفسك</h2><p><?= e($course['task']) ?></p>
            <div class="actions"><a class="button primary" href="?page=download&amp;id=<?= e($id) ?>">تنزيل المثال ↓</a><a class="button outline" href="?page=quiz&amp;id=<?= e($id) ?>">اختبر فهمك ←</a></div>
        </div>
    </article>
<?php endif; ?>

<?php if (in_array($page, ['login', 'admin', 'quiz'], true) && $error): ?>
    <p class="notice error" role="alert"><?= e($error) ?></p>
<?php endif; ?>

<?php if ($page === 'login'): ?>
    <section class="panel login">
        <h1>تسجيل الدخول</h1>
        <p>استخدم بيانات الحساب التي سلّمك إياها المشرف.</p>
        <form method="post">
            <?php csrfInput(); ?>
            <label>اسم المستخدم<input name="username" autocomplete="username" dir="ltr" maxlength="40" required value="<?= e(field('username')) ?>"></label>
            <label>كلمة المرور<input name="password" type="password" autocomplete="current-password" dir="ltr" required></label>
            <button class="button primary">دخول ←</button>
        </form>
    </section>
<?php endif; ?>

<?php if ($page === 'account'): ?>
    <section class="page-section">
        <div class="section-heading"><div><h1>أهلاً، <?= e($viewer['name']) ?></h1><p>راجع آخر محاولاتك ونتائجك.</p></div>
            <div class="actions">
                <?php if ($viewer['role'] === 'admin'): ?><a class="button primary" href="?page=admin">إدارة الطلاب</a><?php endif; ?>
                <form method="post"><?php csrfInput(); ?><button class="button outline" name="action" value="logout">تسجيل الخروج</button></form>
            </div>
        </div>
        <div class="panel">
            <h2>نتائج الاختبارات</h2>
            <?php if (!$attempts): ?><p>ابدأ اختباراً تدريبياً لتظهر نتيجتك هنا.</p><a class="text-link" href="?page=quizzes">الاختبارات التدريبية ←</a>
            <?php else: ?>
                <div class="table-wrap"><table><thead><tr><th scope="col">الاختبار</th><th scope="col">النتيجة</th><th scope="col">التاريخ</th></tr></thead><tbody>
                <?php foreach ($attempts as $attempt): ?><tr><td><?= e($courses[$attempt['quiz']]['title'] ?? $attempt['quiz']) ?></td><td><bdi><?= e($attempt['score']) ?>/<?= e($attempt['total']) ?></bdi></td><td><bdi><?= e($attempt['created_at']) ?></bdi></td></tr><?php endforeach; ?>
                </tbody></table></div>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php if ($page === 'admin'): ?>
    <section class="page-section">
        <a class="text-link" href="?page=account">→ حسابي</a>
        <h1>إدارة الطلاب</h1>
        <?php if ($flash): ?><p class="notice success" role="status"><?= e($flash) ?></p><?php endif; ?>
        <div class="admin-grid">
            <div class="panel">
                <h2>إضافة طالب</h2>
                <form method="post">
                    <?php csrfInput(); ?>
                    <label>اسم الطالب<input name="name" maxlength="100" minlength="2" required value="<?= e(field('name')) ?>"></label>
                    <label>اسم المستخدم<input name="username" dir="ltr" autocomplete="off" pattern="[A-Za-z0-9_.\-]{3,40}" required value="<?= e(field('username')) ?>"><small>حروف لاتينية أو أرقام أو الرموز . _ -</small></label>
                    <label>كلمة المرور<input name="password" type="password" dir="ltr" autocomplete="new-password" minlength="12" maxlength="72" required><small>12 بايت على الأقل. سلّمها للطالب مباشرة.</small></label>
                    <button class="button primary" name="action" value="add-student">إضافة الطالب</button>
                </form>
            </div>
            <div class="panel">
                <h2>الطلاب المسجّلون <bdi class="tag"><?= count($students) ?></bdi></h2>
                <?php if (!$students): ?><p>تظهر هنا حسابات الطلاب التي تضيفها.</p>
                <?php else: ?>
                <div class="table-wrap"><table><thead><tr><th scope="col">الاسم</th><th scope="col">اسم المستخدم</th></tr></thead><tbody>
                <?php foreach ($students as $student): ?><tr><td><?= e($student['name']) ?></td><td><bdi><?= e($student['username']) ?></bdi></td></tr><?php endforeach; ?>
                </tbody></table></div>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php if ($page === 'quiz'): ?>
    <section class="page-section narrow">
        <a class="text-link" href="?page=quizzes">→ الاختبارات التدريبية</a>
        <h1><?= e($course['title']) ?></h1>
        <?php if ($result): ?>
            <p class="notice success" role="status">نتيجتك <bdi><?= e($result['score']) ?>/<?= e($result['total']) ?></bdi>، وحُفظت في حسابك.</p>
            <?php foreach ($course['questions'] as $index => [$prompt, $options, $correct, $explanation]): ?>
                <article class="panel answer"><h2><?= e($prompt) ?></h2><p>إجابتك: <?= e($options[$result['answers'][$index]]) ?></p><p><strong>الإجابة الصحيحة: <?= e($options[$correct]) ?></strong></p><p><?= e($explanation) ?></p></article>
            <?php endforeach; ?>
            <div class="actions"><a class="button primary" href="?page=quiz&amp;id=<?= e($id) ?>">أعد الاختبار</a><a class="button outline" href="?page=account">نتائجي</a></div>
        <?php else: ?>
            <form method="post" class="quiz-form">
                <?php csrfInput(); ?>
                <?php foreach ($course['questions'] as $index => [$prompt, $options]): ?>
                    <fieldset class="panel">
                        <legend><?= e($index + 1) ?>. <?= e($prompt) ?></legend>
                        <?php foreach ($options as $option => $label): ?>
                            <label class="choice"><input type="radio" name="answer_<?= e($index) ?>" value="<?= e($option) ?>" <?= field('answer_' . $index) === (string) $option ? 'checked' : '' ?> required><bdi><?= e($label) ?></bdi></label>
                        <?php endforeach; ?>
                    </fieldset>
                <?php endforeach; ?>
                <button class="button primary" name="action" value="grade">سلّم الاختبار ←</button>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php if (in_array($page, ['missing', 'forbidden', 'unavailable'], true)): ?>
    <section class="page-section"><h1><?= e($title) ?></h1><a class="text-link" href="./">العودة للرئيسية ←</a></section>
<?php endif; ?>
</main>
<footer class="site-footer"><div class="shell footer-inner"><a class="brand" href="./"><span class="brand-mark" aria-hidden="true">&lt;/&gt;</span><b dir="ltr">Web <em>12</em></b></a><span>منصة طلاب تطوير الويب</span></div></footer>
</body>
</html>
