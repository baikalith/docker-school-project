<?php
declare(strict_types=1);
$pageTitle = 'Главная';
require_once __DIR__ . '/header.php';
?>

<section class="hero">
    <h1>Главная</h1>
    <p>
        Добро пожаловать на учебный сайт. Это проект на Docker, PHP, Apache и MySQL.
    </p>

    <div class="image-grid">
        <img src="images/home1.jpg" alt="Главная 1">
        <img src="images/home2.jpg" alt="Главная 2">
        <img src="images/home3.jpg" alt="Главная 3">
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>