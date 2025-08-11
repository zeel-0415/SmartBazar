<?php
// DB config
$dsn = "mysql:host=localhost;dbname=canteen;charset=utf8mb4";
$username = "root";
$password = "";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
];
$pdo = new PDO($dsn, $username, $password, $options);

// Email config
define("EMAIL_HOST", "smtp.gmail.com");
define("EMAIL_USER", "pathanakil0415@gmail.com");
define("EMAIL_PASS", "Akil0415@"); // App Password
define("EMAIL_FROM", "pathanakil0415@gmail.com");
define("EMAIL_FROM_NAME", "Smart Bazar");
