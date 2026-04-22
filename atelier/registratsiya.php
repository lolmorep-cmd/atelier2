<?php
require_once 'config.php';
if($_POST){
    $u = trim($_POST['username']);
    $e = trim($_POST['email']);
    $p = password_hash($_POST['password'], PASSWORD_DEFAULT);
    try{
        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$u, $e, $p]);
        $_SESSION['user_id'] = $pdo->lastInsertId();
        $_SESSION['username'] = $u;
        header("Location: index.php");
        exit();
    } catch(PDOException $e){ 
        $error = "Пользователь с таким именем или email уже существует";
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Регистрация — Ателье «Лаванда»</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <div class="form-container">
        <h2>📝 Регистрация</h2>
        <?php if(isset($error)) echo "<p style='color:#c97e5a; text-align:center; margin-bottom:20px;'>$error</p>"; ?>
        <form method="POST">
            <div class="form-group">
                <label>Имя пользователя</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-block">Зарегистрироваться</button>
            <p style="text-align:center; margin-top:20px;">
                <a href="vhod.php">Уже есть аккаунт? Войти</a>
            </p>
        </form>
    </div>
</div>
</body>
</html>