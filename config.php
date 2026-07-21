<?php
session_start();

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'support_ticket');
define('BASE_URL', 'http://localhost/support-ticket-system');
define('UPLOAD_DIR', __DIR__ . '/uploads/');

error_reporting(E_ALL);
ini_set('display_errors', 0);
date_default_timezone_set('Europe/Istanbul');

try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası");
}

function isLoggedIn() { return isset($_SESSION['user_id']); }
function isAdmin() { return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'; }
function isAgent() { return in_array($_SESSION['user_role'] ?? '', ['admin', 'agent']); }
function sanitize($d) { return htmlspecialchars(strip_tags(trim($d))); }
function redirect($url) { header("Location: $url"); exit; }

function generateTicketCode() {
    $year = date('Y');
    $stmt = $pdo->query("SELECT MAX(id) as max_id FROM tickets");
    $next = ($stmt->fetch()['max_id'] ?? 0) + 1;
    return "TKT-$year-" . str_pad($next, 3, '0', STR_PAD_LEFT);
}

function setFlash($type, $msg) { $_SESSION['flash'] = ['type' => $type, 'msg' => $msg]; }
function getFlash() {
    if (isset($_SESSION['flash'])) { $f = $_SESSION['flash']; unset($_SESSION['flash']); return $f; }
    return null;
}

function timeAgo($dt) {
    $diff = (new DateTime())->diff(new DateTime($dt));
    if ($diff->y > 0) return $diff->y . ' yıl önce';
    if ($diff->m > 0) return $diff->m . ' ay önce';
    if ($diff->d > 0) return $diff->d . ' gün önce';
    if ($diff->h > 0) return $diff->h . ' saat önce';
    if ($diff->i > 0) return $diff->i . ' dakika önce';
    return 'Az önce';
}

if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
?>
