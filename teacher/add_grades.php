<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../login.php");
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

// جلب الصفوف التي يدرسها المعلم
$stmt = $conn->prepare("
    SELECT DISTINCT c.Id, c.className
    FROM classes c
    JOIN schoolprogramme sp ON c.Id = sp.classId
    JOIN subjects s ON sp.subjectId = s.Id
    WHERE s.techerid = ?
");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$classesResult = $stmt->get_result();
$classes = [];
while ($row = $classesResult->fetch_assoc()) {
    $classes[] = $row;
}

// الصف المحدد
$selectedClassId = isset($_GET['classId']) ? intval($_GET['classId']) : (count($classes) > 0 ? $classes[0]['Id'] : 0);

// جلب المواد للصف المحدد
$stmt = $conn->prepare("
    SELECT s.Id as subjectId, s.subject_name
    FROM subjects s
    JOIN schoolprogramme sp ON s.Id = sp.subjectId
    WHERE s.techerid = ? AND sp.classId = ?
");
$stmt->bind_param("ii", $teacherId, $selectedClassId);
$stmt->execute();
$subjectResult = $stmt->get_result();
$subjects = [];
while ($row = $subjectResult->fetch_assoc()) {
    $subjects[] = $row;
}

// جلب الطلاب مع علامات سابقة (إن وجدت)
$students = [];
$selectedSubjectId = isset($_POST['subjectId']) ? intval($_POST['subjectId']) : (count($subjects) > 0 ? $subjects[0]['subjectId'] : 0);

if ($selectedClassId > 0 && $selectedSubjectId > 0) {
    $stmt = $conn->prepare("
        SELECT st.Id, st.FirstName, st.LastName, st.phone, st.BirthDate, g.graed
        FROM students st
        LEFT JOIN grades g 
            ON st.Id = g.studentId 
            AND g.classId = ? 
            AND g.subjectId = ?
        WHERE st.classId = ?
    ");
    $stmt->bind_param("iii", $selectedClassId, $selectedSubjectId, $selectedClassId);
    $stmt->execute();
    $studentResult = $stmt->get_result();
    while ($row = $studentResult->fetch_assoc()) {
        $students[] = $row;
    }
}

// معالجة حفظ العلامات
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['grades'], $_POST['classId'], $_POST['subjectId'], $_POST['examDate'])) {
    $classId = intval($_POST['classId']);
    $subjectId = intval($_POST['subjectId']);
    $examDate = $_POST['examDate'];
    $gradesData = $_POST['grades']; // مصفوفة studentId => grade
    $countAdded = 0;

    foreach ($gradesData as $studentId => $grade) {
        if ($grade === '' || $grade === null) {
            continue; // تجاهل الطالب إذا ما دخلتلو علامة
        }
        $studentId = intval($studentId);
        $grade = intval($grade);

        // تحقق إذا كانت العلامة موجودة مسبقاً
        $checkStmt = $conn->prepare("SELECT Id FROM grades WHERE studentId = ? AND classId = ? AND subjectId = ? AND examDate = ?");
        $checkStmt->bind_param("iiis", $studentId, $classId, $subjectId, $examDate);
        $checkStmt->execute();
        $checkRes = $checkStmt->get_result();

        if ($checkRes->num_rows > 0) {
            // تحديث العلامة
            $row = $checkRes->fetch_assoc();
            $updateStmt = $conn->prepare("UPDATE grades SET graed = ? WHERE Id = ?");
            $updateStmt->bind_param("ii", $grade, $row['Id']);
            if ($updateStmt->execute()) $countAdded++;
            $updateStmt->close();
        } else {
            // إضافة علامة جديدة
            $insertStmt = $conn->prepare("INSERT INTO grades (classId, studentId, subjectId, graed, examDate) VALUES (?, ?, ?, ?, ?)");
            $insertStmt->bind_param("iiiis", $classId, $studentId, $subjectId, $grade, $examDate);
            if ($insertStmt->execute()) $countAdded++;
            $insertStmt->close();
        }
        $checkStmt->close();
    }

    $message = "تم حفظ العلامات لعدد $countAdded طالب/طالبة.";
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة العلامات - <?= htmlspecialchars($teacherName) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #6366f1;
            --primary-dark: #4338ca;
            --secondary: #10b981;
            --secondary-light: #34d399;
            --accent: #ef4444;
            --accent-light: #f87171;
            --dark: #1e293b;
            --dark-light: #334155;
            --light: #f8fafc;
            --gray: #64748b;
            --gray-light: #e2e8f0;
            --success: #22c55e;
            --warning: #f59e0b;
            --info: #3b82f6;
            
            --gradient-primary: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            --gradient-secondary: linear-gradient(135deg, var(--secondary) 0%, var(--secondary-light) 100%);
            --gradient-accent: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            --gradient-dark: linear-gradient(135deg, var(--dark) 0%, var(--dark-light) 100%);
            
            --shadow-sm: 0 2px 5px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 5px 15px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.12);
            --shadow-xl: 0 15px 35px rgba(0, 0, 0, 0.15);
            
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            
            --transition: all 0.3s ease;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f1f5f9 0%, #e2e8f0 100%);
            color: var(--dark);
            min-height: 100vh;
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: var(--radius-lg);
            margin-bottom: 25px;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(255, 255, 255, 0.8);
            position: relative;
            overflow: hidden;
        }
        
        header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-primary);
        }
        
        h1 {
            color: var(--primary);
            margin-bottom: 10px;
            font-size: 2.2rem;
            font-weight: 800;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        h1 i {
            font-size: 2rem;
        }
        
        .teacher-info {
            color: var(--gray);
            font-size: 1.2rem;
            margin-bottom: 5px;
        }
        
        .filters {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            padding: 25px;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--dark);
            font-size: 1.1rem;
        }
        
        select, input[type="date"], input[type="number"] {
            width: 100%;
            max-width: 400px;
            padding: 12px 15px;
            font-size: 1rem;
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-light);
            background: white;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }
        
        select:focus, input[type="date"]:focus, input[type="number"]:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        
        .main-form {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            padding: 25px;
            box-shadow: var(--shadow-md);
            border: 1px solid rgba(255, 255, 255, 0.8);
            margin-bottom: 25px;
        }
        
        .total-count {
            background: var(--gradient-primary);
            color: white;
            padding: 12px 20px;
            border-radius: var(--radius-md);
            font-weight: 600;
            margin-bottom: 20px;
            display: inline-block;
            box-shadow: var(--shadow-md);
        }
        
        .table-container {
            overflow-x: auto;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-md);
            margin-bottom: 25px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            min-width: 800px;
        }
        
        th, td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid var(--gray-light);
        }
        
        th {
            background: var(--gradient-primary);
            color: white;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:hover {
            background-color: rgba(79, 70, 229, 0.03);
        }
        
        .grade-input {
            width: 80px;
            text-align: center;
            font-weight: 700;
            border: 2px solid var(--primary-light);
            border-radius: var(--radius-sm);
            padding: 8px;
            transition: var(--transition);
        }
        
        .grade-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
        }
        
        button {
            background: var(--gradient-secondary);
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0 auto;
            box-shadow: var(--shadow-md);
        }
        
        button:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }
        
        .message {
            background: var(--gradient-secondary);
            color: white;
            padding: 15px 20px;
            border-radius: var(--radius-md);
            font-weight: 600;
            text-align: center;
            margin-top: 25px;
            box-shadow: var(--shadow-md);
            animation: fadeIn 0.5s ease;
        }
        
        .no-data {
            text-align: center;
            padding: 40px;
            color: var(--gray);
            background: white;
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-sm);
        }
        
        .no-data i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: var(--gray-light);
        }
        
        .floating-info {
            position: fixed;
            bottom: 25px;
            left: 25px;
            background: white;
            padding: 15px 20px;
            border-radius: 50px;
            box-shadow: var(--shadow-lg);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 100;
            animation: slideInLeft 0.5s ease;
        }
        
        .info-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient-primary);
            color: white;
            font-size: 1rem;
        }
        
        .info-text {
            font-weight: 500;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @media (max-width: 768px) {
            body {
                padding: 15px;
            }
            
            header {
                padding: 20px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .filters, .main-form {
                padding: 20px;
            }
            
            th, td {
                padding: 12px 10px;
                font-size: 0.9rem;
            }
            
            .grade-input {
                width: 70px;
            }
        }
        
        @media (max-width: 480px) {
            header {
                padding: 15px;
            }
            
            h1 {
                font-size: 1.5rem;
            }
            
            .teacher-info {
                font-size: 1rem;
            }
            
            select, input[type="date"], input[type="number"] {
                max-width: 100%;
            }
            
            .floating-info {
                bottom: 15px;
                left: 15px;
                right: 15px;
                padding: 12px 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <h1><i class="fas fa-plus-circle"></i> إضافة العلامات</h1>
            <p class="teacher-info">مرحباً بك أ. <?= htmlspecialchars($teacherName) ?></p>
        </header>

        <form method="get" class="filters">
            <div class="form-group">
                <label for="classId"><i class="fas fa-chalkboard"></i> اختر الصف:</label>
                <select name="classId" id="classId" onchange="this.form.submit()">
                    <?php foreach ($classes as $cls): ?>
                        <option value="<?= $cls['Id'] ?>" <?= ($cls['Id'] == $selectedClassId) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cls['className']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </form>

        <?php if (count($subjects) === 0): ?>
            <div class="no-data">
                <i class="fas fa-book"></i>
                <p>لا توجد مواد لهذا الصف أو لا تدرّس أي مادة فيه.</p>
            </div>
        <?php else: ?>
            <form method="post" class="main-form">
                <input type="hidden" name="classId" value="<?= $selectedClassId ?>" />
                
                <div class="form-group">
                    <label for="subjectId"><i class="fas fa-book"></i> اختر المادة:</label>
                    <select name="subjectId" id="subjectId" required onchange="this.form.submit()">
                        <?php foreach ($subjects as $subject): ?>
                            <option value="<?= $subject['subjectId'] ?>" <?= ($subject['subjectId'] == $selectedSubjectId) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($subject['subject_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="examDate"><i class="far fa-calendar-alt"></i> تاريخ الاختبار:</label>
                    <input type="date" name="examDate" id="examDate" value="<?= date('Y-m-d') ?>" required />
                </div>

                <?php if (empty($students)): ?>
                    <div class="no-data">
                        <i class="fas fa-user-graduate"></i>
                        <p>لا يوجد طلاب في هذا الصف.</p>
                    </div>
                <?php else: ?>
                    <div class="total-count">
                        <i class="fas fa-users"></i> العدد الكلي للطلاب: <?= count($students) ?>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>اسم الطالب</th>
                                    <th>رقم التواصل</th>
                                    <th>تاريخ الميلاد</th>
                                    <th>العلامة</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $i=1; foreach ($students as $student): ?>
                                    <tr>
                                        <td><?= $i++ ?></td>
                                        <td><?= htmlspecialchars($student['FirstName'] . ' ' . $student['LastName']) ?></td>
                                        <td><?= htmlspecialchars($student['phone']) ?></td>
                                        <td><?= htmlspecialchars($student['BirthDate']) ?></td>
                                        <td>
                                            <input 
                                                type="number" 
                                                min="0" max="100" step="1" 
                                                name="grades[<?= $student['Id'] ?>]" 
                                                class="grade-input" 
                                                placeholder="0-100" 
                                                value="<?= htmlspecialchars($student['graed'] ?? '') ?>"
                                            />
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <button type="submit"><i class="fas fa-save"></i> حفظ العلامات</button>
                <?php endif; ?>
            </form>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="message"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>
    </div>
    
    <div class="floating-info">
        <div class="info-icon">
            <i class="fas fa-info"></i>
        </div>
        <div class="info-text">
            أدخل العلامات من 0 إلى 100 ثم انقر على "حفظ العلامات"
        </div>
    </div>

    <script>
        // إضافة تأثيرات تفاعلية للحقول
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input, select');
            
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                    this.parentElement.style.transition = 'transform 0.3s ease';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
            });
            
            // إضافة تأثيرات للجدول
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = 'rgba(79, 70, 229, 0.05)';
                });
                
                row.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = '';
                });
            });
        });
    </script>
</body>
</html>