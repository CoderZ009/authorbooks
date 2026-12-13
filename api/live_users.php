<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';
$count = $pdo->query("SELECT COUNT(*) FROM live_sessions WHERE last_seen >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)")->fetchColumn();
echo json_encode(['count' => (int)$count]);
