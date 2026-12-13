<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$data = json_decode(file_get_contents('php://input'), true);
$page = substr(trim($data['page'] ?? $_SERVER['HTTP_REFERER'] ?? '/'), 0, 255);
$ip   = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$sid  = session_id();
$ua   = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 499);

// Ignore requests without a valid timestamp (from cached old JS)
if (!isset($data['ts']) || !preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}$/', $data['ts'])) {
    echo json_encode(['ok' => false]);
    exit;
}
$now = $data['ts'];

// Session-based dedup: only insert if this page wasn't tracked in the last 10 seconds
$key = 'tracked_' . md5($page);
if (empty($_SESSION[$key]) || (time() - $_SESSION[$key]) > 10) {
    $_SESSION[$key] = time();
    $pdo->prepare("INSERT INTO page_visits (page, ip, session_id, user_agent, visited_at) VALUES (?,?,?,?,?)")
        ->execute([$page, $ip, $sid, $ua, $now]);
}
$pdo->prepare("INSERT INTO live_sessions (session_id, current_page, last_seen) VALUES (?,?,?)
    ON DUPLICATE KEY UPDATE current_page=?, last_seen=?")
    ->execute([$sid, $page, $now, $page, $now]);

echo json_encode(['ok' => true]);
