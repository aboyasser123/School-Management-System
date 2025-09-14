<?php
include '../db_connect.php';

$searchTerm = '';
$students = [];

if (isset($_GET['q'])) {
    $searchTerm = trim($_GET['q']);
    if (strlen($searchTerm) >= 2) {
        $safeTerm = mysqli_real_escape_string($conn, $searchTerm);
        $query = "SELECT * FROM students WHERE FirstName LIKE '%$safeTerm%'";
        $result = mysqli_query($conn, $query);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $students[] = $row;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>بحث عن طالب</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

    <!-- FontAwesome Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            min-height: 100vh;
            padding: 30px;
            color: #fff;
        }

        .card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.15);
            padding: 2rem;
            animation: fadeIn 0.6s ease-in-out;
        }

        .card h2 {
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
        }

        .form-control {
            border-radius: 12px;
            padding: 14px;
        }

        .btn-custom {
            border-radius: 12px;
            padding: 10px 24px;
            font-size: 1rem;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .btn-gradient {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            border: none;
        }

        table th {
            background: #2575fc;
            color: white;
            font-weight: 600;
        }

        .table td, .table th {
            vertical-align: middle;
        }

        .no-results {
            color: #555;
            background: #f1f1f1;
            padding: 15px;
            border-radius: 10px;
            text-align: center;
            font-size: 1.1rem;
            margin-top: 20px;
        }

        a.btn-edit {
            border-radius: 10px;
            font-weight: 600;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card mx-auto" style="max-width: 950px;">
        <h2 class="text-center mb-4">🔍 بحث عن طالب</h2>

        <form method="get" action="">
            <div class="mb-4">
                <input type="text" name="q" class="form-control form-control-lg text-center" placeholder="أدخل اسم الطالب..." value="<?= htmlspecialchars($searchTerm) ?>" required minlength="2" autofocus>
            </div>
        </form>

        <?php if (isset($_GET['q'])): ?>
            <?php if (count($students) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover text-center align-middle">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>الاسم الأول</th>
                                <th>الاسم الأخير</th>
                                <th>تاريخ الميلاد</th>
                                <th>الهاتف</th>
                                <th>العنوان</th>
                                <th>الجنس</th>
                                <th>الصف</th>
                                <th>الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?= htmlspecialchars($student['Id']) ?></td>
                                    <td><?= htmlspecialchars($student['FirstName']) ?></td>
                                    <td><?= htmlspecialchars($student['LastName']) ?></td>
                                    <td><?= htmlspecialchars($student['BirthDate']) ?></td>
                                    <td><?= htmlspecialchars($student['phone']) ?></td>
                                    <td><?= htmlspecialchars($student['addres']) ?></td>
                                    <td><?= htmlspecialchars($student['gender']) ?></td>
                                    <td><?= htmlspecialchars($student['classId']) ?></td>
                                    <td>
                                        <a href="edit_student.php?id=<?= urlencode($student['Id']) ?>" class="btn btn-sm btn-outline-success btn-edit">
                                            ✏️ تعديل
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="no-results">🚫 لا توجد نتائج مطابقة للبحث.</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="javascript:history.back()" class="btn btn-custom btn-gradient">⬅️ العودة للقائمة الرئيسية</a>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
