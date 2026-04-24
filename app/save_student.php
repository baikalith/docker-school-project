<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

$full_name = trim($_POST['full_name'] ?? '');
$group_name = trim($_POST['group_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$birth_date = trim($_POST['birth_date'] ?? '');
$course_number = (int)($_POST['course_number'] ?? 1);
$photo = trim($_POST['photo'] ?? '');
$notes = trim($_POST['notes'] ?? '');

if ($full_name === '' || $group_name === '' || $email === '' || $phone === '' || $birth_date === '') {
    exit('Заполнены не все обязательные поля.');
}

if ($id > 0) {
    $stmt = $pdo->prepare("
        UPDATE students
        SET full_name = ?, group_name = ?, email = ?, phone = ?, birth_date = ?, course_number = ?, photo = ?, notes = ?
        WHERE id = ?
    ");
    $stmt->execute([$full_name, $group_name, $email, $phone, $birth_date, $course_number, $photo, $notes, $id]);
} else {
    $stmt = $pdo->prepare("
        INSERT INTO students (full_name, group_name, email, phone, birth_date, course_number, photo, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$full_name, $group_name, $email, $phone, $birth_date, $course_number, $photo, $notes]);
}

header('Location: students.php');
exit;
