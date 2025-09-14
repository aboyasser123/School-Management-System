<?php 
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

include '../db_connect.php';
$email = $_SESSION['email'];

// جلب بيانات المعلم
$stmt1 = $conn->prepare("SELECT Id, FirstName, LastName FROM techers WHERE email = ?");
$stmt1->bind_param("s", $email);
$stmt1->execute();
$res = $stmt1->get_result();

if ($res->num_rows == 0) {
    die("المعلم غير موجود");
}

$teacher = $res->fetch_assoc();
$teacherId = $teacher['Id'];
$teacherName = $teacher['FirstName'] . " " . $teacher['LastName'];
$stmt1->close();

// جلب الصفوف والطلاب
$stmt2 = $conn->prepare("
    SELECT DISTINCT c.Id, c.className
    FROM classes c
    JOIN schoolprogramme sp ON c.Id = sp.classId
    JOIN subjects s ON sp.subjectId = s.Id
    WHERE s.techerid = ?
    ORDER BY c.className
");
$stmt2->bind_param("i", $teacherId);
$stmt2->execute();
$classResult = $stmt2->get_result();

$classes = [];
$allStudents = [];
$totalStudents = 0;

while ($row = $classResult->fetch_assoc()) {
    $classId = $row['Id'];

    $stmt3 = $conn->prepare("SELECT Id, FirstName, LastName FROM students WHERE classid = ? ORDER BY FirstName");
    $stmt3->bind_param("i", $classId);
    $stmt3->execute();
    $studentsRes = $stmt3->get_result();

    $students = [];
    while ($student = $studentsRes->fetch_assoc()) {
        $studentData = [
            'id' => $student['Id'],
            'name' => $student['FirstName'] . ' ' . $student['LastName'],
            'classId' => $classId,
            'className' => $row['className']
        ];
        $students[] = $studentData;
        $allStudents[] = $studentData;
    }

    $classes[] = [
        'id' => $classId,
        'className' => $row['className'],
        'students' => $students,
        'count' => count($students)
    ];

    $totalStudents += count($students);
    $stmt3->close();
}
$stmt2->close();
?>
 

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلابي</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --light: #f8f9fa;
            --dark: #212529;
            --success: #4cc9f0;
            --warning: #f8961e;
            --danger: #ef233c;
            --gray: #6c757d;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f5f7fa;
            color: var(--dark);
            line-height: 1.6;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 20px 0;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 20px rgba(67, 97, 238, 0.2);
            margin-bottom: 30px;
        }

        .header-content {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .teacher-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .teacher-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-weight: bold;
            font-size: 24px;
        }

        .teacher-name {
            font-size: 20px;
            font-weight: 700;
        }

        .stats-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            width: 100%;
        }

        .stat-card {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 12px 20px;
            min-width: 150px;
            text-align: center;
            backdrop-filter: blur(5px);
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }

        .filters-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-bottom: 25px;
            background-color: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .search-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 20px;
            padding-left: 45px;
            border: 1px solid #e0e0e0;
            border-radius: 30px;
            font-size: 16px;
            transition: all 0.3s;
        }

        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            outline: none;
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .class-filter {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .filter-btn {
            padding: 10px 20px;
            border-radius: 30px;
            background-color: white;
            border: 1px solid #e0e0e0;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn:hover {
            background-color: #f8f9fa;
        }

        .filter-btn.active {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .filter-btn .count {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 12px;
        }

        .students-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .class-card {
            background-color: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .class-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .class-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .class-title {
            font-weight: 700;
            font-size: 18px;
        }

        .students-count {
            background-color: rgba(255, 255, 255, 0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .students-list {
            padding: 15px;
        }

        .student-item {
            display: flex;
            align-items: center;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 10px;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .student-item:hover {
            background-color: #f8f9fa;
            transform: translateX(5px);
        }

        .student-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-left: 12px;
            flex-shrink: 0;
        }

        .student-info {
            flex: 1;
        }

        .student-name {
            font-weight: 600;
            margin-bottom: 3px;
        }

        .student-class {
            font-size: 12px;
            color: var(--gray);
        }

        .no-results {
            text-align: center;
            padding: 40px;
            grid-column: 1 / -1;
            color: var(--gray);
        }

        .no-results i {
            font-size: 50px;
            margin-bottom: 15px;
            color: #e0e0e0;
        }

        @media (max-width: 768px) {
            .students-container {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                text-align: center;
            }
            
            .teacher-info {
                flex-direction: column;
                text-align: center;
            }
            
            .stat-card {
                min-width: 120px;
                padding: 10px 15px;
            }
            
            .stat-value {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .filter-btn {
                padding: 8px 12px;
                font-size: 13px;
            }
            
            .search-box input {
                padding: 10px 15px;
                padding-left: 40px;
                font-size: 14px;
            }
            
            .class-header {
                padding: 12px 15px;
            }
            
            .student-item {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="header-content">
                <div class="teacher-info">
                    <div class="teacher-avatar">
                        <?= strtoupper(substr($teacher['FirstName'], 0, 1)) . strtoupper(substr($teacher['LastName'], 0, 1)) ?>
                    </div>
                    <h1 class="teacher-name">أ.<?= htmlspecialchars($teacherName) ?></h1>
                </div>
                
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="stat-value"><?= count($classes) ?></div>
                        <div class="stat-label">عدد الصفوف</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value"><?= $totalStudents ?></div>
                        <div class="stat-label">عدد الطلاب</div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="filters-container">
            <div class="search-row">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" id="searchInput" placeholder="ابحث عن طالب..." oninput="filterStudents()">
                </div>
            </div>
            
            <div class="class-filter">
                <button class="filter-btn active" onclick="filterByClass('all')">
                    <span>كل الطلاب</span>
                    <span class="count"><?= $totalStudents ?></span>
                </button>
                
                <?php foreach ($classes as $class): ?>
                <button class="filter-btn" onclick="filterByClass('<?= $class['id'] ?>')">
                    <span><?= htmlspecialchars($class['className']) ?></span>
                    <span class="count"><?= $class['count'] ?></span>
                </button>
                <?php endforeach; ?>
            </div>
        </div>
        
        <div class="students-container" id="studentsContainer">
            <?php if (empty($classes)): ?>
                <div class="no-results">
                    <i class="fas fa-user-graduate"></i>
                    <h3>لا يوجد طلاب مسجلين بعد</h3>
                    <p>سيظهر هنا الطلاب عندما يتم تسجيلهم في صفوفك</p>
                </div>
            <?php else: ?>
                <?php foreach ($classes as $class): ?>
                    <div class="class-card" data-class="<?= $class['id'] ?>">
                        <div class="class-header">
                            <div class="class-title"><?= htmlspecialchars($class['className']) ?></div>
                            <div class="students-count"><?= $class['count'] ?> طالب</div>
                        </div>
                        <div class="students-list">
                            <?php foreach ($class['students'] as $student): 
                                $initials = substr($student['name'], 0, 1);
                                if (strpos($student['name'], ' ') !== false) {
                                    $initials = substr($student['name'], 0, 1) . substr($student['name'], strpos($student['name'], ' ') + 1, 1);
                                }
                            ?>
                                <a href="student_profile.php?id=<?= $student['id'] ?>" class="student-item">
                                    <div class="student-avatar"><?= strtoupper($initials) ?></div>
                                    <div class="student-info">
                                        <div class="student-name"><?= htmlspecialchars($student['name']) ?></div>
                                        <div class="student-class"><?= htmlspecialchars($class['className']) ?></div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <script>
        let currentFilter = 'all';
        
        function filterByClass(classId) {
            currentFilter = classId;
            
            // Update active button
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
            
            // Filter classes
            document.querySelectorAll('.class-card').forEach(card => {
                if (classId === 'all' || card.dataset.class === classId) {
                    card.style.display = 'block';
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Also apply current search filter
            filterStudents();
        }
        
        function filterStudents() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const classCards = document.querySelectorAll('.class-card');
            let anyVisible = false;
            
            classCards.forEach(card => {
                if (currentFilter !== 'all' && card.dataset.class !== currentFilter) {
                    return; // Skip if not in current class filter
                }
                
                let hasVisibleStudents = false;
                const students = card.querySelectorAll('.student-item');
                
                students.forEach(student => {
                    const name = student.querySelector('.student-name').textContent.toLowerCase();
                    if (name.includes(searchTerm)) {
                        student.style.display = 'flex';
                        hasVisibleStudents = true;
                    } else {
                        student.style.display = 'none';
                    }
                });
                
                if (hasVisibleStudents) {
                    card.style.display = 'block';
                    anyVisible = true;
                } else {
                    card.style.display = 'none';
                }
            });
            
            // Show no results message if needed
            const noResults = document.createElement('div');
            noResults.className = 'no-results';
            noResults.innerHTML = `
                <i class="fas fa-search"></i>
                <h3>لا توجد نتائج</h3>
                <p>لم يتم العثور على طلاب مطابقين للبحث</p>
            `;
            
            const container = document.getElementById('studentsContainer');
            const existingNoResults = container.querySelector('.no-results');
            if (existingNoResults) {
                existingNoResults.remove();
            }
            
            if (!anyVisible && searchTerm.length > 0) {
                container.appendChild(noResults);
            }
        }
    </script>
</body>
</html>