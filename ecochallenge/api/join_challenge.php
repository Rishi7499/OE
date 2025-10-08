<?php
// join_challenge.php
header('Content-Type: application/json');
require_once 'db.php';
session_start();

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$challenge_id = (int)($data['challenge_id'] ?? 0);
$user_id = (int)$_SESSION['user_id'];

if (!$challenge_id) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid challenge id']);
    exit;
}

// insert if not exists
try {
    $pdo->beginTransaction();

    $ins = $pdo->prepare("INSERT IGNORE INTO user_challenges (user_id, challenge_id, started_at) VALUES (?, ?, CURDATE())");
    $ins->execute([$user_id, $challenge_id]);

    // increment participant count (safe)
    $upd = $pdo->prepare("UPDATE challenges SET participants_count = participants_count + 1 WHERE id = ?");
    $upd->execute([$challenge_id]);

    $pdo->commit();
    echo json_encode(['success' => true, 'message' => 'Joined challenge']);
} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['error' => 'Server error']);
}
