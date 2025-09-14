<?php
include '../db_connect.php';

$message = "";
$message_type = "";

// تنفيذ الحذف
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['student_id'])) {
    $student_id = intval($_POST['student_id']);
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    if ($stmt->execute()) {
        $message = "تم حذف الطالب بنجاح";
        $message_type = "success";
    } else {
        $message = "حدث خطأ أثناء حذف الطالب";
        $message_type = "danger";
    }
    $stmt->close();
}

// جلب الطلاب
$sql = "SELECT id, FirstName, LastName, BirthDate, gender FROM students ORDER BY id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطلاب - حذف</title>

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Font - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4361ee;
            --danger-color: #e63946;
            --success-color: #2a9d8f;
            --warning-color: #f4a261;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            padding: 20px;
            background-image: 
                radial-gradient(at 80% 0%, hsla(189, 100%, 56%, 0.05) 0px, transparent 50%),
                radial-gradient(at 0% 50%, hsla(355, 100%, 93%, 0.05) 0px, transparent 50%);
        }
        
        .container {
            max-width: 1000px;
            animation: fadeIn 0.6s ease-out;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #3f37c9 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: var(--card-shadow);
        }
        
        .page-title {
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            overflow: hidden;
            padding: 0;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background: linear-gradient(135deg, var(--primary-color) 0%, #3f37c9 100%);
            color: white;
        }
        
        .table th {
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .gender-male {
            color: var(--primary-color);
            background-color: rgba(67, 97, 238, 0.1);
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
        }
        
        .gender-female {
            color: #e63946;
            background-color: rgba(230, 57, 70, 0.1);
            padding: 3px 10px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
        }
        
        .btn-delete {
            background: var(--danger-color);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 8px 15px;
            font-weight: 600;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 10px rgba(230, 57, 70, 0.3);
        }
        
        .btn-delete:hover {
            background: #c1121f;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(230, 57, 70, 0.4);
        }
        
        .btn-back {
            background: var(--success-color);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 25px;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 10px rgba(42, 157, 143, 0.3);
            margin-top: 20px;
        }
        
        .btn-back:hover {
            background: #1a7a6d;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(42, 157, 143, 0.4);
            color: white;
        }
        
        .empty-state {
            padding: 40px;
            text-align: center;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            color: #dee2e6;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        @media (max-width: 768px) {
            .container {
                padding: 0;
            }
            
            .table-responsive {
                border-radius: 0;
            }
            
            .page-header {
                border-radius: 0;
                margin-bottom: 1rem;
            }
        }
        .table td {
    text-align: center;
}
      
    </style>
</head>
<body>

<div class="container">
    <div class="page-header">
        <h1 class="page-title">
            <i class="fas fa-users-slash"></i>
            إدارة حذف الطلاب
        </h1>
    </div>

    <?php if (!empty($message)): ?>
        <div class="alert alert-<?= $message_type ?> alert-dismissible fade show text-center" role="alert">
            <i class="fas <?= $message_type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' ?> me-2"></i>
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="80">#</th>
                        <th width ="120">الاسم الأول</th>
                        <th width="120">الاسم الأخير</th>
                        <th width="120">الجنس</th>
                        <th width="120">تاريخ الميلاد</th>
                        <th width="120">الإجراء</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($student = $result->fetch_assoc()): ?>
                            <tr>
                                <td width ="80" class="text-center fw-bold"><?= htmlspecialchars($student['id']) ?></td>
                                <td width ="120" class ='t1'><?= htmlspecialchars($student['FirstName']) ?></td>
                                <td width ="120" class ='t2'><?= htmlspecialchars($student['LastName']) ?></td>
                                <td width ="120"class="text-center">
                                    <span class="<?= $student['gender'] === 'ذكر' ? 'gender-male' : 'gender-female' ?>">
                                        <i class="fas <?= $student['gender'] === 'ذكر' ? 'fa-mars' : 'fa-venus' ?> me-1"></i>
                                        <?= htmlspecialchars($student['gender']) ?>
                                    </span>
                                </td>
                                <td width ="120" class="text-center"><?= htmlspecialchars($student['BirthDate']) ?></td>
                                <td width ="120" class="text-center">
                                    <form method="POST" onsubmit="return confirmDelete()">
                                        <input type="hidden" name="student_id" value="<?= $student['id'] ?>">
                                        <button type="submit" class="btn btn-delete">
                                            <i class="fas fa-trash-alt"></i>
                                            حذف
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <i class="fas fa-user-slash"></i>
                                    <h5>لا يوجد طلاب مسجلين</h5>
                                    <p class="text-muted">لم يتم إضافة أي طلاب إلى النظام بعد</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center">
        <a href="javascript:history.back()" class="btn btn-back">
            <i class="fas fa-arrow-left"></i>
            العودة للقائمة الرئيسية
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function confirmDelete() {
    return confirm('هل أنت متأكد من أنك تريد حذف هذا الطالب؟ هذا الإجراء لا يمكن التراجع عنه.');
}

// إضافة تأثير عند حذف طالب
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function(e) {
        const button = this.querySelector('button[type="submit"]');
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحذف...';
    });
});
</script>

</body>
</html>

<?php $conn->close(); ?>