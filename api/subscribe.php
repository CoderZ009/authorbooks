<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

$data  = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');
$name  = trim($data['name'] ?? '');

if (!$name) {
    echo json_encode(['ok' => false, 'msg' => 'Please enter your name.']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'msg' => 'Invalid email address.']);
    exit;
}

// check duplicate
$stmt = $pdo->prepare("SELECT id FROM subscribers WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['ok' => false, 'msg' => 'You are already subscribed!']);
    exit;
}

$pdo->prepare("INSERT INTO subscribers (name, email) VALUES (?,?)")->execute([$name, $email]);
echo json_encode(['ok' => true, 'msg' => 'Thank you for subscribing!']);
