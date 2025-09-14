<?php
include '../db_connect.php';

if (!isset($_GET['classId']) || empty($_GET['classId'])) {
    echo "لم يتم تحديد الصف.";
    exit;
}

$classId = intval($_GET['classId']);

// جلب بيانات الصف
$stmtClass = $conn->prepare("SELECT className FROM classes WHERE id = ?");
$stmtClass->bind_param("i", $classId);
$stmtClass->execute();
$resultClass = $stmtClass->get_result();

if ($resultClass->num_rows == 0) {
    echo "الصف غير موجود.";
    exit;
}

$class = $resultClass->fetch_assoc();
$stmtClass->close();

// جلب الطلاب في هذا الصف
$stmt = $conn->prepare("SELECT id, FirstName, LastName, BirthDate, phone, addres, gender FROM students WHERE classId = ?");
$stmt->bind_param("i", $classId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلاب الصف <?= htmlspecialchars($class['className']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding-top: 20px;
        }
        .table-container {
            width: 98%;
            margin: auto;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .table th {
            background-color: #007BFF;
            color: white;
            font-size: 0.9rem;
            white-space: nowrap;
        }
        .table td {
            font-size: 0.85rem;
        }
        
        /* تعديلات للهواتف */
        @media (max-width: 768px) {
            .table-container {
                padding: 10px;
                width: 100%;
            }
            h2 {
                font-size: 1.3rem;
            }
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table th, .table td {
                padding: 8px 5px;
                font-size: 0.8rem;
            }
            .btn {
                padding: 6px 12px;
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 576px) {
            body {
                padding-top: 10px;
            }
            .table-container {
                padding: 8px 5px;
            }
            h2 {
                font-size: 1.2rem;
                margin-bottom: 15px !important;
            }
            .table th, .table td {
                padding: 6px 3px;
                font-size: 0.75rem;
            }
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="table-container">
        <h2 class="text-center mb-3">👨‍🎓 طلاب الصف: <?= htmlspecialchars($class['className']) ?></h2>

        <div class="text-start mb-3">
            <a href="javascript:history.back()" class="btn btn-success">← عودة لقائمة الصفوف</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover">
                <thead class="table-light text-center">
                    <tr>
                        <th>#</th>
                        <th>رقم الطالب</th>
                        <th>الاسم الأول</th>
                        <th>الاسم الأخير</th>
                        <th>تاريخ الميلاد</th>
                        <th>الهاتف</th>
                        <th>العنوان</th>
                        <th>الجنس</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $counter = 1;
                    if ($result->num_rows > 0) {
                        while ($student = $result->fetch_assoc()) {
                            echo "<tr class='text-center'>
                                <td>" . $counter++ . "</td>
                                <td>" . htmlspecialchars($student['id']) . "</td>
                                <td>" . htmlspecialchars($student['FirstName']) . "</td>
                                <td>" . htmlspecialchars($student['LastName']) . "</td>
                                <td>" . htmlspecialchars($student['BirthDate']) . "</td>
                                <td>" . htmlspecialchars($student['phone']) . "</td>
                                <td>" . htmlspecialchars($student['addres']) . "</td>
                                <td>" . htmlspecialchars($student['gender']) . "</td>
                            </tr>";
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center text-danger">لا يوجد طلاب في هذا الصف</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <?php if ($counter > 1): ?>
            <div class="text-center mt-3">
                <p class="fw-bold">📋 عدد الطلاب: <?= $counter - 1 ?></p>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>