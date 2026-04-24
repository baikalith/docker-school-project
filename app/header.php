<?php
declare(strict_types=1);
require_once __DIR__ . '/helpers.php';

$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'Учебный проект';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<header class="site-header">
    <div class="container header-wrap">
        <div class="logo">Учебный Docker-проект</div>

        <nav class="nav">
            <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="index.php">Главная</a>
            <a class="<?= $currentPage === 'about.php' ? 'active' : '' ?>" href="about.php">О нас</a>
            <a class="<?= $currentPage === 'contacts.php' ? 'active' : '' ?>" href="contacts.php">Контакты</a>
            <a class="<?= $currentPage === 'teachers.php' ? 'active' : '' ?>" href="teachers.php">Преподаватели</a>
            <a class="<?= $currentPage === 'students.php' ? 'active' : '' ?>" href="students.php">Студенты</a>
        </nav>
    </div>
</header>

<main class="container">
