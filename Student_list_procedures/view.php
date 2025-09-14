<?php
include '../db_connect.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "لم يتم تحديد رقم الطالب.";
    exit;
}

$id = intval($_GET['id']);

$sql = "SELECT * FROM students WHERE Id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "لم يتم العثور على الطالب.";
    exit;
}

$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تفاصيل الطالب</title>
   

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- Google Fonts - Cairo -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;500;700&display=swap" rel="stylesheet">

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
            padding: 20px;
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            animation: fadeIn 0.6s ease-out;
        }

        .card-header {
            background: var(--gradient);
            color: white;
            text-align: center;
            padding: 1.5rem;
            border-bottom: none;
        }

        .card-body {
            padding: 2rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }

        .info-label {
            font-weight: 600;
            color: var(--secondary-color);
        }

        .info-value {
            color: var(--dark-color);
        }

        .btn-back {
            background: var(--gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-back:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.3);
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1.5rem;
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card mx-auto" style="max-width: 650px;">
        <div class="card-header">
            <h2><i class="fas fa-user-graduate me-2"></i>تفاصيل الطالب</h2>
        </div>
        <div class="card-body">
            <div class="info-row">
                <div class="info-label">رقم الطالب:</div>
                <div class="info-value"><?= htmlspecialchars($student['Id']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">الاسم الأول:</div>
                <div class="info-value"><?= htmlspecialchars($student['FirstName']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">الاسم الأخير:</div>
                <div class="info-value"><?= htmlspecialchars($student['LastName']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">تاريخ الميلاد:</div>
                <div class="info-value"><?= htmlspecialchars($student['BirthDate']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">الجنس:</div>
                <div class="info-value"><?= htmlspecialchars($student['gender']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">رقم الهاتف:</div>
                <div class="info-value"><?= htmlspecialchars($student['phone']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">العنوان:</div>
                <div class="info-value"><?= htmlspecialchars($student['addres']) ?></div>
            </div>
            <div class="info-row">
                <div class="info-label">معرّف الصف:</div>
                <div class="info-value"><?= htmlspecialchars($student['classId']) ?></div>
            </div>

            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-back">
                    <i class="fas fa-arrow-right me-2"></i>عودة إلى القائمة
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php
mysqli_close($conn);
?>
