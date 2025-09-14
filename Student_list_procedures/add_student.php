
<?php
// الاتصال بقاعدة البيانات
include '../db_connect.php'; // تأكد أن هذا الملف يحتوي على اتصال $conn

// جلب الصفوف الدراسية
$class_result = $conn->query("SELECT id, className FROM classes");

// إذا تم إرسال النموذج
$success = false;
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName = $_POST['FirstName'];
    $lastName = $_POST['LastName'];
    $birthDate = $_POST['BirthDate'];
    $phone = $_POST['phone'];
    $address = $_POST['addres'];
    $gender = $_POST['gender'];
    $classId = $_POST['classId'];

    $stmt = $conn->prepare("INSERT INTO students (firstName, lastName, birthDate, phone, addres, gender, classId) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssi", $firstName, $lastName, $birthDate, $phone, $address, $gender, $classId);

    if ($stmt->execute()) {
        $success = true;
        $message = "تمت إضافة الطالب بنجاح!";
                header("Location: index.php");

         exit();
    } else {
        $message = "حدث خطأ أثناء الحفظ: " . $conn->error;
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة طالب جديد</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Cairo Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary: #6a11cb;
            --secondary: #2575fc;
            --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        body {
            font-family: 'Cairo', sans-serif;
            background: #f2f4f8;
            padding: 20px;
        }

        .form-container {
            max-width: 700px;
            margin: auto;
        }

        .form-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .form-header {
            background: var(--gradient);
            color: #fff;
            padding: 1.5rem;
            text-align: center;
        }

        .form-title {
            font-size: 1.8rem;
            font-weight: 700;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .form-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 600;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
        }

        .input-icon input,
        .input-icon select {
            padding-left: 45px;
        }

        .form-control,
        .form-select {
            border-radius: 12px;
            padding: 12px 15px;
        }

        .btn-main {
            background: var(--gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            font-size: 1rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-main:hover {
            opacity: 0.95;
        }

        .btn-back {
            background: #fff;
            color: var(--primary);
            border: 2px solid var(--primary);
            border-radius: 12px;
            padding: 12px;
            font-weight: 600;
            font-size: 1rem;
            text-align: center;
            display: block;
        }

        .btn-back:hover {
            background: rgba(106, 17, 203, 0.05);
        }

        @media (max-width: 768px) {
            .form-body {
                padding: 1.5rem;
            }

            .form-title {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="form-container">
    <div class="form-card">
        <div class="form-header">
            <h1 class="form-title">
                <i class="fas fa-user-plus"></i> إضافة طالب جديد
            </h1>
        </div>
        <div class="form-body">
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?= $success ? 'success' : 'danger' ?>">
                    <?= $message ?>
                </div>
            <?php endif; ?>

            <form method="POST" novalidate>
                <div class="mb-3">
                    <label for="FirstName" class="form-label"><i class="fas fa-user"></i> الاسم الأول</label>
                    <div class="input-icon">
                        <i class="fas fa-user-tag"></i>
                        <input type="text" class="form-control" id="FirstName" name="FirstName" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="LastName" class="form-label"><i class="fas fa-user-tie"></i> الاسم الأخير</label>
                    <div class="input-icon">
                        <i class="fas fa-signature"></i>
                        <input type="text" class="form-control" id="LastName" name="LastName" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="BirthDate" class="form-label"><i class="fas fa-calendar"></i> تاريخ الميلاد</label>
                    <div class="input-icon">
                        <i class="fas fa-birthday-cake"></i>
                        <input type="date" class="form-control" id="BirthDate" name="BirthDate" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label"><i class="fas fa-phone"></i> رقم الهاتف</label>
                    <div class="input-icon">
                        <i class="fas fa-mobile-alt"></i>
                        <input type="tel" class="form-control" id="phone" name="phone" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="addres" class="form-label"><i class="fas fa-map-marker-alt"></i> العنوان</label>
                    <div class="input-icon">
                        <i class="fas fa-home"></i>
                        <input type="text" class="form-control" id="addres" name="addres">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="gender" class="form-label"><i class="fas fa-venus-mars"></i> الجنس</label>
                    <div class="input-icon">
                        <i class="fas fa-user-shield"></i>
                        <select id="gender" name="gender" class="form-select" required>
                            <option value="">-- اختر الجنس --</option>
                            <option value="ذكر">ذكر</option>
                            <option value="أنثى">أنثى</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="classId" class="form-label"><i class="fas fa-chalkboard"></i> الصف الدراسي</label>
                    <div class="input-icon">
                        <i class="fas fa-school"></i>
                        <select id="classId" name="classId" class="form-select" required>
                            <option value="">-- اختر الصف --</option>
                            <?php if ($class_result && $class_result->num_rows > 0): ?>
                                <?php while ($row = $class_result->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= $row['className'] ?></option>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <option disabled>لا توجد صفوف متاحة</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-main">
                        <i class="fas fa-plus-circle"></i> إضافة الطالب
                    </button>
                    <a href="javascript:history.back()" class="btn btn-back">
                        <i class="fas fa-arrow-right"></i> العودة للقائمة
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelector("form").addEventListener("submit", function(e) {
        const button = this.querySelector("button[type='submit']");
        button.disabled = true;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
