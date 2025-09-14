<?php
include '../db_connect.php';

$studentsResult = $conn->query("SELECT id, CONCAT(FirstName, ' ', LastName) AS fullname FROM students ORDER BY fullname");
$subjectsResult = $conn->query("SELECT id, subject_name FROM subjects ORDER BY subject_name");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $classId   = intval($_POST['classId'] ?? 0);
    $studentId = intval($_POST['studentId'] ?? 0);
    $subjectId = intval($_POST['subjectId'] ?? 0);
    $grade     = intval($_POST['grade'] ?? null);
    $examDate  = $_POST['examDate'] ?? null;

    if ($studentId && $subjectId && $grade !== null && $examDate) {
        $stmt = $conn->prepare("INSERT INTO grades (classId, studentId, subjectId, graed, examDate) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("iiiis", $classId, $studentId, $subjectId, $grade, $examDate);
      if ($stmt->execute()) {
    $stmt->close();
    // إعادة التوجيه بعد الإضافة لتجنب إعادة الإرسال
    header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
    exit();
} else {
    $message = "❌ خطأ أثناء الإضافة: " . $stmt->error;
    $stmt->close();
}

    } else {
        $message = "⚠️ يرجى تعبئة جميع الحقول.";
    }
}

$gradesResult = $conn->query("
    SELECT g.Id, s.FirstName, s.LastName, sub.subject_name, g.graed, g.examDate 
    FROM grades g
    LEFT JOIN students s ON g.studentId = s.Id
    LEFT JOIN subjects sub ON g.subjectId = sub.Id
    ORDER BY g.examDate DESC
");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>📘 إدارة الدرجات - نظام الإدارة المدرسية</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #6a11cb;
            --secondary: #2575fc;
            --accent: #ff4d4d;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #28a745;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            font-family: 'Tajawal', sans-serif;
            min-height: 100vh;
            font-size: 16px;
        }
        
        .flaming-header {
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            color: white;
            padding: 1.5rem;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 30px rgba(106, 17, 203, 0.3);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .flaming-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
            transform: rotate(30deg);
            animation: flame 8s linear infinite;
        }
        
        @keyframes flame {
            0% { transform: rotate(30deg) translateX(0); }
            100% { transform: rotate(30deg) translateX(50%); }
        }
        
        .flaming-card {
            background: white;
            border-radius: 20px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            overflow: hidden;
            position: relative;
            padding: 1.5rem;
        }
        
        .flaming-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(106, 17, 203, 0.2);
        }
        
        .flaming-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        
        .grade-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.03);
            padding: 1.2rem;
            margin-bottom: 1rem;
        }
        
        .grade-card:hover {
            transform: scale(1.03);
            box-shadow: 0 10px 25px rgba(106, 17, 203, 0.15);
        }
        
        .grade-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
        }
        
        .btn-flaming {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 50px;
            color: white;
            font-weight: bold;
            padding: 12px 30px;
            box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            font-size: 1rem;
            margin-bottom: 10px;
        }
        
        .btn-flaming:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(106, 17, 203, 0.4);
            color: white;
        }
        
        .btn-flaming::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-flaming:hover::before {
            left: 100%;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            font-size: 16px;
            margin-bottom: 10px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.25rem rgba(106, 17, 203, 0.25);
        }
        
        .badge-grade {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            font-weight: bold;
            border-radius: 10px;
            padding: 5px 10px;
            font-size: 0.9rem;
        }
        
        /* Animations */
        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            body {
                font-size: 16px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            h3 {
                font-size: 1.4rem;
            }
            
            .flaming-header {
                padding: 1rem;
                margin-bottom: 1rem;
            }
            
            .container {
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .form-control, .form-select {
                font-size: 16px;
                padding: 12px 15px;
            }
            
            .col-md-6, .col-md-3, .col-md-4, .col-md-6 {
                width: 100%;
                padding-left: 0;
                padding-right: 0;
            }
            
            .btn-flaming {
                width: 100%;
                padding: 14px;
                margin-bottom: 10px;
                font-size: 1.1rem;
            }
            
            .grade-card {
                width: 100%;
                margin-bottom: 15px;
            }
            
            .flaming-card, .grade-card {
                padding: 1.2rem !important;
            }
            
            .flaming-header::before, 
            .btn-flaming::before, 
            .flaming-card::after {
                display: none;
            }
            
            .flaming-card:hover, 
            .grade-card:hover {
                transform: none;
            }
        }

        @media (max-width: 576px) {
            body {
                font-size: 17px;
            }
            
            .flaming-card {
                margin-bottom: 1.5rem;
                padding: 1rem !important;
            }
            
            .form-control, .form-select {
                padding: 10px 12px;
                font-size: 16px;
            }
            
            .btn-flaming {
                padding: 12px;
                font-size: 1rem;
            }
            
            .row.g-3 {
                gap: 15px;
            }
            
            .col-12.col-sm-6.col-md-4.col-lg-3 {
                width: 100%;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="flaming-header animate__animated animate__fadeInDown">
        <div class="container">
            <h1 class="text-center mb-0 animate-float">
                <i class="fas fa-fire me-2"></i> إدارة الدرجات
            </h1>
        </div>
    </div>

    <div class="container mb-5">
        <div class="flaming-card mb-5 animate__animated animate__fadeIn">
            <h3 class="text-center mb-4" style="color: var(--primary);">
                <i class="fas fa-plus-circle me-2"></i> إضافة درجة جديدة
            </h3>

            <?php if (!empty($message)): ?>
                <div class="alert alert-info text-center animate__animated animate__bounceIn">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <form method="POST">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold">الصف</label>
                        <input type="number" class="form-control" name="classId" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">الطالب</label>
                        <select class="form-select" name="studentId" required>
                            <option value="">-- اختر الطالب --</option>
                            <?php while ($student = $studentsResult->fetch_assoc()): ?>
                                <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['fullname']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold">المادة</label>
                        <select class="form-select" name="subjectId" required>
                            <option value="">-- اختر المادة --</option>
                            <?php while ($subject = $subjectsResult->fetch_assoc()): ?>
                                <option value="<?= $subject['id'] ?>"><?= htmlspecialchars($subject['subject_name']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-bold">الدرجة</label>
                        <input type="number" class="form-control" name="grade" min="0" max="100" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-bold">تاريخ الامتحان</label>
                        <input type="date" class="form-control" name="examDate" required>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-flaming">
                        <i class="fas fa-save me-2"></i> حفظ الدرجة
                    </button>
                </div>
            </form>
        </div>

        <h3 class="text-center mb-4" style="color: var(--primary);">
            <i class="fas fa-list-check me-2"></i> الدرجات المسجلة
        </h3>

        <?php if ($gradesResult->num_rows > 0): ?>
            <div class="row">
                <?php while ($grade = $gradesResult->fetch_assoc()): ?>
                    <div class="col-12 mb-4 animate__animated animate__fadeInUp">
                        <div class="grade-card">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold mb-0" style="color: var(--primary);">
                                    <i class="fas fa-user-graduate me-2"></i>
                                    <?= htmlspecialchars($grade['FirstName'] . " " . $grade['LastName']) ?>
                                </h5>
                                <span class="badge-grade">
                                    <?= $grade['graed'] ?>
                                </span>
                            </div>
                            <p class="mb-1">
                                <i class="fas fa-book me-2" style="color: var(--secondary);"></i>
                                <strong>المادة:</strong> <?= ($grade['subject_name']) ?>
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-calendar-day me-2" style="color: var(--accent);"></i>
                                <strong>التاريخ:</strong> <?= $grade['examDate'] ?>
                            </p>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <div class="alert alert-info animate__animated animate__fadeIn">
                    <i class="fas fa-info-circle me-2"></i> لا توجد درجات مسجلة بعد
                </div>
            </div>
        <?php endif; ?>

        <div class="text-center mt-5">
            <a href="javascript:history.back()" class="btn btn-flaming">
                <i class="fas fa-home me-2"></i> العودة إلى الصفحة الرئيسية
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple animations on scroll
        document.addEventListener('DOMContentLoaded', function() {
            // تعطيل بعض التأثيرات على الهواتف لتحسين الأداء
            if (window.innerWidth < 768) {
                document.querySelectorAll('.animate__animated').forEach(el => {
                    el.classList.remove('animate__animated');
                });
            } else {
                const cards = document.querySelectorAll('.grade-card');
                
                cards.forEach((card, index) => {
                    card.style.animationDelay = `${index * 0.1}s`;
                });
            }
            
            // تحسين تجربة الإدخال على الهواتف
            if ('ontouchstart' in window) {
                document.querySelectorAll('input, select').forEach(el => {
                    el.style.fontSize = '16px'; // منع تكبير النص في iOS
                });
            }
        });
    </script>
</body>
</html>