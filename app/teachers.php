<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$pageTitle = 'Преподаватели';
require_once __DIR__ . '/header.php';

$stmt = $pdo->query("SELECT * FROM teachers ORDER BY id DESC");
$teachers = $stmt->fetchAll();
?>

<section class="table-card">
    <h1>Преподаватели</h1>

    <div class="actions-top">
        <a href="teacher_form.php" class="btn btn-green">Добавить преподавателя</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>ФИО</th>
                    <th>Предмет</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Стаж</th>
                    <th>Кабинет</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($teachers as $teacher): ?>
                <tr>
                    <td><?= (int)$teacher['id'] ?></td>
                    <td>
                        <img class="table-photo"
                             src="<?= photo_or_placeholder($teacher['photo'], 'Фото преподавателя') ?>"
                             alt="Фото преподавателя">
                    </td>
                    <td><?= e($teacher['full_name']) ?></td>
                    <td><?= e($teacher['subject_name']) ?></td>
                    <td><?= e($teacher['email']) ?></td>
                    <td><?= e($teacher['phone']) ?></td>
                    <td><?= (int)$teacher['experience_years'] ?></td>
                    <td><?= e($teacher['office_room']) ?></td>
                    <td>
                        <a href="teacher_form.php?id=<?= (int)$teacher['id'] ?>" class="btn btn-blue">Изменить</a>
                        <a href="delete_teacher.php?id=<?= (int)$teacher['id'] ?>"
                           class="btn btn-red"
                           onclick="return confirm('Удалить преподавателя?')">Удалить</a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (count($teachers) === 0): ?>
                <tr>
                    <td colspan="9">Записей пока нет.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>