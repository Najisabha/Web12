<?php
declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

if (PHP_SAPI !== 'cli' || count($argv) !== 3) {
    fwrite(STDERR, "Usage: WEB12_ADMIN_PASSWORD=... php bin/setup.php USERNAME 'DISPLAY NAME'\n");
    exit(1);
}

$username = strtolower(trim($argv[1]));
$name = trim($argv[2]);
$password = getenv('WEB12_ADMIN_PASSWORD') ?: '';
if ($error = validateAccount($name, $username, $password)) {
    fwrite(STDERR, $error . PHP_EOL);
    exit(1);
}

try {
    $schema = file_get_contents(__DIR__ . '/../database/schema.sql');
    foreach (explode(';', $schema) as $statement) {
        if (trim($statement) !== '') {
            db()->exec($statement);
        }
    }
    addUser($name, $username, $password, 'admin');
    echo "Web12 administrator created.\n";
} catch (PDOException $error) {
    fwrite(STDERR, ($error->errorInfo[1] ?? null) === 1062
        ? "That username already exists.\n" : "Database setup failed. Check database access and privileges.\n");
    exit(1);
}
