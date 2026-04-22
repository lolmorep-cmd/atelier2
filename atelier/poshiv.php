<?php
require_once 'config.php';
$services = $pdo->query("SELECT * FROM services WHERE category='poshiv' ORDER BY id")->fetchAll();
$cartCount = isset($_SESSION['user_id']) ? getCartCount($pdo, $_SESSION['user_id']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Пошив одежды на заказ — Ателье «Лаванда»</title>
    <meta name="description" content="Индивидуальный пошив платьев, брюк, юбок на заказ. Работаем по вашим меркам. Большой выбор тканей.">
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
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="logout.php">🚪 <?php echo $_SESSION['username']; ?></a>
            <?php else: ?>
                <a href="vhod.php">🔐 Вход</a>
                <a href="registratsiya.php">📝 Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
    
    <h2>✂️ Пошив на заказ</h2>
    <p style="margin-bottom:20px;">Индивидуальный пошив одежды по вашим меркам. Выберите изделие, и мы свяжемся с вами для уточнения деталей.</p>
    
    <div class="services-grid">
        <?php foreach($services as $s): ?>
        <div class="service-card">
            <img src="uploads/<?php echo $s['image']; ?>" alt="<?php echo $s['name']; ?>">
            <div class="service-info">
                <h3><?php echo $s['name']; ?></h3>
                <p><?php echo $s['description']; ?></p>
                <div class="price">от <?php echo $s['price']; ?> ₽</div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="btn add-to-cart" data-id="<?php echo $s['id']; ?>">📝 Заказать</button>
                <?php else: ?>
                    <a href="vhod.php" class="btn">🔐 Войдите</a>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="footer">
    <div class="footer-content">
        <div class="footer-section"><h4>🧵 Ателье «Лаванда»</h4><p>Ремонт и пошив одежды с душой</p></div>
        <div class="footer-section"><h4>Контакты</h4><p>📞 +7 (999) 123-45-67</p></div>
        <div class="footer-section"><h4>Режим работы</h4><p>Пн-Сб: 10:00 - 20:00</p></div>
    </div>
    <p>© 2024 Ателье «Лаванда»</p>
</div>

<script>
$(function(){
    $('.add-to-cart').click(function(){
        let id = $(this).data('id');
        let btn = $(this);
        btn.text('...').prop('disabled',true);
        $.ajax({url:'add_to_cart.php', method:'POST', data:{service_id:id, quantity:1}, dataType:'json',
            success:function(res){ if(res.success){ btn.text('✅ Добавлено!'); setTimeout(()=>{ btn.text('📝 Заказать').prop('disabled',false); },1000); } }
        });
    });
});
</script>
</body>
</html>