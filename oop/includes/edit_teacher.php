<?php
// ملف: edit_teacher.php

require_once 'models/TeacherModel.php';
$teacherModel = new TeacherModel();

if (!isset($_GET['id'])) {
    header("Location: teachers.php");
    exit();
}

$id = $_GET['id'];
$teacher = $teacherModel->getById($id)->fetch_assoc();

if (!$teacher) {
    header("Location: teachers.php");
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name' => $_POST['name'],
        'subject' => $_POST['subject'],
        'email' => $_POST['email'],
        'phone' => $_POST['phone']
    ];
    
    if ($teacherModel->update($id, $data)) {
        $message = "تم تعديل البيانات بنجاح";
        header("Location: teachers.php?message=" . urlencode($message));
        exit();
    } else {
        $message = "حدث خطأ أثناء التعديل";
    }
}
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تعديل بيانات الأستاذ</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
        h1 { color: #333; text-align: center; }
        form { max-width: 500px; margin: 0 auto; background: white; padding: 20px; border-radius: 5px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; }
        input[type="text"], input[type="email"] { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background-color: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; }
        .btn-back { background-color: #6c757d; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 15px; }
    </style>
</head>
<body>
    <a href="teachers.php" class="btn-back">العودة إلى القائمة</a>
    <h1>تعديل بيانات الأستاذ</h1>
    
    <?php if ($message): ?>
        <p style="color: red;"><?php echo $message; ?></p>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label for="name">الاسم:</label>
            <input type="text" id="name" name="name" value="<?php echo $teacher['name']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="subject">التخصص:</label>
            <input type="text" id="subject" name="subject" value="<?php echo $teacher['subject']; ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email">البريد الإلكتروني:</label>
            <input type="email" id="email" name="email" value="<?php echo $teacher['email']; ?>">
        </div>
        
        <div class="form-group">
            <label for="phone">الهاتف:</label>
            <input type="text" id="phone" name="phone" value="<?php echo $teacher['phone']; ?>">
        </div>
        
        <button type="submit">تحديث</button>
    </form>
</body>
</html>