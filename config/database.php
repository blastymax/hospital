<?php
if (session_status() === PHP_SESSION_NONE) session_start();

define('DB_HOST', 'localhost');
define('DB_NAME', 'hospital_db');
define('DB_USER', 'hsuser');
define('DB_PASS', 'Hospital2026!');
define('DB_CHARSET', 'utf8mb4');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('<p style="color:red;padding:20px">DB Error: '.htmlspecialchars($e->getMessage()).'</p>');
        }
    }
    return $pdo;
}

function sanitize(string $v): string { return htmlspecialchars(trim($v), ENT_QUOTES, 'UTF-8'); }

function redirect(string $url): void { header("Location: $url"); exit; }

function requireLogin(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['user_id'])) redirect('/auth/login.php');
}

function requireAdmin(): void {
    requireLogin();
    if ($_SESSION['user_role'] !== 'admin') redirect('/dashboard.php');
}

function redirectIfLoggedIn(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!empty($_SESSION['user_id'])) redirect('/dashboard.php');
}

function flash(string $type, string $msg): void { $_SESSION['flash'] = ['type'=>$type,'msg'=>$msg]; }

function getFlash(): ?array {
    if (!empty($_SESSION['flash'])) { $f=$_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}

function formatDate(string $d): string { return $d ? date('M d, Y', strtotime($d)) : '-'; }
function formatTime(string $t): string { return $t ? date('h:i A', strtotime($t)) : '-'; }

function roleBadge(string $r): string {
    $map=['admin'=>'badge-purple','receptionist'=>'badge-blue','doctor'=>'badge-green'];
    $c=$map[$r]??'badge-gray';
    return "<span class='badge $c'>".ucfirst(sanitize($r))."</span>";
}

function statusBadge(string $s): string {
    $map=['Scheduled'=>'badge-blue','Completed'=>'badge-green','Cancelled'=>'badge-red'];
    $c=$map[$s]??'badge-gray';
    return "<span class='badge $c'>".sanitize($s)."</span>";
}
