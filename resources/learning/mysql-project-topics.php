<?php

$post = "<?php\nrequire 'admin-post.php';\nrequire_once 'config.php';\n";

$topics = [
    'site-project-stages' => $defineTopic('مراحل بناء مشروع موقع تفاعلي', 122, [
        'تتدرّج مراحل المشروع من تهيئة البيئة، إلى تصميم الصفحات ولوحة التحكّم، ثم تصميم قاعدة البيانات، ثم برمجة لوحة التحكّم والموقع العام.',
        'ينظم المثال موقعًا تدريبيًا يعرض أقسام المركز وأخباره ويتيح إدارة السجلات من صفحات مدير محمية.',
    ]),
    'site-environment' => $defineTopic('تهيئة البيئة المناسبة لإنشاء الموقع', 123, [
        'جهّز محرر الكود وخادم PHP وMySQL وphpMyAdmin. شغّل Apache وMySQL محليًا. أنشئ مجلدًا للمشروع ومجلدات للأنماط والصور والقوالب.',
        'تستعمل أمثلة المشروع قاعدة school_site مستقلّة عن قاعدة school في الدرس الثاني. اضبط SCHOOL_DB_NAME على school_site وأعد استعمال ملف config.php. احفظه مع admin-guard.php وadmin-post.php بجانب الصفحات التي تستدعيها.',
    ], "school-site/\n  index.php\n  config.php\n  admin-guard.php\n  admin-post.php\n  include/\n  css/\n  images/", 'تتضح وظيفة كل جزء قبل برمجة الصفحات.'),
    'site-page-design' => $defineTopic('تصميم صفحات الموقع ولوحة التحكّم', 124, [
        'ارسم خريطة للصفحة الرئيسية والصفحات الفرعية. صمّم الترويسة والتنقل والعرض والأقسام والتذييل، ثم افصل الأجزاء المشتركة لتستخدمها الصفحات الأخرى.',
        'تخطيط الموقع العام يختلف بحسب ما يحتاجه الزائر. تتضمن لوحة التحكّم روابط إدارة السجلات وإجراءاتها للمدير.',
    ], <<<'HTML'
    <header>
        <a href="index.php">المركز التعليمي</a>
        <nav aria-label="التنقل الرئيسي"><a href="#departments">الأقسام</a></nav>
    </header>
    <main id="departments">
        <h1>أقسام المركز</h1>
    </main>
    <footer>المركز التعليمي</footer>
    HTML, 'هيكل صفحة يميّز التنقل والمحتوى العام والتذييل.', syntax: [
        'header وnav وmain وfooter' => ['<header><nav>...</nav></header><main>...</main><footer>...</footer>', ['header وnav' => 'ترويسة الصفحة وروابط التنقل.', 'main' => 'المحتوى الرئيسي للصفحة.', 'footer' => 'الجزء الختامي المشترك.'], 'تقسيم أجزاء الصفحة يسهل التنقل وإعادة استخدامها.', '<nav aria-label="التنقل الرئيسي"><a href="index.php">الرئيسية</a></nav>'],
    ]),
    'site-database-design' => $defineTopic('تصميم قواعد البيانات', 137, [
        'في صفحات الكتاب تظهر جداول الأقسام والطلاب والمستخدمين والقائمة والأخبار. يوحّد المخطط التدريبي أدناه أسماء الجداول مع مقاطع الدرس.',
        'تربط الأقسام والطلاب بمفتاح أجنبي. رتّب إنشاء الجداول بحيث يسبق جدول الأقسام جدول الطلاب. نفّذ المخطط على قاعدة school_site التدريبية.',
    ], <<<'SQL'
    CREATE DATABASE IF NOT EXISTS school_site CHARACTER SET utf8mb4;
    USE school_site;

    CREATE TABLE departments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        detail TEXT,
        image VARCHAR(255)
    );
    CREATE TABLE students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(150) NOT NULL UNIQUE,
        age SMALLINT,
        address VARCHAR(150),
        phone VARCHAR(20),
        department_id INT,
        FOREIGN KEY (department_id) REFERENCES departments(id)
    );
    CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(60) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        role VARCHAR(20) NOT NULL DEFAULT 'editor'
    );
    CREATE TABLE menu (
        id INT AUTO_INCREMENT PRIMARY KEY,
        head VARCHAR(100) NOT NULL,
        detail TEXT
    );
    CREATE TABLE news (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(150) NOT NULL,
        detail TEXT,
        image VARCHAR(255),
        published_at DATE NOT NULL
    );
    SQL, 'يتوفّر مخطط للمحتوى العام ولوحة التحكّم في القاعدة التدريبية.', syntax: [
        'المفتاح الأجنبي في المشروع' => ['FOREIGN KEY (department_id) REFERENCES departments(id)', ['department_id' => 'القسم المختار للطالب.', 'departments(id)' => 'السجل المرجعي في جدول الأقسام.'], 'تظل بيانات القسم في سجل واحد ويمكن عرضها لكل الطلاب المرتبطين به.', 'SELECT s.name, d.name FROM students s LEFT JOIN departments d ON s.department_id = d.id;'],
    ]),
    'site-programming' => $defineTopic('برمجة لوحة التحكّم ثم الموقع العام', 140, [
        'ابدأ بملف الاتصال وصفحات الإدارة. أضف بيانات تدريبية من لوحة التحكّم، ثم اعرضها في الموقع العام بالقراءة فقط.',
        'أعد استخدام الترويسة والتذييل. يفحص admin-guard.php صلاحية عرض صفحات الإدارة، ويتحقق admin-post.php أيضًا من طريقة الطلب ورمز النموذج.',
    ], "<?php\nrequire 'admin-guard.php';\nrequire_once 'config.php';\n\$rows = \$db->query('SELECT id, name FROM departments ORDER BY name');", syntax: [
        'استدعاء ملفات الإعداد المشتركة' => ["require 'file.php';", ['require' => 'يحمّل ملفًا تعتمد عليه الصفحة.', "'config.php'" => 'ينشئ اتصال قاعدة البيانات.'], 'يُعرّف الاتصال والتحقق في مكان مشترك تستدعيه الصفحات.', "require 'admin-guard.php';\nrequire_once 'config.php';"],
    ]),
    'site-admin-design' => $defineTopic('تصميم لوحة تحكّم', 135, [
        'خصّص ترويسة وشريطًا جانبيًا ومحتوى رئيسيًا وتذييلًا. ضَع روابط الأقسام والأخبار والطلاب والمستخدمين في مكان يسهل العثور عليه.',
    ], <<<'HTML'
    <nav aria-label="إدارة الموقع">
        <a href="departments.php">الأقسام</a>
        <a href="news.php">الأخبار</a>
        <a href="students.php">الطلاب</a>
        <a href="users.php">المستخدمون</a>
    </nav>
    <main><h1>لوحة التحكّم</h1></main>
    HTML),
    'site-admin-subpages' => $defineTopic('تصميم الصفحات الفرعية للوحة التحكّم', 137, [
        'لكل قسم إداري صفحة عرض وجدول، ثم نموذج إضافة ونموذج تعديل وإجراء حذف. اربط الأزرار بالمعرّف الذي قرأته من القاعدة.',
        'تعالج صفحات العرض طلبات GET. وأرسل التغييرات في نماذج POST بعد التحقق من الصلاحية ورمز الطلب.',
    ]),
    'site-admin-login' => $defineTopic('برمجة صفحة تسجيل دخول مدير الموقع', 140, [
        'يستقبل معالج الدخول اسم المستخدم وكلمة المرور من نموذج POST. يبحث بالاسم في جدول users ويقارن كلمة المرور بالتجزئة المخزّنة، ثم يجدّد معرّف الجلسة عند النجاح.',
        'يعرض الملف النموذج عند طلب GET. يمرّر النموذج رمزًا من الجلسة، ويخزّن المثال هوية المدير عند نجاح التحقّق. تشرح بطاقة تهيئة المدير كيفية إنشاء سجل التدريب الأول.',
    ], <<<'PHP'
    <?php
    session_start();
    require_once 'config.php';
    $_SESSION['login_csrf'] ??= bin2hex(random_bytes(32));

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['login_csrf'], $token)) {
            http_response_code(403);
            exit;
        }
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        if (!is_string($username) || !is_string($password)) {
            http_response_code(400);
            exit;
        }
        $stmt = $db->prepare('SELECT id, password_hash, role FROM users WHERE username = ?');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if (!$user || $user['role'] !== 'admin' || !password_verify($password, $user['password_hash'])) {
            http_response_code(401);
            exit('تعذّر تسجيل الدخول.');
        }
        session_regenerate_id(true);
        $_SESSION = ['admin_id' => $user['id'], 'role' => $user['role'], 'csrf' => bin2hex(random_bytes(32))];
        header('Location: departments.php');
        exit;
    }
    ?>
    <form method="post">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['login_csrf'], ENT_QUOTES, 'UTF-8') ?>">
        <label>اسم المستخدم <input name="username" autocomplete="username" required></label>
        <label>كلمة المرور <input type="password" name="password" autocomplete="current-password" required></label>
        <button type="submit">دخول</button>
    </form>
    PHP, 'تبدأ جلسة المدير بعد التحقق من الحساب.', syntax: [
        'password_verify والجلسة' => ['password_verify($password, $hash)', ['$password' => 'ما كتبه المستخدم.', '$hash' => 'تجزئة كلمة المرور المحفوظة.', 'session_regenerate_id(true)' => 'يجدّد معرّف الجلسة بعد النجاح.'], 'نثبت هوية المدير ثم نحفظ أقل قدر من البيانات في الجلسة.', 'if (password_verify($password, $user["password_hash"])) { /* إكمال التحقق */ }'],
        'تهيئة حساب المدير الأول من الطرفية' => [
            'php create-training-admin.php',
            ['PHP_SAPI' => 'يتحقق أن التنفيذ من الطرفية.', 'SCHOOL_ADMIN_PASSWORD' => 'كلمة مرور تدريبية من البيئة.', 'role' => 'دور مدير يسمح بدخول لوحة التدريب.'],
            'يُنشأ الحساب الأول من الطرفية بعد بناء المخطط، ثم تتولى صفحة الدخول التحقق من بياناته.',
            <<<'PHP'
            <?php
            if (PHP_SAPI !== 'cli') {
                http_response_code(404);
                exit;
            }
            require_once 'config.php';
            $password = getenv('SCHOOL_ADMIN_PASSWORD');
            if ($password === false || strlen($password) < 12) {
                exit("اضبط كلمة مرور تدريبية من 12 حرفًا على الأقل.\n");
            }
            $username = 'training-admin';
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, 'admin')");
            $stmt->bind_param('ss', $username, $hash);
            $stmt->execute();
            PHP,
        ],
    ]),
    'site-admin-logout' => $defineTopic('برمجة صفحة تسجيل الخروج', 142, [
        'أرسل نموذج تسجيل الخروج بطلب POST محمي. امسح بيانات الجلسة الخاصة بالمستخدم ثم أعد التوجيه إلى صفحة الدخول.',
    ], <<<'PHP'
    <?php
    require 'admin-post.php';
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $cookie = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
    }
    session_destroy();
    header('Location: login.php');
    exit;
    PHP, 'تعيد الصفحات المحمية الزائر إلى الدخول بعد إنهاء الجلسة.', syntax: [
        'session_destroy وheader' => ['session_destroy(); header("Location: login.php"); exit;', ['session_destroy()' => 'ينهي الجلسة على الخادم.', 'Location' => 'عنوان صفحة الانتقال.', 'exit' => 'يوقف التنفيذ بعد إرسال التوجيه.'], 'ننهي صلاحية الجلسة قبل إعادة الطالب أو المدير إلى صفحة الدخول.', 'header("Location: login.php"); exit;'],
    ]),
    'site-departments' => $defineTopic('برمجة صفحة إدارة الأقسام', 143, [
        'اقرأ الأقسام من القاعدة واعرض المعرّف والاسم والتفاصيل في جدول. يمرّر رابط التعديل معرّف القسم. زر الحذف يرسل نموذج POST إلى معالج مستقل.',
    ], "<?php\nrequire 'admin-guard.php';\nrequire_once 'config.php';\n\$rows = \$db->query('SELECT id, name, detail FROM departments ORDER BY name');\nwhile (\$row = \$rows->fetch_assoc()) {\n    echo htmlspecialchars(\$row['name'], ENT_QUOTES, 'UTF-8') . '<br>';\n}"),
    'site-department-add' => $defineTopic('برمجة صفحات إضافة قسم', 144, [
        'اعرض نموذجًا لاسم القسم وتفاصيله. أرسل رمز csrf ضمن النموذج، ثم راجع الحقول على الخادم قبل إدخال القسم. يبيّن المقطع المعالج بعد وصول الطلب.',
    ], $post.<<<'PHP'
    $name = $_POST['name'] ?? null;
    $detail = $_POST['detail'] ?? '';
    if (!is_string($name) || trim($name) === '' || !is_string($detail)) {
        http_response_code(422);
        exit('تحقّق من اسم القسم وتفاصيله.');
    }
    $name = trim($name);
    $stmt = $db->prepare('INSERT INTO departments (name, detail) VALUES (?, ?)');
    $stmt->bind_param('ss', $name, $detail);
    $stmt->execute();
    header('Location: departments.php');
    exit;
    PHP),
    'site-department-delete' => $defineTopic('عملية حذف قسم', 147, [
        'اقرأ معرّف القسم من نموذج POST. إذا ارتبط به طلاب، انقلهم إلى القسم الصحيح أو أزل ارتباطهم وفق قواعد المدرسة قبل حذف القسم.',
    ], $post.<<<'PHP'
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) {
        http_response_code(422);
        exit;
    }
    $stmt = $db->prepare('DELETE FROM departments WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    PHP),
    'site-department-edit' => $defineTopic('التعديل على بيانات الأقسام', 147, [
        'اقرأ السجل الحالي بطلب GET يعرض النموذج. في معالج POST تحقّق من معرّف القسم والاسم ثم حدّث السجل نفسه.',
    ], $post.<<<'PHP'
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $name = $_POST['name'] ?? null;
    if (!$id || !is_string($name) || trim($name) === '') {
        http_response_code(422);
        exit;
    }
    $name = trim($name);
    $stmt = $db->prepare('UPDATE departments SET name = ? WHERE id = ?');
    $stmt->bind_param('si', $name, $id);
    $stmt->execute();
    PHP),
    'site-news' => $defineTopic('برمجة صفحة إدارة الأخبار', 148, [
        'اعرض عنوان الخبر وتاريخ نشره. استعمل نماذج منفصلة لإضافة الخبر وتعديله وحذفه، واتبع نفس نمط الأقسام مع حقول جدول news.',
        'تُعرض الأخبار للزائر من الصفحة العامة باستعلام قراءة وترتيب حسب تاريخ النشر.',
    ], 'SELECT id, title, published_at FROM news ORDER BY published_at DESC, id DESC;'),
    'site-students' => $defineTopic('برمجة صفحة إدارة الطلاب', 148, [
        'اعرض رقم الطالب واسمه وبريده والقسم. تسترجع LEFT JOIN اسم القسم مع إبقاء الطالب الذي لم يُحدّد له قسم.',
    ], 'SELECT s.id, s.name, s.email, d.name AS department FROM students s LEFT JOIN departments d ON d.id = s.department_id ORDER BY s.name;'),
    'site-student-form' => $defineTopic('إضافة بيانات طالب جديد', 150, [
        'يتضمّن النموذج الاسم والبريد والعمر والعنوان والهاتف والقسم. اعرض أسماء الأقسام في قائمة، واستعمل قيمة المعرّف في قيمة كل خيار.',
        'هذا مقطع من النموذج بعد تحميل admin-guard.php. أضف بقية الحقول المطلوبة وفق تصميمك.',
    ], <<<'HTML'
    <form method="post" action="student-add.php">
        <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
        <label>الاسم <input name="name" required></label>
        <label>البريد <input type="email" name="email" required></label>
        <button type="submit">إضافة الطالب</button>
    </form>
    HTML),
    'site-student-create' => $defineTopic('برمجة عملية إضافة طالب', 151, [
        'تحقّق من الاسم والبريد بعد وصول نموذج الإضافة. يُنشئ المقطع سجلًا بأقل الحقول المطلوبة، ويمكن توسيعه لبقية حقول التصميم.',
    ], $post.<<<'PHP'
    $name = $_POST['name'] ?? null;
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    if (!is_string($name) || trim($name) === '' || !$email) {
        http_response_code(422);
        exit('تحقّق من الاسم والبريد.');
    }
    $name = trim($name);
    $stmt = $db->prepare('INSERT INTO students (name, email) VALUES (?, ?)');
    $stmt->bind_param('ss', $name, $email);
    $stmt->execute();
    header('Location: students.php');
    exit;
    PHP),
    'site-student-delete' => $defineTopic('حذف طالب من جدول الطلاب', 152, [
        'أظهر اسم الطالب للمراجعة قبل إرسال النموذج. يعالج معالج الحذف المعرّف فقط بعد التحقق من الرمز والصلاحية.',
    ], $post.<<<'PHP'
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    if (!$id) {
        http_response_code(422);
        exit;
    }
    $stmt = $db->prepare('DELETE FROM students WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    PHP),
    'site-student-edit' => $defineTopic('تعديل بيانات طالب', 152, [
        'املأ نموذج التعديل من السجل الحالي، ثم تحقّق من الحقول الجديدة واربط معرف الطالب باستعلام UPDATE. المقطع يوضّح تعديل الاسم والبريد.',
    ], $post.<<<'PHP'
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    $name = $_POST['name'] ?? null;
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    if (!$id || !is_string($name) || trim($name) === '' || !$email) {
        http_response_code(422);
        exit;
    }
    $name = trim($name);
    $stmt = $db->prepare('UPDATE students SET name = ?, email = ? WHERE id = ?');
    $stmt->bind_param('ssi', $name, $email, $id);
    $stmt->execute();
    PHP),
    'site-menu-management' => $defineTopic('إدارة القائمة الرئيسية بطريقة مماثلة لإدارة الطلاب', 153, [
        'أعد استخدام خطوات عرض الطلاب لإدارة القائمة الرئيسية. بدّل أسماء الأعمدة والجدول إلى menu وحقول id وhead وdetail، ثم اربط إجراءات الإضافة والتعديل والحذف بالمعرّف.',
    ], 'SELECT id, head, detail FROM menu ORDER BY id;'),
    'site-users-management' => $defineTopic('برمجة صفحة إدارة المستخدمين', 153, [
        'اعرض المعرّف واسم المستخدم والدور للمدير بعد فحص الصلاحية. التجزئة جزء من التحقق من الهوية، وتبقى خارج جدول العرض.',
    ], 'SELECT id, username, role FROM users ORDER BY username;'),
    'site-user-create' => $defineTopic('إضافة مستخدم جديد للموقع', 154, [
        'يتحقق المدير من اسم المستخدم وكلمة المرور. خزّن التجزئة التي تنتجها password_hash. يسند هذا المثال دور المحرّر لحساب التدريب الجديد.',
    ], $post.<<<'PHP'
    $username = $_POST['username'] ?? null;
    $password = $_POST['password'] ?? null;
    if (!is_string($username) || trim($username) === '' || !is_string($password) || strlen($password) < 12) {
        http_response_code(422);
        exit;
    }
    $username = trim($username);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $role = 'editor';
    $stmt = $db->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $username, $hash, $role);
    $stmt->execute();
    PHP, syntax: [
        'password_hash وPASSWORD_DEFAULT' => ['password_hash($password, PASSWORD_DEFAULT)', ['$password' => 'كلمة المرور المدخلة.', 'PASSWORD_DEFAULT' => 'خيار الخوارزمية الافتراضية في PHP.'], 'نحفظ التجزئة للتحقق لاحقًا عبر password_verify.', '$hash = password_hash($password, PASSWORD_DEFAULT);'],
    ]),
    'site-user-edit-delete' => $defineTopic('إنشاء صفحات حذف المستخدم وتعديله', 155, [
        'أنشئ معالج تعديل ومعالج حذف مستقلين، واعرض المعرّف في نموذج الإجراء. افحص على الخادم منع المدير من حذف حسابه الحالي أو إزالة آخر مدير.',
        'يوضّح الأمران أدناه الصيغة داخل معالجين مستقلّين بعد التحقق. عند تغيير كلمة المرور خزّن تجزئة جديدة وأبطل جلسات الحساب وفق سياسة التطبيق.',
    ], "UPDATE users SET username = ? WHERE id = ?;\nDELETE FROM users WHERE id = ?;"),
    'site-search' => $defineTopic('برمجة صفحة البحث', 155, [
        'استقبل نص البحث من GET لأن رابط البحث يمكن مشاركته، ثم اربط النمط باستعلام مجهّز. اعرض النتائج باستخدام الترميز المناسب لـHTML.',
    ], <<<'PHP'
    <?php
    require 'admin-guard.php';
    require_once 'config.php';
    $query = $_GET['q'] ?? '';
    $query = is_string($query) ? trim($query) : '';
    $pattern = '%' . $query . '%';
    $stmt = $db->prepare('SELECT id, name FROM students WHERE name LIKE ? ORDER BY name LIMIT 30');
    $stmt->bind_param('s', $pattern);
    $stmt->execute();
    foreach ($stmt->get_result() as $row) {
        echo htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8') . '<br>';
    }
    PHP, syntax: [
        'LIKE وLIMIT' => ['WHERE name LIKE ? ORDER BY name LIMIT 30', ['LIKE' => 'يطابق نمطًا نصيًا.', '%' => 'يمثّل صفرًا أو أكثر من المحارف في النمط.', 'LIMIT' => 'يحدد أقصى عدد للصفوف.'], 'نستعمل نمطًا للبحث في جزء من الاسم، ونحدّ عرض النتائج في كل طلب.', '$pattern = "%" . $query . "%";'],
    ]),
    'site-admin-security' => $defineTopic('تأمين صفحة لوحة التحكّم', 157, [
        'يبدأ التحقق قبل إخراج HTML. يراجع admin-guard.php هوية المستخدم المسجلة وصلاحيته الحالية، ويعيد الزائر إلى الدخول عند غيابها. ويضيف admin-post.php التحقق من طريقة الطلب ورمز csrf.',
        'استعمل في كل نموذج تعديل حقل csrf يحمل قيمة $_SESSION[\'csrf\'] بعد ترميزها. يبيّن قسم الصيغة ملف admin-post.php كاملًا.',
    ], <<<'PHP'
    <?php
    // admin-guard.php
    session_start();
    $id = $_SESSION['admin_id'] ?? null;
    if ($id === null) {
        header('Location: login.php');
        exit;
    }
    require_once 'config.php';
    $stmt = $db->prepare('SELECT role FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $account = $stmt->get_result()->fetch_assoc();
    if (($account['role'] ?? null) !== 'admin') {
        http_response_code(403);
        exit;
    }
    PHP, 'تفشل مطالبة بصلاحية قديمة إذا تغيّر دور الحساب في القاعدة.', syntax: [
        'فحص طريقة الطلب ورمز CSRF' => [
            'hash_equals($known, $sent)',
            ['$known' => 'الرمز الذي أنشأه الخادم وحفظه في الجلسة.', '$sent' => 'القيمة المرسلة من نموذج POST.', '403' => 'استجابة رفض عندما يغيب الرمز أو يفشل التطابق.'],
            'نربط نموذج التعديل بالجلسة التي صدر فيها ونرفض طلبات التعديل التي تفتقد الرمز.',
            <<<'PHP'
            <?php
            // admin-post.php
            require 'admin-guard.php';
            $known = $_SESSION['csrf'] ?? null;
            $sent = $_POST['csrf'] ?? null;
            if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !is_string($known) || !is_string($sent) || !hash_equals($known, $sent)) {
                http_response_code(403);
                exit;
            }
            PHP,
        ],
    ]),
    'site-public-index' => $defineTopic('برمجة الصفحة الرئيسية', 158, [
        'تقرأ index.php عناصر القائمة والأقسام والأخبار، وتعرضها في أقسام الواجهة. اعرض تفاصيل القسم عبر معرّفه، ورتّب الأخبار حسب تاريخها.',
        'يفصل المثال عرض البيانات عن صلاحيات الإدارة. عند العرض في HTML، رمّز النصوص القادمة من القاعدة.',
    ], <<<'PHP'
    <?php
    require_once 'config.php';
    $escape = fn (string $value): string => htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    $menu = $db->query('SELECT id, head, detail FROM menu ORDER BY id')->fetch_all(MYSQLI_ASSOC);
    $departments = $db->query('SELECT name, detail FROM departments ORDER BY name');
    $news = $db->query('SELECT title, detail, published_at FROM news ORDER BY published_at DESC, id DESC LIMIT 5');
    ?>
    <header>
        <h1>المركز التعليمي</h1>
        <nav aria-label="التنقل الرئيسي">
            <?php foreach ($menu as $item): ?>
                <a href="#menu-<?= (int) $item['id'] ?>"><?= $escape($item['head']) ?></a>
            <?php endforeach; ?>
        </nav>
    </header>
    <main>
        <?php foreach ($menu as $item): ?>
            <section id="menu-<?= (int) $item['id'] ?>">
                <h2><?= $escape($item['head']) ?></h2>
                <p><?= $escape($item['detail'] ?? '') ?></p>
            </section>
        <?php endforeach; ?>
        <section>
            <h2>الأقسام</h2>
            <?php foreach ($departments as $department): ?>
                <article>
                    <h3><?= $escape($department['name']) ?></h3>
                    <p><?= $escape($department['detail'] ?? '') ?></p>
                </article>
            <?php endforeach; ?>
        </section>
        <section>
            <h2>الأخبار</h2>
            <?php foreach ($news as $item): ?>
                <article>
                    <h3><?= $escape($item['title']) ?></h3>
                    <time><?= $escape($item['published_at']) ?></time>
                    <p><?= $escape($item['detail'] ?? '') ?></p>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
    PHP),
    'site-project-questions' => $defineTopic('أسئلة الدرس الثالث', 162, [
        'أجب عن أسئلة الدرس ثم قارن إجاباتك بالنماذج.',
    ], review: [
        '1. ما مراحل بناء مشروع موقع تفاعلي؟' => 'تهيئة البيئة، وتصميم الصفحات ولوحة التحكّم، وتصميم قاعدة البيانات، وبرمجة اللوحة والموقع.',
        '2. أذكر خطوات تصميم صفحة index.php.' => 'تصميم الترويسة والشعار والتنقل، ثم تصميم المحتوى مثل عرض الصور والأقسام، وتصميم التذييل، وتقسيم الأجزاء المشتركة.',
        '3. أذكر بعض الدوال المستخدمة لحماية البيانات.' => 'من أدوات PHP الاستعلام المجهّز لربط القيم، وhtmlspecialchars عند عرض النص في HTML، وpassword_hash وpassword_verify للتحقق من كلمات المرور.',
    ]),
    'site-unit-questions' => $defineTopic('أسئلة الوحدة الثانية', 163, [
        'تجمع أسئلة الوحدة مفاهيم القواعد وSQL ومراحل المشروع. أجب أولًا ثم راجع النموذج.',
    ], review: [
        'السؤال الثاني: أعرّف المصطلحات الآتية: قواعد البيانات، لغة الاستعلام البنيوية SQL، cPanel، القيود CONSTRAINS.' => 'قاعدة البيانات مجموعة مترابطة من البيانات. SQL لغة للتعامل معها. cPanel واجهة لإدارة الاستضافة. القيود قواعد تفرضها القاعدة على البيانات.',
        'السؤال الثالث: على ماذا تدل المصطلحات الآتية؟ UPDATE، SET، Value، Where، Condition، JOIN.' => 'UPDATE للتعديل، SET لإسناد القيم، Value القيمة، Where يحدد الصفوف، Condition شرط التحديد، JOIN يربط صفوف الجداول.',
        'السؤال الرابع: ما متطلبات الاتصال بقواعد البيانات؟' => 'عنوان الخادم، واسم حساب القاعدة، وكلمة المرور، واسم القاعدة.',
        'السؤال الخامس: ما أقسام الملفّ الرئيسيّ في لوحة التحكّم cPanel؟' => 'تشمل اللوحة عادة أدوات الملفات وقواعد البيانات والنطاقات والبريد، بحسب مزوّد الاستضافة.',
        'السؤال السادس: أذكر بعض الدوال المستخدمة لحماية البيانات؟' => 'يُستخدم htmlspecialchars عند إخراج نص إلى HTML، وpassword_hash لتجزئة كلمة المرور، والاستعلام المجهّز لإسناد قيم المدخلات دون دمجها بنص أمر SQL.',
    ]),
];

$guides = [
    'site-admin-design' => ['وسم nav', '<nav aria-label="إدارة الموقع">...</nav>', ['nav' => 'يضم روابط التنقّل.', 'aria-label' => 'اسم يوضّح وظيفة مجموعة الروابط.'], 'يصل المدير إلى أدوات السجلات من موضع واحد.'],
    'site-admin-subpages' => ['معرّف السجل في رابط التعديل', 'department-edit.php?id=3', ['department-edit.php' => 'تعرض نموذج تعديل قسم واحد.', 'id=3' => 'معرّف السجل الذي يقرأه الخادم.'], 'نمرّر المعرّف لعرض السجل، ثم نتحقق منه مجددًا عند الحفظ.'],
    'site-departments' => ['عرض الأقسام بترتيب الاسم', 'SELECT id, name, detail FROM departments ORDER BY name;', ['id' => 'يُستخدم في رابط أو إجراء السجل.', 'name, detail' => 'حقول العرض.', 'ORDER BY' => 'يرتّب القائمة للمدير.'], 'نقرأ الحقول المعروضة بدل سحب جميع أعمدة الجدول.'],
    'site-department-add' => ['قراءة الاسم من نموذج POST', '$name = $_POST["name"] ?? null;', ['$_POST' => 'حقول نموذج الإضافة.', '?? null' => 'قيمة احتياطية عندما يغيب الحقل.', 'trim()' => 'يزيل الفراغات المعتادة من طرفَي الاسم.'], 'نتحقق من اسم القسم قبل إدخاله حتى لا يُحفظ اسم فارغ.'],
    'site-department-delete' => ['حذف القسم بعد التحقق من المعرّف', 'DELETE FROM departments WHERE id = ?', ['id' => 'معرّف قسم واحد.', '?' => 'تُربط به القيمة الصحيحة المرسلة في POST.'], 'يحصر شرط WHERE الحذف في القسم المختار.'],
    'site-department-edit' => ['تحديث اسم القسم', 'UPDATE departments SET name = ? WHERE id = ?', ['SET' => 'العمود المطلوب تغييره.', 'WHERE id' => 'يختار القسم المراد تحديثه.'], 'نحافظ على السجل نفسه وتبقى علاقة الطلاب بمعرّف القسم قائمة.'],
    'site-news' => ['ترتيب الأخبار حسب تاريخ النشر', 'ORDER BY published_at DESC, id DESC', ['published_at DESC' => 'الأحدث تاريخًا أولًا.', 'id DESC' => 'يحسم ترتيب أخبار اليوم نفسه.'], 'يبقى ترتيب الأخبار متسقًا عند تساوي تاريخ النشر.'],
    'site-students' => ['عرض الطالب مع اسم القسم', 'LEFT JOIN departments d ON d.id = s.department_id', ['LEFT JOIN' => 'يبقي صف الطالب حتى عندما لا يطابق قسمًا.', 'ON' => 'يربط المفتاح الأجنبي بمعرّف القسم.'], 'نستطيع عرض الطالب الذي لم يُسند إلى قسم بعد.'],
    'site-student-form' => ['نموذج إضافة طالب', '<form method="post" action="student-add.php">...</form>', ['method="post"' => 'يرسل نموذجًا يغيّر البيانات.', 'action' => 'عنوان معالج الإضافة.', 'name' => 'اسم الحقل في الطلب.'], 'يفصل النموذج طريقة جمع البيانات عن معالجتها على الخادم.'],
    'site-student-create' => ['التحقق من البريد قبل الإدخال', 'filter_input(INPUT_POST, "email", FILTER_VALIDATE_EMAIL)', ['INPUT_POST' => 'مصدر القيمة.', '"email"' => 'اسم الحقل.', 'FILTER_VALIDATE_EMAIL' => 'يفحص صيغة البريد.'], 'نجمع في جدول الطلاب بيانات يقبلها المعالج حتى إذا لم يجر المتصفح التحقق.'],
    'site-student-delete' => ['الحذف باستخدام المفتاح الأساسي', 'DELETE FROM students WHERE id = ?', ['DELETE FROM' => 'يختار جدول الطلاب.', 'id = ?' => 'يحدّد المعرف الذي تم التحقق منه على الخادم.'], 'يختار الطلب طالبًا واحدًا ويمكن للمدير تأكيد الاسم قبل إرساله.'],
    'site-student-edit' => ['ترتيب معاملات التعديل', '$stmt->bind_param("ssi", $name, $email, $id);', ['ss' => 'قيمتان نصّيتان للاسم والبريد.', 'i' => 'معرّف صحيح في شرط WHERE.'], 'يجب أن يطابق ترتيب القيم ترتيب علامات ? في الاستعلام.'],
    'site-menu-management' => ['حقول قائمة الموقع', 'SELECT id, head, detail FROM menu ORDER BY id;', ['head' => 'اسم العنصر في القائمة.', 'detail' => 'التفاصيل المرتبطة به.', 'id' => 'المعرّف المرسل عند التعديل.'], 'تُقرأ عناصر التنقّل من جدول واحد وتظهر بالترتيب نفسه على الموقع.'],
    'site-users-management' => ['استعلام عرض حسابات الإدارة', 'SELECT id, username, role FROM users;', ['username' => 'اسم الحساب.', 'role' => 'الدور الممنوح له.'], 'تحتاج قائمة الحسابات للاسم والدور فقط وتتجنب عرض البيانات المخصصة للتحقق.'],
    'site-user-edit-delete' => ['ربط إجراءات الحساب بمعرّفه', 'UPDATE users SET username = ? WHERE id = ?;', ['username' => 'الحقل الذي نريد تغييره.', 'id' => 'معرّف الحساب المتحقق منه.'], 'يظل المعرّف ثابتًا حتى عند تغيير اسم الدخول.'],
    'site-public-index' => ['ترميز عنوان الخبر عند إخراجه', 'htmlspecialchars($item["title"], ENT_QUOTES, "UTF-8")', ['$item["title"]' => 'عنوان الخبر من القاعدة.', 'ENT_QUOTES' => 'يشمل علامات الاقتباس عند الترميز.', 'UTF-8' => 'ترميز النص.'], 'تُعرض المحارف الخاصة كنص في HTML.'],
];

foreach ($guides as $slug => [$name, $syntax, $parts, $why]) {
    $topics[$slug]['syntax'][$name] = [$syntax, $parts, $why, $syntax];
}

return $topics;

