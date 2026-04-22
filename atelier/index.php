<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT * FROM services WHERE category = 'remont' ORDER BY id");
$services = $stmt->fetchAll();

$cartCount = isset($_SESSION['user_id']) ? getCartCount($pdo, $_SESSION['user_id']) : 0;
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Ателье «Лаванда» — ремонт и пошив одежды в Москве</title>
    <meta name="description" content="Ателье по ремонту и пошиву одежды в Москве. Укоротить брюки, замена молнии, пошив на заказ. Быстро, качественно, недорого. Опыт с 2010 года. Бесплатная примерка!">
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
                <a href="logout.php">🚪 <?php echo htmlspecialchars($_SESSION['username']); ?></a>
            <?php else: ?>
                <a href="vhod.php">🔐 Вход</a>
                <a href="registratsiya.php">📝 Регистрация</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- ГЕРОЙ-БЛОК -->
    <div class="hero">
        <h2>✨ Ваша одежда заслуживает лучшего ✨</h2>
        <p><strong>Бесплатная примерка</strong> и <strong>гарантия 3 месяца</strong> на все работы. Ремонт, пошив, реставрация — с любовью к деталям.</p>
        <a href="#services" class="btn">Смотреть услуги →</a>
    </div>

    <!-- 3 КАРТОЧКИ ПРЕИМУЩЕСТВ -->
    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Срочный ремонт</h3>
            <p>Починим молнию или укоротим брюки за 2 часа. Без наценки за срочность!</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">🚗</div>
            <h3>Выезд к клиенту</h3>
            <p>Заберём и привезём вещи по Москве. Бесплатно при заказе от 1500 ₽.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">💎</div>
            <h3>Гарантия 3 месяца</h3>
            <p>Все работы подкреплены гарантией. Если что-то пойдёт не так — исправим бесплатно.</p>
        </div>
    </div>

    <h2 id="services">🪡 Наши услуги по ремонту</h2>
    <div class="services-grid">
        <?php foreach($services as $s): ?>
        <div class="service-card">
            <img src="uploads/<?php echo $s['image']; ?>" alt="<?php echo $s['name']; ?>" title="<?php echo $s['name']; ?>">
            <div class="service-info">
                <h3><?php echo $s['name']; ?></h3>
                <p><?php echo $s['description']; ?></p>
                <div class="price"><?php echo $s['price']; ?> ₽</div>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <button class="btn add-to-cart" data-id="<?php echo $s['id']; ?>">➕ В корзину</button>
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
        <div class="footer-section">
            <h4>🧵 Ателье «Лаванда»</h4>
            <p>Ремонт и пошив одежды с душой</p>
        </div>
        <div class="footer-section">
            <h4>Контакты</h4>
            <p>📞 +7 (999) 123-45-67</p>
            <p>✉️ info@lavanda.ru</p>
        </div>
        <div class="footer-section">
            <h4>Режим работы</h4>
            <p>Пн-Сб: 10:00 - 20:00</p>
            <p>Вс: 11:00 - 18:00</p>
        </div>
    </div>
    <p>© 2024 Ателье «Лаванда»</p>
</div>

<script>
$(document).ready(function(){
    $('.add-to-cart').click(function(){
        let id = $(this).data('id');
        let btn = $(this);
        btn.text('⏳...').prop('disabled',true);
        $.ajax({
            url: 'add_to_cart.php',
            method: 'POST',
            data: { service_id: id, quantity: 1 },
            dataType: 'json',
            success: function(res){
                if(res.success){
                    btn.text('✅ Добавлено!');
                    setTimeout(()=>{ btn.text('➕ В корзину').prop('disabled',false); },1000);
                }
            }
        });
    });
});
</script>
</body>
</html>