<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'not_logged_in']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $service_id = (int)$_POST['service_id'];
    $quantity = (int)$_POST['quantity'];
    if ($quantity < 1) $quantity = 1;
    
    $stmt = $pdo->prepare("SELECT * FROM cart WHERE user_id = ? AND service_id = ?");
    $stmt->execute([$user_id, $service_id]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        $new_quantity = $existing['quantity'] + $quantity;
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE user_id = ? AND service_id = ?");
        $stmt->execute([$new_quantity, $user_id, $service_id]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, service_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $service_id, $quantity]);
    }
    
    $stmt = $pdo->prepare("SELECT SUM(quantity) FROM cart WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $cartCount = $stmt->fetchColumn() ?: 0;
    
    echo json_encode(['success' => true, 'cart_count' => $cartCount]);
}
?>