<?php
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: vhod.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT c.*, s.price, s.name 
    FROM cart c 
    JOIN services s ON c.service_id = s.id 
    WHERE c.user_id = ?
");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();

if (empty($items)) {
    header("Location: zakaz.php");
    exit();
}

$total = 0;
foreach ($items as $item) {
    $total += $item['price'] * $item['quantity'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_price) VALUES (?, ?)");
        $stmt->execute([$user_id, $total]);
        $order_id = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, service_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($items as $item) {
            $stmt->execute([$order_id, $item['service_id'], $item['quantity'], $item['price']]);
        }
        
        $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
        $stmt->execute([$user_id]);
        
        $pdo->commit();
        
        $success = true;
        $order_num = $order_id;
    } catch(Exception $e) {
        $pdo->rollBack();
        $error = "Ошибка оформления заказа";
    }
}

$cartCount = isset($_SESSION['user_id']) ? getCartCount($pdo, $_SESSION['user_id']) : 0;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Оформление заказа — Ателье «Лаванда»</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🧵 Ателье <span>«Лаванда»</span></h1>
        <div class="nav">
            <a href="index.php">🏠 Главная</a>
            <a href="o-nas.php">📖 О нас</a>
            <a href="zakaz.php">🛒 Заказ</a>
            <a href="poshiv.php">✂️ Пошив</a>
            <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == 1): ?>
                <a href="admin-panel.php">👑 Админка</a>
            <?php endif; ?>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php">🚪 <?php echo $_SESSION['username']; ?></a>
            <?php else: ?>
                <a href="vhod.php">🔐 Вход</a>
                <a href="registratsiya.php">📝 Регистрация</a>
            <?php endif; ?>
        </div>
    </div>

    <h2>✅ Оформление заказа</h2>
    
    <?php if(isset($success)): ?>
        <div style="background: #d4edda; color: #155724; padding: 30px; border-radius: 20px; text-align: center; margin: 30px 0;">
            <h3>🎉 Заказ успешно оформлен!</h3>
            <p>Номер вашего заказа: <strong>#<?php echo $order_num; ?></strong></p>
            <p>Мы свяжемся с вами в ближайшее время для уточнения деталей.</p>
            <br>
            <a href="index.php" class="btn btn-success">🏠 Вернуться на главную</a>
        </div>
    <?php elseif(isset($error)): ?>
        <div style="background: #f8d7da; color: #721c24; padding: 30px; border-radius: 20px; text-align: center;">
            <p><?php echo $error; ?></p>
            <a href="zakaz.php" class="btn">Вернуться в корзину</a>
        </div>
    <?php else: ?>
        <div style="background: white; padding: 30px; border-radius: 20px;">
            <p style="font-size: 1.2em;">Сумма заказа: <strong><?php echo $total; ?> ₽</strong></p>
            <form method="POST" style="margin-top: 20px;">
                <button type="submit" class="btn btn-success">✅ Подтвердить заказ</button>
                <a href="zakaz.php" class="btn">🔙 Вернуться в корзину</a>
            </form>
        </div>
    <?php endif; ?>
</div>

<div class="footer">
    <div class="footer-content">
        <div class="footer-section"><h4>🧵 Ателье «Лаванда»</h4><p>Ремонт и пошив одежды с душой</p></div>
        <div class="footer-section"><h4>Контакты</h4><p>📞 +7 (999) 123-45-67</p></div>
        <div class="footer-section"><h4>Режим работы</h4><p>Пн-Сб: 10:00 - 20:00</p></div>
    </div>
    <p>© 2024 Ателье «Лаванда»</p>
</div>
</body>
</html>