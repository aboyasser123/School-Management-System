<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

// التأكد من وجود معرف المادة
if (!isset($_GET['id'])) {
    $_SESSION['error'] = "لم يتم تحديد المادة";
    header("Location: subjects_list.php");
    exit();
}

$subject_id = $_GET['id'];

// التحقق من وجود المادة
$subject = $conn->query("SELECT * FROM subjects WHERE Id = $subject_id");
if ($subject->num_rows == 0) {
    $_SESSION['error'] = "المادة غير موجودة";
    header("Location: subjects_list.php");
    exit();
}

// حذف المادة والبيانات المرتبطة بها
try {
    // بدء عملية التحويل لضمان تكامل البيانات
    $conn->begin_transaction();
    
    // حذف العلاقات في جدول البرنامج المدرسي
    $conn->query("DELETE FROM schoolprogramme WHERE subjectId = $subject_id");
    
    // حذف المادة
    $conn->query("DELETE FROM subjects WHERE Id = $subject_id");
    
    // تأكيد العملية
    $conn->commit();
    
    $_SESSION['message'] = "تم حذف المادة بنجاح";
} catch (Exception $e) {
    // التراجع عن العملية في حالة حدوث خطأ
    $conn->rollback();
    $_SESSION['error'] = "حدث خطأ أثناء الحذف: " . $e->getMessage();
}

header("Location: subjects_list.php");
exit();
?>