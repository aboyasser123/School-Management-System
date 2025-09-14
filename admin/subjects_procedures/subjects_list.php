 



<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

// جلب المواد مع المعلم والصفوف من جدول البرنامج المدرسي
$subjects = $conn->query("
    SELECT 
        s.Id,
        s.subject_name,
        CONCAT(t.FirstName, ' ', t.LastName) AS teacher_name,
        GROUP_CONCAT(DISTINCT c.className ORDER BY c.className SEPARATOR '، ') AS classes
    FROM subjects s
    LEFT JOIN techers t ON s.techerid = t.Id
    LEFT JOIN schoolprogramme sp ON s.Id = sp.subjectId
    LEFT JOIN classes c ON sp.classId = c.Id
    GROUP BY s.Id
    ORDER BY s.Id
");

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة المواد الدراسية</title>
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
            max-width: 1200px;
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
        .table thead th {
            background-color: rgba(67, 97, 238, 0.1);
            color: #3a0ca3;
            font-weight: 700;
        }
        .table tbody tr:hover {
            background-color: rgba(67, 97, 238, 0.05);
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
        @media (max-width: 768px) {
            .table th, .table td { font-size: 0.9rem; padding: 0.5rem; }
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-5">
    <h1 class="text-center mb-4">📚 قائمة المواد الدراسية</h1>

    <div class="card shadow-sm p-3">
        <div class="table-responsive">
            <table class="table table-hover text-center align-middle">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>اسم المادة</th>
                        <th>المعلم المسؤول</th>
                        <th>الصفوف</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    while ($subject = $subjects->fetch_assoc()): ?>
                        <tr>
                            <td><?= $counter++ ?></td>
                            <td><?= htmlspecialchars($subject['subject_name']) ?></td>
                            <td><?= $subject['teacher_name'] ?: 'غير معين' ?></td>
                            <td><?= $subject['classes'] ?: 'لا توجد صفوف' ?></td>
                            <td>
                                <a href="edit_subject.php?id=<?= $subject['Id'] ?>" class="btn btn-sm btn-outline-primary">تعديل</a>
                                <a href="delete_subject.php?id=<?= $subject['Id'] ?>" 
                                   onclick="return confirm('هل أنت متأكد من الحذف؟');" 
                                   class="btn btn-sm btn-outline-danger">حذف</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mt-3">
        <a href="javascript:history.back()" class="btn btn-secondary me-2">لوحة التحكم</a>
        <a href="add_subject.php" class="btn btn-success">➕ إضافة مادة</a>
    </div>
</div>
</body>
</html>