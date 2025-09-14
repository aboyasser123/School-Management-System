<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

// جلب بيانات المادة المراد تعديلها
$subject_id = $_GET['id'];
$subject = $conn->query("
    SELECT s.*, CONCAT(t.FirstName, ' ', t.LastName) AS teacher_name 
    FROM subjects s 
    LEFT JOIN techers t ON s.techerid = t.Id 
    WHERE s.Id = $subject_id
")->fetch_assoc();

// جلب جميع المعلمين
$teachers = $conn->query("SELECT Id, CONCAT(FirstName, ' ', LastName) AS full_name FROM techers");

// جلب جميع الصفوف
$classes = $conn->query("SELECT Id, className FROM classes");

// جلب الصفوف المرتبطة بهذه المادة
$subject_classes = $conn->query("
    SELECT classId FROM schoolprogramme WHERE subjectId = $subject_id
");
$assigned_classes = [];
while ($row = $subject_classes->fetch_assoc()) {
    $assigned_classes[] = $row['classId'];
}

// معالجة تحديث البيانات
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $subject_name = $_POST['subject_name'];
    $teacher_id = $_POST['teacher_id'];
    
    // تحديث بيانات المادة
    $conn->query("UPDATE subjects SET subject_name='$subject_name', techerid=$teacher_id WHERE Id=$subject_id");
    
    // تحديث الصفوف المرتبطة
    // أولاً: حذف جميع العلاقات القديمة
    $conn->query("DELETE FROM schoolprogramme WHERE subjectId=$subject_id");
    
    // ثانياً: إضافة العلاقات الجديدة
    if (isset($_POST['classes'])) {
        foreach ($_POST['classes'] as $class_id) {
            $conn->query("INSERT INTO schoolprogramme (subjectId, classId) VALUES ($subject_id, $class_id)");
        }
    }
    
    $_SESSION['message'] = "تم تحديث المادة بنجاح";
    header("Location: subjects_list.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل المادة الدراسية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f4f6f9;
            color: #2b2d42;
            padding: 20px 0;
        }
        .container-main {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .page-header {
            margin: 2rem 0;
            text-align: center;
        }
        .page-title {
            font-weight: 700;
            color: #3a0ca3;
        }
        .card-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .btn-main {
            background: linear-gradient(135deg, #4361ee, #4cc9f0);
            border: none;
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            color: white;
            text-decoration: none;
        }
        .btn-main:hover {
            opacity: 0.9;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="text-center mb-4">✏️ تعديل المادة الدراسية</h1>

    <div class="card shadow-sm p-4">
        <form method="POST">
            <div class="mb-3">
                <label for="subject_name" class="form-label">اسم المادة</label>
                <input type="text" class="form-control" id="subject_name" name="subject_name" 
                       value="<?= htmlspecialchars($subject['subject_name']) ?>" required>
            </div>
            
            <div class="mb-3">
                <label for="teacher_id" class="form-label">المعلم المسؤول</label>
                <select class="form-select" id="teacher_id" name="teacher_id" required>
                    <option value="">اختر المعلم</option>
                    <?php while ($teacher = $teachers->fetch_assoc()): ?>
                        <option value="<?= $teacher['Id'] ?>" 
                            <?= ($teacher['Id'] == $subject['techerid']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($teacher['full_name']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="mb-4">
                <label class="form-label">الصفوف المرتبطة</label>
                <div class="row">
                    <?php while ($class = $classes->fetch_assoc()): ?>
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="classes[]" 
                                       value="<?= $class['Id'] ?>" 
                                       id="class_<?= $class['Id'] ?>"
                                       <?= in_array($class['Id'], $assigned_classes) ? 'checked' : '' ?>>
                                <label class="form-check-label" for="class_<?= $class['Id'] ?>">
                                    <?= htmlspecialchars($class['className']) ?>
                                </label>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="javascript:history.back()" class="btn btn-secondary">رجوع</a>
                <button type="submit" class="btn btn-main">حفظ التعديلات</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>