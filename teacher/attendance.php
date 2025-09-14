<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

include '../db_connect.php';

$email = $_SESSION['email'];

// جلب بيانات المعلم
$stmt = $conn->prepare("SELECT Id, FirstName, LastName FROM techers WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    die("المعلم غير موجود");
}

$teacher = $res->fetch_assoc();
$teacherId = $teacher['Id'];
$teacherName = $teacher['FirstName'] . " " . $teacher['LastName'];

// جلب جميع الصفوف التي يدرسها المعلم
$stmt = $conn->prepare("
    SELECT DISTINCT c.Id, c.className
    FROM classes c
    JOIN schoolprogramme sp ON c.Id = sp.classId
    JOIN subjects s ON sp.subjectId = s.Id
    WHERE s.techerid = ?
");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$classResult = $stmt->get_result();

$classes = [];
while ($row = $classResult->fetch_assoc()) {
    $classes[] = $row;
}

// معالجة حفظ الحضور
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['classId'], $_POST['attendanceDate'], $_POST['attendance'])) {
    $classId = intval($_POST['classId']);
    $attendanceDate = $_POST['attendanceDate'];
    $attendanceData = $_POST['attendance']; // مصفوفة studentId => status

    foreach ($attendanceData as $studentId => $status) {
        $studentId = intval($studentId);
        $status = ($status === 'حاضر') ? 'حاضر' : 'غائب';

        // تحقق إذا كان سجل حضور لهذا الطالب لهذا اليوم موجود
        $checkStmt = $conn->prepare("SELECT Id FROM attendance WHERE studentId = ? AND classId = ? AND attendanceDate = ?");
        $checkStmt->bind_param("iis", $studentId, $classId, $attendanceDate);
        $checkStmt->execute();
        $checkRes = $checkStmt->get_result();

        if ($checkRes->num_rows > 0) {
            // تحديث الحضور
            $row = $checkRes->fetch_assoc();
            $updateStmt = $conn->prepare("UPDATE attendance SET status = ? WHERE Id = ?");
            $updateStmt->bind_param("si", $status, $row['Id']);
            $updateStmt->execute();
            $updateStmt->close();
        } else {
            // ادخال سجل جديد
            $insertStmt = $conn->prepare("INSERT INTO attendance (studentId, classId, attendanceDate, status) VALUES (?, ?, ?, ?)");
            $insertStmt->bind_param("iiss", $studentId, $classId, $attendanceDate, $status);
            $insertStmt->execute();
            $insertStmt->close();
        }
        $checkStmt->close();
    }

    $message = "تم حفظ الحضور بنجاح.";
}

// اختيار الصف لتعبئة جدول الطلاب
$selectedClassId = isset($_GET['classId']) ? intval($_GET['classId']) : (count($classes) > 0 ? $classes[0]['Id'] : 0);
$selectedDate = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$students = [];
if ($selectedClassId > 0) {
    $stmt = $conn->prepare("SELECT Id, FirstName, LastName FROM students WHERE classId = ?");
    $stmt->bind_param("i", $selectedClassId);
    $stmt->execute();
    $studentsResult = $stmt->get_result();
    while ($student = $studentsResult->fetch_assoc()) {
        $students[] = $student;
    }
    $stmt->close();
}

// جلب حضور الطلاب لهذا الصف والتاريخ
$attendanceMap = [];
if ($selectedClassId > 0) {
    $stmt = $conn->prepare("SELECT studentId, status FROM attendance WHERE classId = ? AND attendanceDate = ?");
    $stmt->bind_param("is", $selectedClassId, $selectedDate);
    $stmt->execute();
    $attRes = $stmt->get_result();
    while ($row = $attRes->fetch_assoc()) {
        $attendanceMap[$row['studentId']] = $row['status'];
    }
    $stmt->close();
}

?>
 

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الحضور | نظام إدارة المدارس</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary: #059669;
            --accent: #dc2626;
            --dark: #1e293b;
            --light: #f8fafc;
            --gray: #64748b;
            --border-radius: 12px;
            --box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f1f5f9;
            color: var(--dark);
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header-card {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            margin-bottom: 25px;
            box-shadow: var(--box-shadow);
            border-right: 5px solid var(--primary);
        }
        
        .page-title {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .teacher-info {
            color: var(--gray);
            font-size: 1.1rem;
        }
        
        .attendance-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .card-header {
            background-color: var(--primary);
            color: white;
            padding: 15px 25px;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            padding: 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .filter-group label {
            font-weight: 500;
            color: var(--dark);
            white-space: nowrap;
        }
        
        .form-select, .form-date {
            padding: 8px 15px;
            border-radius: var(--border-radius);
            border: 1px solid #cbd5e1;
            font-family: 'Tajawal', sans-serif;
        }
        
        .form-date {
            width: 200px;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        .attendance-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .attendance-table th {
            background-color: #f1f5f9;
            color: var(--dark);
            font-weight: 600;
            padding: 15px;
            text-align: center;
            border-bottom: 2px solid #e2e8f0;
        }
        
        .attendance-table td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .attendance-table tr:last-child td {
            border-bottom: none;
        }
        
        .attendance-table tr:hover td {
            background-color: #f8fafc;
        }
        
        .status-select {
            padding: 8px 12px;
            border-radius: var(--border-radius);
            border: 1px solid #cbd5e1;
            font-family: 'Tajawal', sans-serif;
            font-weight: 500;
            min-width: 100px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .status-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
        }
        
        .btn-save {
            background-color: var(--secondary);
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: var(--border-radius);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 20px;
        }
        
        .btn-save:hover {
            background-color: #047857;
        }
        
        .empty-state {
            padding: 40px 20px;
            text-align: center;
            color: var(--gray);
        }
        
        .empty-state i {
            font-size: 2rem;
            margin-bottom: 15px;
            color: #cbd5e1;
        }
        
        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            padding: 15px;
            border-radius: var(--border-radius);
            margin: 20px;
            border-left: 4px solid var(--secondary);
        }
        
        /* تصميم الجوال */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .header-card {
                padding: 20px;
            }
            
            .filters {
                flex-direction: column;
                align-items: flex-start;
                padding: 15px;
            }
            
            .filter-group {
                width: 100%;
            }
            
            .form-select, .form-date {
                width: 100%;
            }
            
            .attendance-table th, 
            .attendance-table td {
                padding: 10px 8px;
                font-size: 0.9rem;
            }
            
            .status-select {
                min-width: 80px;
                padding: 6px 8px;
            }
        }
        
        @media (max-width: 480px) {
            .page-title {
                font-size: 1.4rem;
            }
            
            .teacher-info {
                font-size: 1rem;
            }
            
            .card-header {
                padding: 12px 15px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-card">
            <h1 class="page-title">
                <i class="fas fa-clipboard-check"></i> تسجيل الحضور
            </h1>
            <p class="teacher-info">المعلم: <?= htmlspecialchars($teacherName) ?></p>
        </div>
        
        <div class="attendance-card">
            <div class="card-header">
                <span><i class="fas fa-filter"></i> فلترة البيانات</span>
            </div>
            
            <form method="get" class="filters">
                <div class="filter-group">
                    <label for="classId">الصف:</label>
                    <select name="classId" id="classId" class="form-select" onchange="this.form.submit()">
                        <?php foreach ($classes as $cls): ?>
                            <option value="<?= $cls['Id'] ?>" <?= ($cls['Id'] == $selectedClassId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cls['className']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="date">التاريخ:</label>
                    <input type="date" name="date" id="date" class="form-date" 
                           value="<?= htmlspecialchars($selectedDate) ?>" onchange="this.form.submit()">
                </div>
            </form>
            
            <?php if (empty($students)): ?>
                <div class="empty-state">
                    <i class="fas fa-user-graduate"></i>
                    <h4>لا يوجد طلاب في هذا الصف</h4>
                    <p>لم يتم تسجيل أي طلاب في الصف المحدد</p>
                </div>
            <?php else: ?>
                <form method="post">
                    <input type="hidden" name="classId" value="<?= $selectedClassId ?>">
                    <input type="hidden" name="attendanceDate" value="<?= htmlspecialchars($selectedDate) ?>">
                    
                    <div class="table-responsive">
                        <table class="attendance-table">
                            <thead>
                                <tr>
                                    <th>اسم الطالب</th>
                                    <th>حالة الحضور</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): 
                                    $studentId = $student['Id'];
                                    $status = isset($attendanceMap[$studentId]) ? $attendanceMap[$studentId] : 'حاضر';
                                ?>
                                    <tr>
                                        <td><?= htmlspecialchars($student['FirstName'] . ' ' . $student['LastName']) ?></td>
                                        <td>
                                            <select name="attendance[<?= $studentId ?>]" class="status-select">
                                                <option value="حاضر" <?= ($status === 'حاضر') ? 'selected' : '' ?>>حاضر</option>
                                                <option value="غائب" <?= ($status === 'غائب') ? 'selected' : '' ?>>غائب</option>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> حفظ الحضور
                    </button>
                </form>
            <?php endif; ?>
            
            <?php if (isset($message)): ?>
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>