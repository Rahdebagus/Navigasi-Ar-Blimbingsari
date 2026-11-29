<?php
/**
 * Set (or create) an admin account password in the `users` table.
 *
 * Usage (from the project root, MySQL must be running):
 *   C:\xampp\php\php.exe scripts\set_password.php admin
 *       -> generates a strong random password, saves its bcrypt hash,
 *          and prints the password ONCE. Write it down.
 *   C:\xampp\php\php.exe scripts\set_password.php admin --prompt
 *       -> asks you to type your own password (min. 10 characters).
 *
 * Only the hash is stored; the plain password is never written to a file.
 * Database settings are read from application/config/database.php.
 */

// This folder is inside the web root: never allow it to run over HTTP.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$username = isset($argv[1]) ? trim($argv[1]) : '';
$prompt   = in_array('--prompt', $argv, true);

if ($username === '' || $username[0] === '-') {
    fwrite(STDERR, "Usage: php scripts/set_password.php <username> [--prompt]\n");
    exit(1);
}

if ($prompt) {
    fwrite(STDOUT, "Password baru untuk '{$username}' (min. 10 karakter): ");
    $password = trim((string) fgets(STDIN));
    if (strlen($password) < 10) {
        fwrite(STDERR, "Password terlalu pendek. Minimal 10 karakter.\n");
        exit(1);
    }
} else {
    // 16 chars from an unambiguous alphabet (no 0/O, 1/l/I)
    $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    $password = '';
    for ($i = 0; $i < 16; $i++) {
        $password .= $alphabet[random_int(0, strlen($alphabet) - 1)];
    }
}

// Load CodeIgniter's DB config without booting the framework
define('BASEPATH', __DIR__);
define('ENVIRONMENT', getenv('CI_ENV') ?: 'development');
$active_group = 'default';
$db = array();
require dirname(__DIR__) . '/application/config/database.php';
$cfg = $db[$active_group];

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli($cfg['hostname'], $cfg['username'], $cfg['password'], $cfg['database']);
    $conn->set_charset('utf8mb4');

    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare('UPDATE users SET password = ? WHERE username = ?');
    $stmt->bind_param('ss', $hash, $username);
    $stmt->execute();

    if ($stmt->affected_rows === 0) {
        $check = $conn->prepare('SELECT 1 FROM users WHERE username = ?');
        $check->bind_param('s', $username);
        $check->execute();
        if (!$check->get_result()->fetch_row()) {
            $ins = $conn->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $ins->bind_param('ss', $username, $hash);
            $ins->execute();
            echo "User '{$username}' dibuat.\n";
        }
    }
} catch (mysqli_sql_exception $e) {
    fwrite(STDERR, "Gagal terhubung / menyimpan ke database: " . $e->getMessage() . "\n");
    fwrite(STDERR, "Pastikan MySQL di XAMPP sudah berjalan.\n");
    exit(1);
}

echo "Password untuk '{$username}' sudah disimpan.\n";
if (!$prompt) {
    echo "Password: {$password}\n";
    echo "Simpan password ini sekarang; tidak ditampilkan lagi.\n";
}
