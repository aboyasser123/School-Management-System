<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

// أيام الأسبوع (رقم => اسم)
$days = [
    1 => 'الأحد',
    2 => 'الإثنين',
    3 => 'الثلاثاء',
    4 => 'الأربعاء',
    5 => 'الخميس',
];

// عدد الحصص
$periodsCount = 5;

// جلب المواد
$subjectsResult = $conn->query("SELECT Id, subject_name FROM subjects ORDER BY id ASC");
$subjects = [];
while ($row = $subjectsResult->fetch_assoc()) {
    $subjects[$row['Id']] = $row['subject_name'];
}

// جلب المدرسين
$teachersResult = $conn->query("SELECT Id, FirstName, LastName FROM techers ORDER BY id desc");
$teachers = [];
while ($row = $teachersResult->fetch_assoc()) {
    $teachers[$row['Id']] = $row['FirstName'] . ' ' . $row['LastName'];
}

// جلب الصفوف
$classesResult = $conn->query("SELECT Id, className FROM classes ORDER BY id ASC");
$classes = [];
while ($row = $classesResult->fetch_assoc()) {
    $classes[$row['Id']] = $row['className'];
}

// عملية حفظ البيانات عند الإرسال
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $day = intval($_POST['day'] ?? 0);
    $period_number = intval($_POST['period_number'] ?? 0);
    $subjectId = intval($_POST['subjectId'] ?? 0);
    $classId = intval($_POST['classId'] ?? 0);
    $start_time = $_POST['start_time'] ?? null;
    $end_time = $_POST['end_time'] ?? null;

    // تحقق من صحة البيانات الأساسية
    if (!isset($days[$day])) {
        $errors[] = "اليوم غير صالح.";
    }
    if ($period_number < 1 || $period_number > $periodsCount) {
        $errors[] = "رقم الحصة غير صالح.";
    }
    if (!array_key_exists($subjectId, $subjects)) {
        $errors[] = "المادة غير موجودة.";
    }
    if (!array_key_exists($classId, $classes)) {
        $errors[] = "الصف غير موجود.";
    }
    if (!$start_time || !$end_time) {
        $errors[] = "يجب إدخال وقت البداية والنهاية.";
    }

    // جلب المعلم من المادة (حسب التصميم السابق)
    $teacherId = null;
    $subjectQuery = $conn->prepare("SELECT techerid FROM subjects WHERE Id = ?");
    $subjectQuery->bind_param('i', $subjectId);
    $subjectQuery->execute();
    $res = $subjectQuery->get_result();
    if ($subjRow = $res->fetch_assoc()) {
        $teacherId = $subjRow['techerid'];
    } else {
        $errors[] = "تعذر جلب معلومات المعلم للمادة.";
    }

    // تحقق من تعارض الحصص لنفس اليوم، الحصة، والصف
    $checkStmt = $conn->prepare("SELECT * FROM schoolprogramme WHERE day = ? AND period_number = ? AND classId = ?");
    $checkStmt->bind_param('iii', $day, $period_number, $classId);
    $checkStmt->execute();
    $checkRes = $checkStmt->get_result();
    if ($checkRes->num_rows > 0) {
        $errors[] = "هذه الحصة محجوزة مسبقاً في نفس اليوم والصف.";
    }

    if (empty($errors)) {
        // إدخال البيانات (بإضافة classId و teacherId)
        $insertStmt = $conn->prepare("INSERT INTO schoolprogramme (day, period_number, subjectId, classId, start_time, end_time) VALUES (?, ?, ?, ?, ?, ?)");
        $insertStmt->bind_param('iiiiss', $day, $period_number, $subjectId, $classId, $start_time, $end_time);

        if ($insertStmt->execute()) {
            $success = true;
        } else {
            $errors[] = "فشل في حفظ البيانات: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8" />
<title>إضافة حصة إلى الجدول</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet" />
<style>
    body {
        background: #f8f9fa;
    }
    .form-container {
        max-width: 600px;
        margin: 40px auto;
        background: #fff;
        padding: 30px 40px;
        border-radius: 12px;
        box-shadow: 0 6px 15px rgb(0 0 0 / 0.1);
    }
    .btn-primary {
        background: linear-gradient(135deg, #4e73df, #224abe);
        border: none;
    }
    .btn-primary:hover {
        background: linear-gradient(135deg, #224abe, #4e73df);
    }
</style>
</head>
<body>
<div class="form-container shadow-sm">

    <h3 class="mb-4 text-center">إضافة حصة جديدة للجدول</h3>

    <?php if ($success): ?>
        <div class="alert alert-success text-center">تم حفظ الحصة بنجاح!</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= htmlspecialchars($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" novalidate>
        <div class="mb-3">
            <label for="day" class="form-label">اليوم</label>
            <select name="day" id="day" class="form-select" required>
                <option value="">اختر اليوم</option>
                <?php foreach ($days as $num => $name): ?>
                    <option value="<?= $num ?>" <?= (isset($_POST['day']) && $_POST['day'] == $num) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="period_number" class="form-label">رقم الحصة</label>
            <select name="period_number" id="period_number" class="form-select" required>
                <option value="">اختر الحصة</option>
                <?php for ($i=1; $i <= $periodsCount; $i++): ?>
                    <option value="<?= $i ?>" <?= (isset($_POST['period_number']) && $_POST['period_number'] == $i) ? 'selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="subjectId" class="form-label">المادة</label>
            <select name="subjectId" id="subjectId" class="form-select" required>
                <option value="">اختر المادة</option>
                <?php foreach ($subjects as $id => $name): ?>
                    <option value="<?= $id ?>" <?= (isset($_POST['subjectId']) && $_POST['subjectId'] == $id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="classId" class="form-label">الصف</label>
            <select name="classId" id="classId" class="form-select" required>
                <option value="">اختر الصف</option>
                <?php foreach ($classes as $id => $name): ?>
                    <option value="<?= $id ?>" <?= (isset($_POST['classId']) && $_POST['classId'] == $id) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="start_time" class="form-label">وقت البداية</label>
                <input type="time" id="start_time" name="start_time" class="form-control" required value="<?= htmlspecialchars($_POST['start_time'] ?? '') ?>" />
            </div>
            <div class="col-md-6">
                <label for="end_time" class="form-label">وقت النهاية</label>
                <input type="time" id="end_time" name="end_time" class="form-control" required value="<?= htmlspecialchars($_POST['end_time'] ?? '') ?>" />
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100">حفظ الحصة</button>
        <a href="javascript:history.back()" class="btn btn-primary w-100"> رجوع </a>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
