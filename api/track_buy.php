<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

$data    = json_decode(file_get_contents('php://input'), true);
$book_id = (int)($data['book_id'] ?? 0);
if (!$book_id) { echo json_encode(['ok' => false]); exit; }

$ip  = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$sid = session_id();
date_default_timezone_set('Asia/Kolkata');
$now = date('Y-m-d H:i:s');

$pdo->prepare("INSERT INTO buy_clicks (book_id, ip, session_id, clicked_at) VALUES (?,?,?,?)")
    ->execute([$book_id, $ip, $sid, $now]);

echo json_encode(['ok' => true]);
