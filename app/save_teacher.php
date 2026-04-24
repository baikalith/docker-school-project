<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

$full_name = trim($_POST['full_name'] ?? '');
$subject_name = trim($_POST['subject_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$experience_years = (int)($_POST['experience_years'] ?? 0);
$office_room = trim($_POST['office_room'] ?? '');
$photo = trim($_POST['photo'] ?? '');
$bio = trim($_POST['bio'] ?? '');

if ($full_name === '' || $subject_name === '' || $email === '' || $phone === '' || $office_room === '') {
    exit('Заполнены не все обязательные поля.');
}

if ($id > 0) {
    $stmt = $pdo->prepare("
        UPDATE teachers
        SET full_name = ?, subject_name = ?, email = ?, phone = ?, experience_years = ?, office_room = ?, photo = ?, bio = ?
        WHERE id = ?
    ");
    $stmt->execute([$full_name, $subject_name, $email, $phone, $experience_years, $office_room, $photo, $bio, $id]);
} else {
    $stmt = $pdo->prepare("
        INSERT INTO teachers (full_name, subject_name, email, phone, experience_years, office_room, photo, bio)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$full_name, $subject_name, $email, $phone, $experience_years, $office_room, $photo, $bio]);
}

header('Location: teachers.php');
exit;
