<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/helpers.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$teacher = [
    'id' => 0,
    'full_name' => '',
    'subject_name' => '',
    'email' => '',
    'phone' => '',
    'experience_years' => '',
    'office_room' => '',
    'photo' => '',
    'bio' => '',
];

if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM teachers WHERE id = ?");
    $stmt->execute([$id]);
    $found = $stmt->fetch();

    if ($found) {
        $teacher = $found;
    }
}

$pageTitle = $id > 0 ? 'Изменить преподавателя' : 'Добавить преподавателя';
require_once __DIR__ . '/header.php';
?>

<section class="form-card">
    <h1><?= $id > 0 ? 'Изменить преподавателя' : 'Добавить преподавателя' ?></h1>

    <form action="save_teacher.php" method="post">
        <input type="hidden" name="id" value="<?= (int)$teacher['id'] ?>">

        <div class="form-grid">
            <div class="form-group">
                <label>ФИО</label>
                <input type="text" name="full_name" required value="<?= e($teacher['full_name']) ?>">
            </div>

            <div class="form-group">
                <label>Предмет</label>
                <input type="text" name="subject_name" required value="<?= e($teacher['subject_name']) ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required value="<?= e($teacher['email']) ?>">
            </div>

            <div class="form-group">
                <label>Телефон</label>
                <input type="text" name="phone" required value="<?= e($teacher['phone']) ?>">
            </div>

            <div class="form-group">
                <label>Стаж (лет)</label>
                <input type="number" name="experience_years" min="0" required value="<?= e((string)$teacher['experience_years']) ?>">
            </div>

            <div class="form-group">
                <label>Кабинет</label>
                <input type="text" name="office_room" required value="<?= e($teacher['office_room']) ?>">
            </div>

            <div class="form-group full">
                <label>Фото (путь к картинке)</label>
                <input type="text" name="photo" value="<?= e($teacher['photo']) ?>" placeholder="Например: images/teacher1.svg">
            </div>

            <div class="form-group full">
                <label>Описание</label>
                <textarea name="bio"><?= e($teacher['bio']) ?></textarea>
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn-green" type="submit">Сохранить</button>
            <a class="btn btn-gray" href="teachers.php">Назад</a>
        </div>
    </form>
</section>

<?php require_once __DIR__ . '/footer.php'; ?>
