<?php
declare(strict_types=1);
$pageTitle = 'Контакты';
require_once __DIR__ . '/header.php';
?>

<section class="page-card">
    <h1>Контакты</h1>

    <div class="info-list">
        <p><strong>Адрес:</strong> г. Иркутск, ул. Учебная, 10</p>
        <p><strong>Телефон:</strong> +7 (900) 000-00-00</p>
        <p><strong>Email:</strong> info@college.ru</p>
        <p><strong>Режим работы:</strong> Пн - Пт, 08:00 - 17:00</p>
    </div>

    <div class="image-grid">
        <img src="images/contacts1.jpg" alt="Контакты 1">
        <img src="images/contacts2.jpg" alt="Контакты 2">
        <img src="images/contacts3.jpg" alt="Контакты 3">
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>