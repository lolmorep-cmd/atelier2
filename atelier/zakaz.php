<?php
require_once 'config.php';
if(!isset($_SESSION['user_id'])) { header("Location: vhod.php"); exit(); }

$user_id = $_SESSION['user_id'];
$items = $pdo->prepare("SELECT c.*, s.name, s.price FROM cart c JOIN services s ON c.service_id=s.id WHERE c.user_id=?");
$items->execute([$user_id]);
$items = $items->fetchAll();
$total = 0;
foreach($items as $i) $total += $i['price'] * $i['quantity'];
$cartCount = getCartCount($pdo, $user_id);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Корзина — Ателье «Лаванда»</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
            <a href="logout.php">🚪 <?php echo $_SESSION['username']; ?></a>
        </div>
    </div>
    
    <h2>🛒 Ваша корзина</h2>
    
    <?php if(empty($items)): ?>
        <div style="text-align:center;padding:50px;background:white;border-radius:25px;">
            <p>Корзина пуста</p>
            <a href="index.php" class="btn">Перейти к услугам</a>
        </div>
    <?php else: ?>
        <table class="cart-table">
            <thead>
                <tr><th>Услуга</th><th>Цена</th><th>Количество</th><th>Сумма</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach($items as $i): ?>
                <tr>
                    <td data-label="Услуга"><?php echo $i['name']; ?></td>
                    <td data-label="Цена"><?php echo $i['price']; ?> ₽</td>
                    <td data-label="Количество">
                        <input type="number" class="qty" data-id="<?php echo $i['id']; ?>" value="<?php echo $i['quantity']; ?>" min="1" style="width:70px; padding:8px;">
                    </td>
                    <td data-label="Сумма" class="total"><?php echo $i['price'] * $i['quantity']; ?> ₽</td>
                    <td data-label="Действие">
                        <button class="btn-danger remove" data-id="<?php echo $i['id']; ?>" style="padding:6px 15px;">🗑 Удалить</button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" style="text-align:right;"><strong>Итого:</strong></td>
                    <td colspan="2"><strong id="grand_total"><?php echo $total; ?></strong> ₽</td>
                </tr>
            </tfoot>
        </table>
        
        <div class="cart-actions">
            <a href="checkout.php" class="btn btn-success">✅ Оформить заказ</a>
            <button id="clear_cart" class="btn btn-danger">🗑 Очистить корзину</button>
        </div>
    <?php endif; ?>
</div>

<script>
$(function(){
    $('.qty').change(function(){
        let id = $(this).data('id');
        let qty = $(this).val();
        $.ajax({url:'update_cart.php', method:'POST', data:{cart_id:id, quantity:qty}, success:function(){ location.reload(); }});
    });
    $('.remove').click(function(){
        let id = $(this).data('id');
        $.ajax({url:'remove_from_cart.php', method:'POST', data:{cart_id:id}, success:function(){ location.reload(); }});
    });
    $('#clear_cart').click(function(){
        if(confirm('Очистить корзину?')){
            $.ajax({url:'clear_cart.php', method:'POST', success:function(){ location.reload(); }});
        }
    });
});
</script>
</body>
</html>