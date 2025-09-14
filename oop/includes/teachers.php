<?php
// ملف: teachers.php

require_once 'models/TeacherModel.php';
$teacherModel = new TeacherModel();
$teachers = $teacherModel->getAll();
?>

<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة الأساتذة</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f5f5f5; }
        h1 { color: #333; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; }
        th, td { padding: 12px; text-align: right; border-bottom: 1px solid #ddd; }
        th { background-color: #4CAF50; color: white; }
        tr:hover { background-color: #f2f2f2; }
        .btn { padding: 6px 12px; text-decoration: none; border-radius: 4px; }
        .btn-primary { background-color: #007bff; color: white; }
        .btn-success { background-color: #28a745; color: white; }
        .btn-danger { background-color: #dc3545; color: white; }
        .actions { display: flex; gap: 5px; }
    </style>
</head>
<body>
    <h1>قائمة الأساتذة</h1>
    
    <a href="add_teacher.php" class="btn btn-success">إضافة أستاذ جديد</a>
    
    <table>
        <tr>
            <th>الاسم</th>
            <th>التخصص</th>
            <th>البريد الإلكتروني</th>
            <th>الهاتف</th>
            <th>الإجراءات</th>
        </tr>
        <?php if ($teachers->num_rows > 0): ?>
            <?php while($teacher = $teachers->fetch_assoc()): ?>
            <tr>
                <td><?php echo $teacher['FirstName']; ?></td>
                <td><?php echo $teacher['BirthDate']; ?></td>
                <td><?php echo $teacher['email']; ?></td>
                <td><?php echo $teacher['phone']; ?></td>
                <td class="actions">
                    <a href="edit_teacher.php?id=<?php echo $teacher['email']; ?>" class="btn btn-primary">تعديل</a>
                    <a href="delete_teacher.php?id=<?php echo $teacher['email']; ?>" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align: center;">لا توجد بيانات</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>