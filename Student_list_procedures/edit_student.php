<?php
include '../db_connect.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("❌ معرف الطالب غير صالح.");
}

$id = intval($_GET['id']);
$query = "SELECT * FROM students WHERE Id = $id";
$result = mysqli_query($conn, $query);

if (!$result || mysqli_num_rows($result) === 0) {
    die("❌ الطالب غير موجود.");
}

$student = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات الطالب</title>

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Font - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --gradient: linear-gradient(135deg, #4361ee 0%, #3f37c9 100%);
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            background: #f0f2f5;
            min-height: 100vh;
            padding: 20px;
            background-image: 
                radial-gradient(at 80% 0%, hsla(189, 100%, 56%, 0.1) 0px, transparent 50%),
                radial-gradient(at 0% 50%, hsla(355, 100%, 93%, 0.1) 0px, transparent 50%);
        }
        
        .form-container {
            max-width: 600px;
            margin: auto;
            animation: fadeIn 0.6s ease-out;
        }
        
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            background: white;
            transition: transform 0.3s ease;
        }
        
        .card:hover {
            transform: translateY(-5px);
        }
        
        .card-header {
            background: var(--gradient);
            color: white;
            padding: 1.5rem;
            text-align: center;
            border-bottom: none;
        }
        
        .card-body {
            padding: 2rem;
        }
        
        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 0.5rem;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            transition: all 0.3s;
            background-color: #f8f9fa;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(67, 97, 238, 0.25);
            background-color: white;
        }
        
        .btn-save {
            background: var(--gradient);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }
        
        .btn-save::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }
        
        .btn-save:hover::before {
            left: 100%;
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--accent-color);
        }
        
        .input-icon input {
            padding-left: 40px;
        }
        
        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
            
            .form-container {
                padding: 0 15px;
            }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container form-container">
    <div class="card">
        <div class="card-header">
            <h2 class="mb-0"><i class="fas fa-user-edit me-2"></i>تعديل بيانات الطالب</h2>
        </div>
        
        <div class="card-body">
            <form method="post" action="update_student.php">
                <input type="hidden" name="Id" value="<?= $student['Id'] ?>">

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">الاسم الأول</label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" name="FirstName" class="form-control" 
                                   value="<?= htmlspecialchars($student['FirstName']) ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="form-label">الاسم الأخير</label>
                        <div class="input-icon">
                            <i class="fas fa-user-tag"></i>
                            <input type="text" name="LastName" class="form-control" 
                                   value="<?= htmlspecialchars($student['LastName']) ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">تاريخ الميلاد</label>
                        <div class="input-icon">
                            <i class="fas fa-calendar-day"></i>
                            <input type="date" name="BirthDate" class="form-control" 
                                   value="<?= $student['BirthDate'] ?>" required>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <label class="form-label">الجنس</label>
                        <select name="gender" class="form-select" required>
                            <option value="ذكر" <?= $student['gender'] == 'ذكر' ? 'selected' : '' ?>>ذكر</option>
                            <option value="أنثى" <?= $student['gender'] == 'أنثى' ? 'selected' : '' ?>>أنثى</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">رقم الهاتف</label>
                    <div class="input-icon">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="phone" class="form-control" 
                               value="<?= htmlspecialchars($student['phone']) ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">العنوان</label>
                    <div class="input-icon">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" name="addres" class="form-control" 
                               value="<?= htmlspecialchars($student['addres']) ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">معرّف الصف</label>
                    <div class="input-icon">
                        <i class="fas fa-users-class"></i>
                        <input type="text" name="classId" class="form-control" 
                               value="<?= htmlspecialchars($student['classId']) ?>" required>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-save">
                        <i class="fas fa-save me-2"></i>حفظ التعديلات
                    </button>
                     
                <a href="javascript:history.back()" class="btn btn-back">
                    <i class="fas fa-arrow-right me-2"></i>عودة إلى القائمة
                </a>
            
                </div>
              
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>