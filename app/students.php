<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$pageTitle = 'Студенты';
require_once __DIR__ . '/header.php';

$stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
$students = $stmt->fetchAll();
?>

<section class="table-card">
    <h1>Студенты</h1>

    <div class="actions-top">
        <a href="student_form.php" class="btn btn-green">Добавить студента</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Фото</th>
                    <th>ФИО</th>
                    <th>Группа</th>
                    <th>Email</th>
                    <th>Телефон</th>
                    <th>Дата рождения</th>
                    <th>Курс</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= (int)$student['id'] ?></td>
                    <td>
                        <img class="table-photo"
                             src="<?= photo_or_placeholder($student['photo'], 'Фото студента') ?>"
                             alt="Фото студента">
                    </td>
                    <td><?= e($student['full_name']) ?></td>
                    <td><?= e($student['group_name']) ?></td>
                    <td><?= e($student['email']) ?></td>
                    <td><?= e($student['phone']) ?></td>
                    <td><?= e($student['birth_date']) ?></td>
                    <td><?= (int)$student['course_number'] ?></td>
                    <td>
                        <a href="student_form.php?id=<?= (int)$student['id'] ?>" class="btn btn-blue">Изменить</a>
                        <a href="delete_student.php?id=<?= (int)$student['id'] ?>"
                           class="btn btn-red"
                           onclick="return confirm('Удалить студента?')">Удалить</a>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (count($students) === 0): ?>
                <tr>
                    <td colspan="9">Записей пока нет.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>