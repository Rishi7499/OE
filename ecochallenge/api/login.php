<?php
// login.php
header('Content-Type: application/json');
require_once 'db.php';
session_start();

$data = json_decode(file_get_contents('php://input'), true);
$email = trim($data['email'] ?? '');
$pass = $data['password'] ?? '';

if (!$email || !$pass) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing credentials']);
    exit;
}

$stmt = $pdo->prepare("SELECT id, password_hash, full_name FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($pass, $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid email or password']);
    exit;
}

// Authenticated
$_SESSION['user_id'] = (int)$user['id'];

echo json_encode(['success' => true, 'user_id' => (int)$user['id'], 'name' => $user['full_name']]);
