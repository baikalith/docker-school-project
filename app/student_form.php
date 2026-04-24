<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$student = [
    'id' => 0,
    'full_name' => '',
    'group_name' => '',
    'email' => '',
    'phone' => '',
    'birth_date' => '',
    'course_number' => '',
    'photo' => '',
    'notes' => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();

    if ($found) {
        $student = $found;
    }
}

$pageTitle = $id > 0 ? 'Изменить студента' : 'Добавить студента';
require_once __DIR__ . '/header.php';
?>

<section class="form-card">
    <h1><?= $id > 0 ? 'Изменить студента' : 'Добавить студента' ?></h1>

    <form action="save_student.php" method="post">
        <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>ФИО</label>
                <input type="text" name="full_name" required value="<?= e($student['full_name']) ?>">
            </div>

            <div class="form-group">
                <label>Группа</label>
                <input type="text" name="group_name" required value="<?= e($student['group_name']) ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?= e($student['email']) ?>">
            </div>

            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone" required value="<?= e($student['phone']) ?>">
            </div>

            <div class="form-group">
                <label>Дата рождения</label>
                <input type="date" name="birth_date" required value="<?= e($student['birth_date']) ?>">
            </div>

            <div class="form-group">
                <label>Курс</label>
                <input type="number" name="course_number" min="1" required value="<?= e((string)$student['course_number']) ?>">
            </div>

            <div class="form-group full">
                <label>Фото (путь к картинке)</label>
                <input type="text" name="photo" value="<?= e($student['photo']) ?>" placeholder="Например: images/student1.svg">
            </div>

            <div class="form-group full">
                <label>Примечание</label>
                <textarea name="notes"><?= e($student['notes']) ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-green" type="submit">Сохранить</button>
            <a class="btn btn-gray" href="students.php">Назад</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
