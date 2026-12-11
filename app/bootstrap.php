<?php
declare(strict_types=1);

function db(): PDO
{
    static $pdo;
    return $pdo ??= new PDO(
        getenv('DB_DSN') ?: 'mysql:host=127.0.0.1;dbname=web12;charset=utf8mb4',
        getenv('DB_USER') ?: 'web12',
        getenv('DB_PASSWORD') ?: '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
}

function e(string|int $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function field(string $name): string
{
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

function redirect(string $page): never
{
    header('Location: ' . ($page === 'home' ? './' : '?page=' . $page), true, 303);
    exit;
}

function csrf(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
}

function csrfInput(): void
{
    echo '<input type="hidden" name="csrf" value="' . e(csrf()) . '">';
}

function user(): ?array
{
    if (!isset($_SESSION['user_id'])) {
        return null;
    }
    $statement = db()->prepare('SELECT id, name, username, role FROM users WHERE id = ?');
    $statement->execute([$_SESSION['user_id']]);
    return $statement->fetch() ?: null;
}

function validateAccount(string $name, string $username, string $password): ?string
{
    if (!preg_match('/^.{2,100}$/usD', $name) || !preg_match('/^[a-z0-9_.-]{3,40}$/D', $username)) {
        return 'أدخل اسماً من حرفين إلى 100 حرف واسم مستخدم من 3 إلى 40 رمزاً لاتينياً.';
    }
    if (strlen($password) < 12 || strlen($password) > 72 || str_contains($password, "\0")) {
        return 'استخدم كلمة مرور من 12 إلى 72 بايت.';
    }
    return null;
}

function addUser(string $name, string $username, string $password, string $role): void
{
    $statement = db()->prepare('INSERT INTO users (name, username, password_hash, role) VALUES (?, ?, ?, ?)');
    $statement->execute([$name, $username, password_hash($password, PASSWORD_DEFAULT), $role]);
}

function reserveLoginAttempt(string $bucket, int $now, int $limit): bool
{
    $connection = db();
    $connection->beginTransaction();
    try {
        $statement = $connection->prepare('INSERT INTO login_limits VALUES (?, 1, ?)
            ON DUPLICATE KEY UPDATE attempts = IF(window_start <= ?, 1, attempts + 1),
            window_start = IF(window_start <= ?, ?, window_start)');
        $statement->execute([$bucket, $now, $now - 900, $now - 900, $now]);
        $statement = $connection->prepare('SELECT attempts FROM login_limits WHERE bucket = ?');
        $statement->execute([$bucket]);
        $allowed = (int) $statement->fetchColumn() <= $limit;
        $connection->commit();
        return $allowed;
    } catch (Throwable $error) {
        $connection->rollBack();
        throw $error;
    }
}
