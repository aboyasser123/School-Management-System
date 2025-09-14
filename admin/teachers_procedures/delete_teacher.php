<?php
session_start();

// السماح فقط للمدير
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

if (!isset($_GET['id'])) {
    die("معرف المعلم غير موجود.");
}

$teacherId = intval($_GET['id']);

// تحقق إذا المعلم موجود
$stmt = $conn->prepare("SELECT * FROM techers WHERE Id = ?");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    die("المعلم غير موجود.");
}
$stmt->close();

// تنفيذ الحذف
$stmt = $conn->prepare("DELETE FROM techers WHERE Id = ?");
$stmt->bind_param("i", $teacherId);

if ($stmt->execute()) {
    header("Location: teachers_list.php?msg=deleted");
    exit();
} else {
    die("حدث خطأ أثناء الحذف.");
}
