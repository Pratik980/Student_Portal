<?php
session_start();
require 'includes/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION['student_id'];

$full_name = $_POST['full_name'];
$phone = $_POST['phone'];
$course = $_POST['course'];

// Handle file upload
if (!empty($_FILES['profile_photo']['name'])) {
    $target_dir = "images/";
    $file_name = uniqid() . "_" . basename($_FILES["profile_photo"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["profile_photo"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("UPDATE students SET full_name=?, phone=?, course=?, profile_photo=? WHERE id=?");
        $stmt->execute([$full_name, $phone, $course, $file_name, $id]);
    }
} else {
    $stmt = $pdo->prepare("UPDATE students SET full_name=?, phone=?, course=? WHERE id=?");
    $stmt->execute([$full_name, $phone, $course, $id]);
}

header("Location: dashboard.php");
exit;
?>
