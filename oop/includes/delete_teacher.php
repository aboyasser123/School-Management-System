<?php
// ملف: delete_teacher.php

require_once 'models/TeacherModel.php';
$teacherModel = new TeacherModel();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    if ($teacherModel->delete($id)) {
        $message = "تم الحذف بنجاح";
    } else {
        $message = "حدث خطأ أثناء الحذف";
    }
    
    header("Location: teachers.php?message=" . urlencode($message));
    exit();
} else {
    header("Location: teachers.php");
    exit();
}
?>