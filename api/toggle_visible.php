<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

$data  = json_decode(file_get_contents('php://input'), true);
$id    = (int)($data['id'] ?? 0);
$table = preg_replace('/[^a-z_]/', '', strtolower($data['table'] ?? ''));
$allowed = ['books','categories','reviews'];

if (!$id || !in_array($table, $allowed)) { echo json_encode(['error'=>'invalid']); exit; }

$pdo->prepare("UPDATE `$table` SET is_visible = 1 - is_visible WHERE id=?")->execute([$id]);
$stmt = $pdo->prepare("SELECT is_visible FROM `$table` WHERE id=?");
$stmt->execute([$id]);
$visible = (bool)$stmt->fetchColumn();
echo json_encode(['visible' => $visible]);
