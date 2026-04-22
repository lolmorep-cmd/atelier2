<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) { die(); }

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
$stmt->execute([$user_id]);

echo '1';
?>