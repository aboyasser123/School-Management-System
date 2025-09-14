<?php
include '../db_connect.php';

// التحقق من وجود البيانات المطلوبة
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['Id'])) {
    header("Location: ../index.php");
    exit();
}

$Id = intval($_POST['Id']);
$FirstName = mysqli_real_escape_string($conn, $_POST['FirstName']);
$LastName = mysqli_real_escape_string($conn, $_POST['LastName']);
$BirthDate = $_POST['BirthDate'];
$phone = mysqli_real_escape_string($conn, $_POST['phone']);
$addres = mysqli_real_escape_string($conn, $_POST['addres']);
$gender = mysqli_real_escape_string($conn, $_POST['gender']);
$classId = mysqli_real_escape_string($conn, $_POST['classId']);

$query = "UPDATE students SET 
    FirstName = '$FirstName',
    LastName = '$LastName',
    BirthDate = '$BirthDate',
    phone = '$phone',
    addres = '$addres',
    gender = '$gender',
    classId = '$classId'
    WHERE Id = $Id";

$success = mysqli_query($conn, $query);
$message = $success ? "تم تعديل بيانات الطالب بنجاح" : "حدث خطأ: " . mysqli_error($conn);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تحديث بيانات الطالب</title>
    
    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        :root {
            --success-color: #28a745;
            --error-color: #dc3545;
            --primary-color: #4361ee;
            --light-color: #f8f9fa;
        }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        
        .result-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 500px;
            width: 100%;
            text-align: center;
            background: white;
            transition: transform 0.3s ease;
        }
        
        .result-card:hover {
            transform: translateY(-5px);
        }
        
        .result-icon {
            font-size: 5rem;
            margin-bottom: 20px;
            animation: bounceIn 0.8s;
        }
        
        .success-icon {
            color: var(--success-color);
        }
        
        .error-icon {
            color: var(--error-color);
        }
        
        .result-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }
        
        .success-title {
            color: var(--success-color);
        }
        
        .error-title {
            color: var(--error-color);
        }
        
        .result-message {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 30px;
            padding: 0 20px;
        }
        
        .btn-back {
            background: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-size: 1.1rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            position: relative;
            overflow: hidden;
            width: 100%;
            max-width: 250px;
            margin: 0 auto;
        }
        
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }
        
        .btn-back::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-back:hover::before {
            left: 100%;
        }
        
        @media (max-width: 576px) {
            .result-card {
                max-width: 100%;
            }
            
            .result-icon {
                font-size: 4rem;
            }
            
            .result-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="result-card animate__animated animate__fadeInUp">
    <div class="card-body p-5">
        <?php if ($success): ?>
            <div class="result-icon success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2 class="result-title success-title">تم التحديث بنجاح</h2>
            <p class="result-message">تم تعديل بيانات الطالب <?php echo htmlspecialchars($FirstName . ' ' . $LastName); ?> بنجاح في النظام.</p>
        <?php else: ?>
            <div class="result-icon error-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <h2 class="result-title error-title">حدث خطأ</h2>
            <p class="result-message"><?php echo htmlspecialchars($message); ?></p>
        <?php endif; ?>
        
        <a href="index.php" class="btn btn-primary btn-back">
            <i class="fas fa-arrow-right me-2"></i>العودة للقائمة الرئيسية
        </a>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>