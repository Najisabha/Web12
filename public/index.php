<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';
$courses = require __DIR__ . '/../app/curriculum.php';
session_start([
    'use_strict_mode' => true,
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => getenv('WEB12_SECURE_COOKIE') === '1' || !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: default-src 'self'; style-src 'self' https://fonts.googleapis.com; font-src 'self' https://fonts.gstatic.com; frame-ancestors 'none'; form-action 'self'; base-uri 'none'");

$pages = ['home' => 'الرئيسية', 'lessons' => 'الدروس', 'lesson' => 'الدرس', 'quizzes' => 'الاختبارات',
    'quiz' => 'اختبار تدريبي', 'projects' => 'المشاريع', 'login' => 'تسجيل الدخول',
    'account' => 'حسابي', 'admin' => 'إدارة الطلاب', 'download' => 'تنزيل المثال'];
$page = is_string($_GET['page'] ?? null) ? $_GET['page'] : 'home';
$id = is_string($_GET['id'] ?? null) ? $_GET['id'] : '';
$course = $courses[$id] ?? null;
$error = null;
$students = $attempts = [];
$result = null;
$viewer = null;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

try {
    $viewer = user();
    if (!isset($pages[$page]) || (in_array($page, ['lesson', 'quiz', 'download'], true) && !$course)) {
        http_response_code(404);
        $page = 'missing';
    }
    if (in_array($page, ['account', 'admin', 'quiz'], true) && !$viewer) {
        if ($page === 'quiz') {
            $_SESSION['next_quiz'] = $id;
        }
        redirect('login');
    }
    if ($page === 'admin' && $viewer['role'] !== 'admin') {
        http_response_code(403);
        $page = 'forbidden';
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !in_array($page, ['missing', 'forbidden'], true)) {
        if (!hash_equals(csrf(), field('csrf'))) {
            http_response_code(403);
            $page = 'forbidden';
        } elseif (field('action') === 'logout' && $viewer) {
            $_SESSION = [];
            session_regenerate_id(true);
            redirect('home');
        } elseif ($page === 'login' && !$viewer) {
            $username = strtolower(trim(field('username')));
            $password = field('password');
            $address = $_SERVER['REMOTE_ADDR'] ?? 'local';
            $ipBucket = hash('sha256', 'ip:' . $address);
            $accountBucket = hash('sha256', 'account:' . $username);
            $now = time();
            db()->prepare('DELETE FROM login_limits WHERE window_start <= ?')->execute([$now - 900]);
            if (!reserveLoginAttempt($ipBucket, $now, 80) || !reserveLoginAttempt($accountBucket, $now, 8)) {
                http_response_code(429);
                $error = 'محاولات كثيرة. أعد المحاولة بعد 15 دقيقة.';
            } else {
                $statement = db()->prepare('SELECT id, password_hash FROM users WHERE username = ?');
                $statement->execute([preg_match('/^[a-z0-9_.-]{3,40}$/D', $username) ? $username : '']);
                $account = $statement->fetch();
                $valid = strlen($password) <= 72 && !str_contains($password, "\0") && password_verify(
                    $password,
                    $account['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.'
                );
                if ($valid && $account) {
                    db()->prepare('DELETE FROM login_limits WHERE bucket = ?')->execute([$accountBucket]);
                    $next = $_SESSION['next_quiz'] ?? null;
                    session_regenerate_id(true);
                    $_SESSION = ['user_id' => $account['id']];
                    redirect(isset($courses[$next]) ? 'quiz&id=' . $next : 'account');
                }
                $error = 'تحقق من اسم المستخدم وكلمة المرور.';
            }
        } elseif ($page === 'admin' && field('action') === 'add-student') {
            $name = trim(field('name'));
            $username = strtolower(trim(field('username')));
            $password = field('password');
            $error = validateAccount($name, $username, $password);
            if (!$error) {
                try {
                    addUser($name, $username, $password, 'student');
                    $_SESSION['flash'] = 'تمت إضافة الطالب. يمكنه الآن تسجيل الدخول.';
                    redirect('admin');
                } catch (PDOException $exception) {
                    if (($exception->errorInfo[1] ?? null) !== 1062) {
                        throw $exception;
                    }
                    $error = 'اسم المستخدم مستخدم بالفعل.';
                }
            }
        } elseif ($page === 'quiz' && field('action') === 'grade') {
            $answers = [];
            $score = 0;
            foreach ($course['questions'] as $index => $question) {
                $answer = field('answer_' . $index);
                if (!in_array($answer, array_map('strval', array_keys($question[1])), true)) {
                    $error = 'أجب عن كل الأسئلة قبل تسليم الاختبار.';
                    break;
                }
                $answers[$index] = (int) $answer;
                $score += (int) ($answers[$index] === $question[2]);
            }
            if (!$error) {
                $total = count($course['questions']);
                db()->prepare('INSERT INTO attempts (user_id, quiz, score, total) VALUES (?, ?, ?, ?)')
                    ->execute([$viewer['id'], $id, $score, $total]);
                $_SESSION['quiz_result'][$id] = compact('answers', 'score', 'total');
                redirect('quiz&id=' . $id . '&result=1');
            }
        }
    }

    if ($page === 'login' && $viewer) {
        redirect('account');
    }
    if ($page === 'admin') {
        $students = db()->query("SELECT name, username, created_at FROM users WHERE role = 'student' ORDER BY id DESC")->fetchAll();
    }
    if ($page === 'account') {
        $statement = db()->prepare('SELECT quiz, score, total, created_at FROM attempts WHERE user_id = ? ORDER BY id DESC LIMIT 20');
        $statement->execute([$viewer['id']]);
        $attempts = $statement->fetchAll();
    }
    if ($page === 'quiz' && isset($_GET['result'])) {
        $result = $_SESSION['quiz_result'][$id] ?? null;
    }
    if ($page === 'download') {
        header('Content-Type: text/plain; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $course['file'] . '"');
        echo $course['code'] . PHP_EOL;
        exit;
    }
} catch (PDOException $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    $page = 'unavailable';
}

require __DIR__ . '/../app/view.php';
