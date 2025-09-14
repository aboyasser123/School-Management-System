

<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';
$message = "";

// رسائل التنبيه عند الحذف أو الخطأ
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case 'deleted':
            $message = '<div class="alert alert-success text-center">✅ تم حذف الحصة بنجاح!</div>';
            break;
        case 'error':
            $message = '<div class="alert alert-danger text-center">❌ حدث خطأ أثناء حذف الحصة.</div>';
            break;
        case 'invalid':
            $message = '<div class="alert alert-warning text-center">⚠️ معرف الحصة غير صالح.</div>';
            break;
    }
}

// 1️⃣ إذا ضغطنا على زر تعديل
$editRow = null;
if (isset($_GET['edit_id'])) {
    $id = intval($_GET['edit_id']);
    $stmt = $conn->prepare("
        SELECT sp.id AS sp_id, sp.*, s.Id as subjectId
        FROM schoolprogramme sp
        LEFT JOIN subjects s ON sp.subjectId = s.Id
        WHERE sp.id = ?
    ");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $editRow = $stmt->get_result()->fetch_assoc();
}

// 2️⃣ إذا حفظنا التعديلات
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $day = $_POST['day'];
    $period = $_POST['period_number'];
    $subject = $_POST['subjectId'];
    $start = $_POST['start_time'];
    $end = $_POST['end_time'];

    $stmt = $conn->prepare("UPDATE schoolprogramme 
                            SET day=?, period_number=?, subjectId=?, start_time=?, end_time=? 
                            WHERE id=?");
    $stmt->bind_param("siissi", $day, $period, $subject, $start, $end, $id);

    if ($stmt->execute()) {
        $message = '<div class="alert alert-success text-center">✅ تم تحديث الحصة بنجاح!</div>';
        $editRow = null; // إخفاء الفورم بعد التحديث
    } else {
        $message = '<div class="alert alert-danger text-center">❌ حدث خطأ أثناء التحديث.</div>';
    }
}

// 3️⃣ جلب جميع الحصص
$sql = "
SELECT sp.id AS sp_id, sp.day, sp.period_number, sp.start_time, sp.end_time,
       s.subject_name, s.Id AS subjectId,
       t.FirstName, t.LastName
FROM schoolprogramme sp
LEFT JOIN subjects s ON sp.subjectId = s.Id
LEFT JOIN techers t ON s.techerid = t.Id
ORDER BY sp.day, sp.period_number
";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>تعديل الجدول المدرسي</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<style>
    body { background-color: #f8f9fa; }
    .table td, .table th { vertical-align: middle; }
</style>
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="text-center mb-4 text-primary">✏️ تعديل الجدول المدرسي</h3>

    <?= $message ?>

    <table class="table table-bordered table-striped text-center bg-white shadow">
        <thead class="table-primary">
            <tr>
                <th>اليوم</th>
                <th>الحصة</th>
                <th>المادة</th>
                <th>المعلم</th>
                <th>الوقت</th>
                <th>إجراءات</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['day']) ?></td>
                    <td><?= htmlspecialchars($row['period_number']) ?></td>
                    <td><?= htmlspecialchars($row['subject_name'] ?? 'غير محددة') ?></td>
                    <td><?= htmlspecialchars(trim($row['FirstName']." ".$row['LastName']) ?: 'غير محدد') ?></td>
                    <td><?= htmlspecialchars($row['start_time']." - ".$row['end_time']) ?></td>
                    <td>
                        <a href="?edit_id=<?= $row['sp_id'] ?>" class="btn btn-sm btn-warning">تعديل</a>
                        <a href="delete.php?id=<?= $row['sp_id'] ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('هل أنت متأكد من حذف هذه الحصة؟')">حذف</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <?php if($editRow): ?>
        <hr>
        <h4 class="text-center text-success mb-3">تعديل الحصة</h4>
        <form method="POST" class="bg-white p-4 shadow rounded">
            <input type="hidden" name="id" value="<?= $editRow['sp_id'] ?>">

            <div class="mb-3">
                <label>اليوم</label>
                <input type="text" name="day" class="form-control" value="<?= htmlspecialchars($editRow['day']) ?>" required>
            </div>

            <div class="mb-3">
                <label>رقم الحصة</label>
                <input type="number" name="period_number" class="form-control" value="<?= $editRow['period_number'] ?>" required>
            </div>

            <div class="mb-3">
                <label>المادة (اكتب ID للمادة مؤقتًا)</label>
                <input type="number" name="subjectId" class="form-control" value="<?= $editRow['subjectId'] ?? '' ?>" required>
            </div>

            <div class="mb-3">
                <label>وقت البداية</label>
                <input type="time" name="start_time" class="form-control" value="<?= $editRow['start_time'] ?>" required>
            </div>

            <div class="mb-3">
                <label>وقت النهاية</label>
                <input type="time" name="end_time" class="form-control" value="<?= $editRow['end_time'] ?>" required>
            </div>

            <button type="submit" name="update" class="btn btn-success">💾 حفظ التغييرات</button>
            <a href="edit_schedule.php" class="btn btn-secondary">إلغاء</a>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
