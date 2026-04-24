<?php
declare(strict_types=1);

$host = 'db';
$dbname = 'school_portal';
$user = 'school_user';
$pass = 'school_password';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    exit('Ошибка подключения к базе данных: ' . $e->getMessage());
}
