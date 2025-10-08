<?php
// signup.php
header('Content-Type: application/json');
require_once 'db.php';
session_start();

$data = json_decode(file_get_contents('php://input'), true);
$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$pass = $data['password'] ?? '';
$confirm = $data['confirm_password'] ?? '';

if (!$name || !$email || !$pass) {
    http_response_code(400);
    echo json_encode(['error' => 'Missing required fields']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid email']);
    exit;
}
if ($pass !== $confirm) {
    http_response_code(400);
    echo json_encode(['error' => 'Passwords do not match']);
    exit;
}

// check existing
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    http_response_code(409);
    echo json_encode(['error' => 'Email already registered']);
    exit;
}

$hash = password_hash($pass, PASSWORD_DEFAULT);
$insert = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
$insert->execute([$name, $email, $hash]);

$userId = $pdo->lastInsertId();
$_SESSION['user_id'] = $userId;

echo json_encode(['success' => true, 'user_id' => (int)$userId]);
