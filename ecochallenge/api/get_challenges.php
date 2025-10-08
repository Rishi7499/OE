<?php
// get_challenges.php
header('Content-Type: application/json');
require_once 'db.php';

$stmt = $pdo->query("SELECT id, title, description, days, difficulty, participants_count, image_url FROM challenges ORDER BY id ASC");
$challenges = $stmt->fetchAll();

echo json_encode(['challenges' => $challenges]);
