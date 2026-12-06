<?php
declare(strict_types=1);
require __DIR__ . '/common.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.html');
    exit;
}

startIntranetSession();
$username = trim((string)($_POST['username'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$expectedUser = getenv('INTRANET_USERNAME') ?: 'test';
// Demo credentials requested for initial setup. Replace through server environment variables before real use.
$passwordHash = getenv('INTRANET_PASSWORD_HASH') ?: password_hash('test', PASSWORD_DEFAULT);

if (hash_equals($expectedUser, $username) && password_verify($password, $passwordHash)) {
    session_regenerate_id(true);
    $_SESSION['intranet_user'] = $expectedUser;
    header('Location: ../intranet.php');
    exit;
}

header('Location: ../index.html?login=error');
exit;
