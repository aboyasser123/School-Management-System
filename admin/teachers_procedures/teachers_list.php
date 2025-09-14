<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

// جلب المعلمين مع إمكانية البحث
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $where = "WHERE CONCAT(FirstName, ' ', LastName) LIKE '%$search%' 
              OR email LIKE '%$search%' 
              OR phone LIKE '%$search%'";
}

$teachers = $conn->query("SELECT * FROM techers $where ORDER BY id ASC");

// جلب عدد المعلمين الإجمالي
$totalTeachers = $conn->query("SELECT COUNT(*) as total FROM techers")->fetch_assoc()['total'];
$ij=1;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المعلمين | نظام إدارة المدارس</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
    
        :root {
            --primary: #3498db;
            --primary-dark: #2980b9;
            --secondary: #2ecc71;
            --accent: #e74c3c;
            --dark: #2c3e50;
            --light: #f8f9fa;
            --border-radius: 10px;
            --box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
        }
        
        .page-header {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            margin-bottom: 30px;
            box-shadow: var(--box-shadow);
            border-right: 5px solid var(--primary);
        }
        
        .page-title h1 {
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }
        
        .page-title .badge {
            font-size: 1rem;
            font-weight: 500;
        }
        
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin-bottom: 30px;
        }
        
        .card-header {
            background-color: var(--primary);
            color: white;
            font-weight: 600;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 15px 20px;
        }
        
        .table-responsive {
            border-radius: 0 0 var(--border-radius) var(--border-radius);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table th {
            background-color: #f1f5f9;
            color: var(--dark);
            font-weight: 600;
            border-bottom-width: 2px;
            text-align: center;
        }
        
        .table td {
            vertical-align: middle;
            text-align: center;
        }
        
        .teacher-img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #e3f2fd;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-weight: bold;
            margin: 0 auto;
        }
        
        .search-box {
            position: relative;
            max-width: 400px;
        }
        
        .search-box input {
            padding-right: 40px;
            border-radius: 20px;
        }
        
        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }
        
        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }
        
        .badge-primary {
            background-color: var(--primary);
        }
        
        .badge-success {
            background-color: var(--secondary);
        }
        
        .action-btn {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin: 0 3px;
        }
        
        @media (max-width: 768px) {
            .page-header {
                padding: 15px;
            }
            
            .page-title h1 {
                font-size: 1.5rem;
            }
            
            .search-box {
                margin-top: 15px;
            }
        }
        #techerName{
 align-items:start;
 
        }
      
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <div class="page-title">
                        <h1 class="mb-0">
                            <i class="fas fa-chalkboard-teacher me-2"></i>إدارة المعلمين
                        </h1>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-md-end">
                        <div class="search-box flex-grow-1">
                            <form method="GET" action="">
                                <input type="text" name="search" class="form-control" placeholder="بحث عن معلم..." value="<?= htmlspecialchars($search) ?>">
                                <i class="fas fa-search"></i>
                            </form>
                        </div>
                        <a href="add_teacher.php" class="btn btn-primary me-2" style="white-space: nowrap;">
                            <i class="fas fa-plus me-1"></i>إضافة معلم
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-list me-2"></i>قائمة المعلمين
                    <span class="badge bg-secondary ms-2"><?= $totalTeachers ?> معلم</span>
                </div>
                <div>
                    <?php if (!empty($search)): ?>
                        <a href="teachers.php" class="btn btn-sm btn-light">
                            <i class="fas fa-times me-1"></i>إلغاء البحث
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th width="60px">id</th>
                            <th>المعلم</th>
                            <th>معلومات التواصل</th>
                            <th>المواد</th>
                            <th>الصفوف</th>
                            <th>أوامر</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($teachers->num_rows > 0): ?>
                            <?php while ($t = $teachers->fetch_assoc()):
                                $teacherId = $t['Id'];
                                
                                // عدد المواد التي يدرّسها المعلم
                                $subjectsResult = $conn->query("
                                    SELECT COUNT(*) as subject_count 
                                    FROM subjects 
                                    WHERE techerid = $teacherId
                                ");
                                $subjectCount = $subjectsResult->fetch_assoc()['subject_count'];
                                
                                // عدد الصفوف التي يدرّس فيها المعلم عبر المواد وبرنامج المدرسة
                                $classesResult = $conn->query("
                                    SELECT COUNT(DISTINCT schoolprogramme.classId) as class_count
                                    FROM schoolprogramme
                                    JOIN subjects ON schoolprogramme.subjectId = subjects.Id
                                    WHERE subjects.techerid = $teacherId
                                ");
                                $classCount = $classesResult->fetch_assoc()['class_count'];
                                
                                // صورة المعلم (أو الأحرف الأولى من الاسم)
                                $initials = mb_substr($t['FirstName'], 0, 1) . mb_substr($t['LastName'], 0, 1);
                            ?>
                            <tr>
                                <td><?= $ij++;?></td>
                                <td><?= $t['Id'] ?></td>
                                <td id="techerName" >
                                    <div class="d-flex align-items-center">
                                        <div class="teacher-img me-3">
                                            <?= $initials ?>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($t['FirstName'] . ' ' . htmlspecialchars($t['LastName'])) ?></strong>
                                            <div class="text-muted small">
                                                <?= $t['BirthDate'] ?>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><i class="fas fa-envelope me-2 text-primary"></i><?= htmlspecialchars($t['email']) ?></div>
                                    <div><i class="fas fa-phone me-2 text-success"></i><?= htmlspecialchars($t['phone']) ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?= $subjectCount ?></span>
                                </td>
                                <td>
                                    <span class="badge bg-success"><?= $classCount ?></span>
                                </td>
                                <td>
                                    <a href="../../teacher/teacher_details.php $t['Id'] ?>" class="action-btn btn btn-sm btn-primary" title="عرض التفاصيل">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="edit_teacher.php?id=<?= $t['Id'] ?>" class="action-btn btn btn-sm btn-warning" title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete_teacher.php?id=<?= $t['Id'] ?>" class="action-btn btn btn-sm btn-danger" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذا المعلم؟')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="py-3">
                                        <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                                        <h5>لا يوجد معلمون مسجلون</h5>
                                        <?php if (!empty($search)): ?>
                                            <p class="text-muted">لم يتم العثور على معلمين مطابقين للبحث</p>
                                            <a href="teachers.php" class="btn btn-sm btn-primary mt-2">
                                                عرض جميع المعلمين
                                            </a>
                                        <?php else: ?>
                                            <a href="add_teacher.php" class="btn btn-sm btn-primary mt-2">
                                                <i class="fas fa-plus me-1"></i>إضافة معلم جديد
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center">
            <a href="../dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-1"></i> العودة للوحة التحكم
            </a>
            
            <?php if ($teachers->num_rows > 0): ?>
                <div class="text-muted">
                    عرض <strong><?= $teachers->num_rows ?></strong> من أصل <strong><?= $totalTeachers ?></strong> معلم
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // تفعيل أدوات تلميح Bootstrap
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'));
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    </script>
</body>
</html>