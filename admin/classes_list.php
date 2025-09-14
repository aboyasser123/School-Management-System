<?php
include '../db_connect.php';

$sql = "
    SELECT 
        classes.id, 
        classes.className, 
        COUNT(students.id) AS student_count
    FROM classes
    LEFT JOIN students ON students.classId = classes.id
    GROUP BY classes.id, classes.className
    ORDER BY classes.id DESC
";

$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الصفوف</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4895ef;
            --light-bg: #f8f9fa;
            --text-dark: #2b2d42;
            --text-light: #f8f9fa;
        }

        body {
            background-color: var(--light-bg);
            font-family: 'Tajawal', sans-serif;
            color: var(--text-dark);
            padding-bottom: 2rem;
        }

        .container-main {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 15px;
        }

        .card-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .class-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 1.25rem;
            margin-bottom: 0.75rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.2s ease;
            text-decoration: none;
            color: var(--text-dark);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .class-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(67, 97, 238, 0.15);
            border-color: rgba(67, 97, 238, 0.2);
            color: var(--primary-color);
        }

        .class-name {
            font-weight: 600;
            font-size: 1.1rem;
            margin: 0;
        }

        .student-count {
            background: rgba(67, 97, 238, 0.1);
            color: var(--primary-color);
            border-radius: 50px;
            padding: 0.35rem 0.8rem;
            font-size: 0.85rem;
            font-weight: 700;
        }

        .page-title {
            font-weight: 700;
            color: var(--text-dark);
            margin: 1.5rem 0 2rem;
            position: relative;
            display: inline-block;
        }

        .page-title:after {
            content: '';
            position: absolute;
            bottom: -8px;
            right: 0;
            width: 60%;
            height: 4px;
            background: linear-gradient(90deg, var(--accent-color), var(--primary-color));
            border-radius: 2px;
        }

        .empty-state {
            padding: 2rem 1rem;
            text-align: center;
        }

        .empty-state-icon {
            font-size: 2.5rem;
            color: #adb5bd;
            margin-bottom: 1rem;
        }

        .btn-main {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            border: none;
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2);
            transition: all 0.3s ease;
        }

        .btn-main:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(67, 97, 238, 0.3);
        }

        @media (max-width: 576px) {
            .container-main {
                padding: 0 10px;
            }
            
            .page-title {
                font-size: 1.5rem;
                margin: 1rem 0 1.5rem;
            }
            
            .class-item {
                padding: 0.8rem 1rem;
            }
            
            .class-name {
                font-size: 1rem;
            }
            
            .student-count {
                font-size: 0.8rem;
                padding: 0.25rem 0.6rem;
            }
        }
    </style>
</head>
<body>
    <div class="container-main">
        <h1 class="page-title text-center">📚 قائمة الصفوف</h1>

        <?php if ($result->num_rows > 0): ?>
            <div class="card-container">
                <div class="class-list">
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <a href="students_by_class.php?classId=<?= $row['id'] ?>" class="class-item">
                            <span class="class-name"><?= htmlspecialchars($row['className']) ?></span>
                            <span class="student-count"><?= $row['student_count'] ?> طلاب</span>
                        </a>
                    <?php endwhile; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="card-container text-center">
                <div class="empty-state">
                    <i class="fas fa-book-open empty-state-icon"></i>
                    <h5 class="text-muted mb-3">لا توجد صفوف متاحة حالياً</h5>
                    <p class="text-muted small">يمكنك إضافة صفوف جديدة من لوحة التحكم</p>
                </div>
            </div>
        <?php endif; ?>

        <div class="text-center mt-3">
            <a href="javascript:history.back()" class="btn btn-main">
                <i class="fas fa-arrow-right me-2"></i> العودة
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>