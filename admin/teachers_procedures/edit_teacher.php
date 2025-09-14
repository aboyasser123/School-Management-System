<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

if (!isset($_GET['id'])) {
    die("لم يتم تحديد المعلم.");
}

$teacherId = intval($_GET['id']);

// جلب بيانات المعلم
$stmt = $conn->prepare("SELECT * FROM techers WHERE Id = ?");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("المعلم غير موجود.");
}

$teacher = $result->fetch_assoc();
$stmt->close();

// عند تعديل البيانات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = $_POST['FirstName'];
    $lastName  = $_POST['LastName'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $birthDate = $_POST['BirthDate'];

    $stmt = $conn->prepare("
        UPDATE techers
        SET FirstName=?, LastName=?, email=?, phone=?, BirthDate=?
        WHERE Id=?
    ");
    $stmt->bind_param("sssssi", $firstName, $lastName, $email, $phone, $birthDate, $teacherId);

    if ($stmt->execute()) {
        header("Location: teachers_list.php?msg=updated");
        exit();
    } else {
        $error = "فشل التحديث: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات المعلم</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0d6efd;
            --danger-color: #dc3545;
            --border-radius: 8px;
        }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f7fa;
            padding: 15px;
        }
        
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            padding: 15px;
            font-weight: 600;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .form-control {
            border-radius: var(--border-radius);
            padding: 10px 15px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            border-radius: var(--border-radius);
            padding: 10px;
            font-weight: 600;
        }
        
        .alert-danger {
            background-color: #f8d7da;
            color: var(--danger-color);
            border-radius: var(--border-radius);
        }
        
        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            
            .card-header {
                font-size: 1.1rem;
            }
            
            .form-control {
                padding: 8px 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="card">
                    <div class="card-header text-center">
                        <i class="fas fa-user-edit me-2"></i>تعديل بيانات المعلم
                    </div>
                    <div class="card-body p-3">
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger mb-3"><?= $error ?></div>
                        <?php endif; ?>
                        
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">الاسم الأول</label>
                                <input type="text" name="FirstName" class="form-control" value="<?= htmlspecialchars($teacher['FirstName']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">الاسم الأخير</label>
                                <input type="text" name="LastName" class="form-control" value="<?= htmlspecialchars($teacher['LastName']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">البريد الإلكتروني</label>
                                <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($teacher['email']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">رقم الهاتف</label>
                                <input type="tel" name="phone" class="form-control" value="<?= htmlspecialchars($teacher['phone']) ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">تاريخ الميلاد</label>
                                <input type="date" name="BirthDate" class="form-control" value="<?= htmlspecialchars($teacher['BirthDate']) ?>" required>
                            </div>
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>حفظ التعديلات
                                </button>
                                <a href="teachers_list.php" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i>إلغاء
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>