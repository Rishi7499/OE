<?php
// user_challenges.php
header('Content-Type: application/json');
require_once 'db.php';
session_start();

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

$stmt = $pdo->prepare("
  SELECT uc.*, c.title, c.days
  FROM user_challenges uc
  JOIN challenges c ON c.id = uc.challenge_id
  WHERE uc.user_id = ?
  ORDER BY uc.created_at DESC
");
$stmt->execute([$user_id]);
$rows = $stmt->fetchAll();

echo json_encode(['challenges' => $rows]);
