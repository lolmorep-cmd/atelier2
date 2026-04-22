<?php
require_once 'config.php';

// Проверка прав администратора
if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] != 1) {
    header("Location: vhod.php");
    exit();
}

// Обновление статуса заказа
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    header("Location: admin-panel.php");
    exit();
}

// Получаем все заказы
$stmt = $pdo->query("
    SELECT o.*, u.username 
    FROM orders o 
    JOIN users u ON o.user_id = u.id 
    ORDER BY o.created_at DESC
");
$orders = $stmt->fetchAll();

$cartCount = getCartCount($pdo, $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Админ-панель — Ателье «Лаванда»</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="header">
        <h1>👑 Админ-панель</h1>
        <div class="nav">
            <a href="index.php">🏠 На сайт</a>
            <a href="admin-panel.php">📦 Заказы</a>
            <a href="logout.php">🚪 Выход</a>
        </div>
    </div>

    <h2>📦 Управление заказами</h2>
    
    <?php if(empty($orders)): ?>
        <p style="text-align:center; padding:50px;">Пока нет заказов</p>
    <?php else: ?>
        <div class="admin-table">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Клиент</th>
                        <th>Сумма</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td><?php echo $order['total_price']; ?> ₽</td>
                            <td>
                                <span class="status-<?php echo $order['status']; ?>">
                                    <?php 
                                        $statuses = [
                                            'new' => '🆕 Новый',
                                            'processing' => '🔄 В обработке',
                                            'completed' => '✅ Выполнен',
                                            'cancelled' => '❌ Отменен'
                                        ];
                                        echo $statuses[$order['status']];
                                    ?>
                                </span>
                             </td>
                            <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                            <td>
                                <form method="POST" style="margin:0;">
                                    <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="new" <?php echo $order['status'] == 'new' ? 'selected' : ''; ?>>🆕 Новый</option>
                                        <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>🔄 В обработке</option>
                                        <option value="completed" <?php echo $order['status'] == 'completed' ? 'selected' : ''; ?>>✅ Выполнен</option>
                                        <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>❌ Отменен</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                             </td>
                         </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</body>
</html>