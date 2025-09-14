<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);  // تأمين البيانات ضد الحقن

    // التحقق من أن الحصة موجودة
    $check = $conn->prepare("SELECT id FROM schoolprogramme WHERE id = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // تنفيذ عملية الحذف
        $stmt = $conn->prepare("DELETE FROM schoolprogramme WHERE id = ?");
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            header("Location: edit_schedule.php?msg=deleted");
            exit();
        } else {
            header("Location: edit_schedule.php?msg=error");
            exit();
        }
    } else {
        header("Location: edit_schedule.php?msg=invalid");
        exit();
    }
} else {
    header("Location: edit_schedule.php");
    exit();
}




