<?php
// fetch_community.php
header('Content-Type: application/json');
require_once 'db.php';

$stmt = $pdo->query("
  SELECT p.id, p.content, p.likes, p.comments_count, p.created_at, u.full_name
  FROM community_posts p
  JOIN users u ON u.id = p.user_id
  ORDER BY p.created_at DESC
  LIMIT 20
");
$posts = $stmt->fetchAll();
echo json_encode(['posts' => $posts]);
