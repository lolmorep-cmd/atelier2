<?php
require_once 'config.php';

// Пароль admin123
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

// Удаляем старого админа
$pdo->exec("DELETE FROM users WHERE username = 'admin'");

// Добавляем нового админа
$stmt = $pdo->prepare("INSERT INTO users (username, email, password, is_admin) VALUES (?, ?, ?, 1)");
$stmt->execute(['admin', 'admin@atelier.ru', $hash]);

echo "✅ Админ добавлен!<br>";
echo "Логин: admin<br>";
echo "Пароль: admin123<br>";
echo "Хеш: " . $hash . "<br>";
echo "<br><a href='vhod.php'>Перейти к входу</a>";
?>