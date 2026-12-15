<?php
declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');
    session_set_cookie_params(['lifetime'=>0,'path'=>'/','secure'=>isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','httponly'=>true,'samesite'=>'Lax']);
    session_start();
}
require_once __DIR__.'/../classes/Security.class.php';
require_once __DIR__.'/../classes/User.class.php';
function e(?string $v): string { return htmlspecialchars((string)$v, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $url): void { header('Location: '.$url); exit; }

/**
 * À appeler au début de chaque page privée.
 * Exemple : requireRoles(['CLIENT']);
 */
function requireRoles(array $allowedRoles): void
{
    $currentUser = User::fromSession();
    if (!in_array($currentUser->getRole(), $allowedRoles, true)) {
        http_response_code(403);
        exit('Accès interdit : vous ne possédez pas les droits nécessaires.');
    }
}
