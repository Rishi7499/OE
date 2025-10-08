<?php
// post_story.php
header('Content-Type: application/json');
require_once 'db.php';
session_start();

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}
$data = json_decode(file_get_contents('php://input'), true);
$content = trim($data['content'] ?? '');
if (!$content) {
    http_response_code(400);
    echo json_encode(['error' => 'Empty content']);
    exit;
}
$stmt = $pdo->prepare("INSERT INTO community_posts (user_id, content) VALUES (?, ?)");
$stmt->execute([$_SESSION['user_id'], $content]);
echo json_encode(['success' => true, 'post_id' => (int)$pdo->lastInsertId()]);
