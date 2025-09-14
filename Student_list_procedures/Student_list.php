<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit();
}
include '../db_connect.php';
$sql = "SELECT * FROM students ";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<!-- <link rel ="icon" href="assets/file_0000000069506246a4320e7a0db34717.png" type="image/png"> -->

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الطلاب</title>

    <!-- Bootstrap 5 RTL CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
        td,th{
            text-align: center;
        }
        :root {
            --primary-color: #4e73df;
            --secondary-color: #f8f9fc;
            --accent-color: #2e59d9;
            --text-color: #5a5c69;
        }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f8f9fa;
            color: var(--text-color);
            line-height: 1.6;
        }
        
        .main-container {
            max-width: 99%;
            margin: 0 auto;
            padding: 0 5px;
        }
        
        .header-card {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            color: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(78, 115, 223, 0.3);
            margin-bottom: 25px;
            overflow: hidden;
        }
        
        .header-title {
            font-weight: 700;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.2);
            padding: 20px 0;
            margin: 0;
        }
        
        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            padding: 0 15px 20px;
        }
        
        .btn-action {
            border-radius: 30px;
            padding: 10px 20px;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-add { background-color: #1cc88a; color: white; }
        .btn-grades { background-color: #36b9cc; color: white; }
        .btn-classes { background-color: #f6c23e; color: #2c3e50; }
        .btn-delete { background-color: #e74a3b; color: white; }
        .btn-search { background-color: #858796; color: white; }
        
        .data-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            margin-bottom: 30px;
        }
        
        .table-responsive {
            border-radius: 15px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            border: none;
            padding: 15px 10px;
            vertical-align: middle;
        }
        
        .table tbody tr {
            transition: all 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(78, 115, 223, 0.05);
            transform: scale(1.005);
        }
        
        .table td {
            padding: 12px 10px;
            vertical-align: middle;
            border-top: 1px solid #e3e6f0;
        }
        
        .badge-class {
            background-color: #d2daf7ff;
            color: #4e73df;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: medium;
        }
        
        .action-btns {
            display: flex;
            gap: 5px;
            justify-content: center;
        }
        
        .btn-sm-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: all 0.2s ease;
        }
        
        .btn-sm-icon:hover {
            transform: scale(1.1);
        }
        
        .no-data {
            padding: 30px;
            text-align: center;
            color: #858796;
            font-size: 1.1em;
        }
        
        /* تصميم متجاوب متقدم */
        @media (max-width: 1200px) {
            .header-title {
                font-size: 1.8rem;
            }
        }
        
        @media (max-width: 992px) {
            .header-title {
                font-size: 1.6rem;
            }
            
            .btn-action {
                padding: 8px 15px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 768px) {
            .main-container {
                padding: 0;
            }
            
            .header-card {
                border-radius: 0 0 15px 15px;
            }
            
            .header-title {
                font-size: 1.4rem;
                padding: 15px 0;
            }
            
            .action-buttons {
                gap: 8px;
                padding-bottom: 15px;
            }
            
            .btn-action {
                padding: 7px 12px;
                font-size: 0.85rem;
                flex: 1 0 calc(50% - 10px);
                max-width: calc(50% - 10px);
                justify-content: center;
            }
            
            .hide-mobile {
                display: none !important;
            }
            
            .table td, .table th {
                padding: 8px 5px;
                font-size: 0.85rem;
            }
        }
        
        @media (max-width: 576px) {
            .header-title {
                font-size: 1.3rem;
            }
            
            .btn-action {
                flex: 1 0 100%;
                max-width: 100%;
                padding: 8px 10px;
            }
            
            .action-btns {
                flex-direction: column;
                gap: 3px;
            }
            
            .btn-sm-icon {
                width: 30px;
                height: 30px;
                font-size: 0.8rem;
            }
        }
        
        /* تأثيرات خاصة */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .data-card {
            animation: fadeIn 0.5s ease-out forwards;
        }
        
        .table tbody tr {
            animation: fadeIn 0.3s ease-out forwards;
            animation-delay: calc(var(--row-index) * 0.05s);
        }
    </style>
</head>
<body>

<div class="main-container">
    <!-- Header Card -->
    <div class="header-card text-center">
        <h1 class="header-title">قائمة الطلاب</h1>
        
        <!-- Action Buttons -->
        <div class="action-buttons">
            <a href="add_student.php" class="btn btn-action btn-add">
                <i class="fas fa-user-plus"></i> إضافة طالب
            </a> 
              <a href="addgrade.php" class="btn btn-action btn-grades">
                <i class="fas fa-book-open"></i> عرض الدرجات
            </a>
            <a href="javascript:history.back()" class="btn btn-action btn-classes">
                <i class="fas fa-school"></i> الرجوع للخلف 
            </a>
            <a href="delete_students.php" class="btn btn-action btn-delete">
                <i class="fas fa-trash-alt"></i> حذف طالب
            </a>
            <a href="search_student.php" class="btn btn-action btn-search">
                <i class="fas fa-search"></i> بحث طالب
            </a>
        </div>
    </div>
    
    <!-- Data Card -->
    <div class="data-card">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="font-size: larger;">#</th>
                        <th>الاسم الأول</th>
                        <th>الاسم الأخير</th>
                        <th>تاريخ الميلاد</th>
                        <th class="hide-mobile">الهاتف</th>
                        <th class="hide-mobile">العنوان</th>
                        <th>الجنس</th>
                        <th>الصف</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0):
                        $rowIndex = 0;
                        while ($row = $result->fetch_assoc()):
                            $rowIndex++;
                    ?>
                    <tr style="--row-index: <?= $rowIndex ?>;">
                        <td class="tdid"><?= htmlspecialchars($row['Id']) ?></td>
                        <td><?= htmlspecialchars($row['FirstName']) ?></td>
                        <td><?= htmlspecialchars($row['LastName']) ?></td>
                        <td><?= htmlspecialchars($row['BirthDate']) ?></td>
                        <td class="hide-mobile"><?= htmlspecialchars($row['phone']) ?></td>
                        <td class="hide-mobile"><?= htmlspecialchars($row['addres']) ?></td>
                        <td>
                            <?php 
                            $genderIcon = ($row['gender'] == 'ذكر') ? 'mars' : 'venus';
                            echo '<i class="fas fa-'.$genderIcon.'"></i> '.htmlspecialchars($row['gender']);
                            ?>
                        </td>
                        <td ><span class="badge-class"><?= htmlspecialchars($row['classId']) ?></span></td>
                        <td>
                            <div class="action-btns">
                               <a href="../teacher/student_profile.php?id=<?= urlencode($row['Id']) ?>" 
                                  class="btn btn-sm-icon btn-outline-primary"
                                  title="عرض التفاصيل">
                                   <i class="fas fa-file-alt"></i>
                               </a>
                               
                                <a href="edit_student.php?id=<?= urlencode($row['Id']) ?>" 
                                   class="btn btn-sm-icon btn-outline-success"
                                   title="تعديل">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr>
                        <td colspan="9" class="no-data">
                            <i class="fas fa-database fa-2x mb-3"></i><br>
                            لا توجد بيانات للطلاب
                        </td>
                    </tr>
                    <?php endif; $conn->close(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Bootstrap 5 JS Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Font Awesome JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>