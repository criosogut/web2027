<?php
declare(strict_types=1);

function startIntranetSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function requireIntranetLogin(): void
{
    startIntranetSession();
    if (empty($_SESSION['intranet_user'])) {
        header('Location: ../index.html');
        exit;
    }
}
