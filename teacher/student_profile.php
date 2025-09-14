<?php
session_start();

if (!isset($_SESSION['email']) || !in_array($_SESSION['role'], ['teacher', 'admin'])) {
    header("Location: ../index.php");
    exit();
}

include '../db_connect.php';

if (!isset($_GET['id'])) {
    die("لم يتم تحديد الطالب.");
}

$studentId = intval($_GET['id']);

// جلب بيانات الطالب
$stmt = $conn->prepare("
    SELECT st.Id, st.FirstName, st.LastName, st.email, st.phone, st.BirthDate, c.className
    FROM students st
    LEFT JOIN classes c ON st.classId = c.Id
    WHERE st.Id = ?
");
$stmt->bind_param("i", $studentId);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("الطالب غير موجود.");
}

$student = $res->fetch_assoc();
$stmt->close();

// جلب العلامات فقط إذا كان المستخدم معلم
$grades = [];
if ($_SESSION['role'] === 'teacher') {
    $stmt2 = $conn->prepare("
        SELECT s.subject_name, g.graed, g.examDate
        FROM grades g
        JOIN subjects s ON g.subjectId = s.Id
        WHERE g.studentId = ?
        ORDER BY g.examDate DESC
    ");
    $stmt2->bind_param("i", $studentId);
    $stmt2->execute();
    $gradesRes = $stmt2->get_result();
    $grades = $gradesRes->fetch_all(MYSQLI_ASSOC);
    $stmt2->close();
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>ملف الطالب - <?= htmlspecialchars($student['FirstName'].' '.$student['LastName']) ?></title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right, #eef2f3, #dfe9f3);
        margin: 0;
        padding: 0;
        color: #333;
    }
    .container {
        max-width: 900px;
        margin: 50px auto;
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .profile-header {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
        border-bottom: 2px solid #f0f0f0;
        padding-bottom: 20px;
    }
    .profile-header img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        margin-left: 20px;
        border: 3px solid #3498db;
    }
    .profile-info h2 {
        margin: 0;
        font-size: 28px;
        color: #2c3e50;
    }
    .profile-info p {
        margin: 6px 0;
        color: #555;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 25px;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }
    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #eee;
    }
    th {
        background: #3498db;
        color: white;
        font-weight: 600;
    }
    tr:hover td {
        background: #f8faff;
    }
    .no-data {
        text-align: center;
        margin-top: 20px;
        color: #888;
    }
    .back-btn {
        display: inline-block;
        margin-top: 20px;
        background: #2ecc71;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: bold;
        transition: background 0.3s;
    }
    .back-btn:hover {
        background: #27ae60;
    }
</style>
</head>
<body>

<div class="container">

    <div class="profile-header">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" alt="Student Avatar">
        <div class="profile-info">
            <h2><?= htmlspecialchars($student['FirstName'].' '.$student['LastName']) ?></h2>
            <p>📧 <?= htmlspecialchars($student['email']) ?></p>
            <p>📞 <?= htmlspecialchars($student['phone']) ?></p>
            <p>🎓 الصف: <?= htmlspecialchars($student['className'] ?? 'غير محدد') ?></p>
            <p>🎂 تاريخ الميلاد: <?= htmlspecialchars($student['BirthDate']) ?></p>
        </div>
    </div>

    <?php if ($_SESSION['role'] === 'teacher'): ?>
        <h3>📑 جدول العلامات</h3>
        <?php if (empty($grades)): ?>
            <p class="no-data">لا توجد علامات مسجلة لهذا الطالب.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>المادة</th>
                        <th>العلامة</th>
                        <th>تاريخ الامتحان</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($grades as $grade): ?>
                        <tr>
                            <td><?= htmlspecialchars($grade['subject_name']) ?></td>
                            <td><?= htmlspecialchars($grade['graed']) ?></td>
                            <td><?= htmlspecialchars($grade['examDate']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>

    <a href="javascript:history.back()" class="back-btn">⬅ رجوع للطلاب</a>

</div>

</body>
</html>
