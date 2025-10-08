<?php
// get_dashboard_stats.php
header('Content-Type: application/json');
require_once 'db.php';
session_start();

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Not authenticated']);
    exit;
}
$user_id = (int)$_SESSION['user_id'];

// fetch impact (or default zeros)
$stmt = $pdo->prepare("SELECT bottles_saved, bags_avoided, co2_saved, water_saved FROM user_impact WHERE user_id = ?");
$stmt->execute([$user_id]);
$impact = $stmt->fetch();
if (!$impact) {
    $impact = ['bottles_saved'=>0,'bags_avoided'=>0,'co2_saved'=>0,'water_saved'=>0];
}

// count active challenges
$stmt2 = $pdo->prepare("SELECT COUNT(*) AS active_count FROM user_challenges WHERE user_id = ?");
$stmt2->execute([$user_id]);
$active = $stmt2->fetchColumn();

echo json_encode([
  'impact' => $impact,
  'active_challenges' => (int)$active
]);
