<?php
session_start();
if (!isset($_SESSION['email']) || !in_array($_SESSION['role'], ['teacher', 'admin'])) {
    header("Location: ../index.php");
    exit();
}

 


include '../db_connect.php';
$email = $_SESSION['email'];

// جلب بيانات المعلم
$stmt = $conn->prepare("SELECT * FROM techers WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$teacherRes = $stmt->get_result();
if ($teacherRes->num_rows === 0) die("المعلم غير موجود.");
$teacher = $teacherRes->fetch_assoc();
$teacherId = $teacher['Id'];

// جلب المواد
$subjectsRes = $conn->query("SELECT * FROM subjects WHERE techerid = $teacherId");
$subjects = $subjectsRes->fetch_all(MYSQLI_ASSOC);

// جلب الصفوف
$classesRes = $conn->query("
    SELECT DISTINCT c.* FROM classes c
    JOIN schoolprogramme sp ON c.Id = sp.classId
    JOIN subjects s ON s.Id = sp.subjectId
    WHERE s.techerid = $teacherId
");
$classes = $classesRes->fetch_all(MYSQLI_ASSOC);

// جلب جدول الحصص مع حساب عدد الساعات
$scheduleRes = $conn->query("
    SELECT sp.*, c.className, s.subject_name,
    TIMESTAMPDIFF(MINUTE, sp.start_time, sp.end_time) AS minutes
    FROM schoolprogramme sp
    JOIN classes c ON c.Id = sp.classId
    JOIN subjects s ON s.Id = sp.subjectId
    WHERE s.techerid = $teacherId
    ORDER BY sp.day, sp.period_number
");

$schedule = [];
$hoursPerDay = [];
$totalMinutes = 0;
while ($row = $scheduleRes->fetch_assoc()) {
    $schedule[$row['day']][] = $row;
    $totalMinutes += $row['minutes'];
    $hoursPerDay[$row['day']] = ($hoursPerDay[$row['day']] ?? 0) + $row['minutes'];
}
$totalHours = round($totalMinutes / 60, 1);

$weekDays = [1=>'الأحد',2=>'الإثنين',3=>'الثلاثاء',4=>'الأربعاء',5=>'الخميس',6=>'الجمعة',7=>'السبت'];

// تحضير بيانات الرسم البياني
$chartLabels = [];
$chartData = [];
foreach($weekDays as $d=>$name){
    $chartLabels[] = $name;
    $chartData[] = isset($hoursPerDay[$d]) ? round($hoursPerDay[$d]/60,1) : 0;
}
$chartLabelsJson = json_encode($chartLabels, JSON_UNESCAPED_UNICODE);
$chartDataJson = json_encode($chartData);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة المعلم - <?= htmlspecialchars($teacher['FirstName'].' '.$teacher['LastName']) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
:root {
    --primary: #4361ee;
    --primary-light: #e0e7ff;
    --secondary: #3f37c9;
    --success: #4cc9f0;
    --danger: #f72585;
    --warning: #f8961e;
    --info: #4895ef;
    --dark: #212529;
    --light: #f8f9fa;
    --gray: #6c757d;
    --white: #ffffff;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Tajawal', sans-serif;
}

body {
    background-color: #f5f7fb;
    color: var(--dark);
    line-height: 1.6;
}

.container {
    max-width: 1200px;
    margin: 2rem auto;
    padding: 2rem;
    background: var(--white);
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
}

.header {
    display: flex;
    align-items: center;
    gap: 2rem;
    margin-bottom: 2.5rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid rgba(0, 0, 0, 0.1);
}

.header img {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid var(--primary-light);
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
}

.header-content h1 {
    color: var(--primary);
    margin-bottom: 0.5rem;
    font-size: 2rem;
}

.header-content .info {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: var(--gray);
}

.info-item i {
    width: 20px;
    color: var(--primary);
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.5rem;
    margin-bottom: 3rem;
}

.card {
    background: var(--white);
    border-radius: 12px;
    padding: 1.5rem;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-left: 4px solid var(--primary);
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.card .num {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary);
    margin-bottom: 0.5rem;
}

.card h3 {
    color: var(--gray);
    font-size: 1.1rem;
    font-weight: 500;
}

.chart-container {
    background: var(--white);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 3rem;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

.schedule-section h2 {
    color: var(--primary);
    margin-bottom: 1.5rem;
    font-size: 1.5rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid var(--primary-light);
}

.day-schedule {
    margin-bottom: 2.5rem;
}

.day-schedule h3 {
    color: var(--secondary);
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.day-schedule h3 i {
    color: var(--primary);
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 1.5rem;
    background: var(--white);
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
}

th, td {
    padding: 1rem;
    text-align: center;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

th {
    background-color: var(--primary-light);
    color: var(--primary);
    font-weight: 600;
}

tr:hover td {
    background-color: rgba(67, 97, 238, 0.05);
}

.no-classes {
    text-align: center;
    padding: 1.5rem;
    color: var(--gray);
    font-style: italic;
}

.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 1.5rem;
    background-color: var(--primary);
    color: var(--white);
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s ease;
    margin-top: 2rem;
}

.back-btn:hover {
    background-color: var(--secondary);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
}

@media (max-width: 768px) {
    .header {
        flex-direction: column;
        text-align: center;
    }
    
    .stats {
        grid-template-columns: 1fr;
    }
    
    table {
        display: block;
        overflow-x: auto;
    }
}
</style>
</head>
<body>
<div class="container">
    <div class="header">
        <img src="<?= $teacher['photo'] ?? 'https://i.ibb.co/5GzXkwq/user.png' ?>" alt="صورة المعلم">
        <div class="header-content">
            <h1><?= htmlspecialchars($teacher['FirstName'].' '.$teacher['LastName']) ?></h1>
            <div class="info">
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span><?= htmlspecialchars($teacher['email']) ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span><?= htmlspecialchars($teacher['phone'] ?? 'غير متوفر') ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-chalkboard-user"></i>
                    <span>معلم منذ <?= date('Y') - date('Y', strtotime($teacher['created_at'] ?? 'now')) ?> سنوات</span>
                </div>
            </div>
        </div>
    </div>

    <div class="stats">
        <div class="card">
            <div class="num"><?= count($classes) ?></div>
            <h3>عدد الصفوف</h3>
        </div>
        <div class="card">
            <div class="num"><?= count($subjects) ?></div>
            <h3>عدد المواد</h3>
        </div>
        <div class="card">
            <div class="num"><?= $totalHours ?></div>
            <h3>ساعة أسبوعياً</h3>
        </div>
        <div class="card">
            <div class="num"><?= $totalHours * 4 ?></div>
            <h3>ساعة شهرياً</h3>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="hoursChart"></canvas>
    </div>

    

    <a href="dashboard.php" class="back-btn">
        <i class="fas fa-arrow-right"></i>
        العودة للوحة التحكم
    </a>
</div>

<script>
const ctx = document.getElementById('hoursChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $chartLabelsJson ?>,
        datasets: [{
            label: 'ساعات التدريس',
            data: <?= $chartDataJson ?>,
            backgroundColor: [
                'rgba(67, 97, 238, 0.7)',
                'rgba(76, 201, 240, 0.7)',
                'rgba(247, 37, 133, 0.7)',
                'rgba(248, 150, 30, 0.7)',
                'rgba(72, 149, 239, 0.7)',
                'rgba(20, 184, 166, 0.7)',
                'rgba(139, 92, 246, 0.7)'
            ],
            borderColor: [
                'rgba(67, 97, 238, 1)',
                'rgba(76, 201, 240, 1)',
                'rgba(247, 37, 133, 1)',
                'rgba(248, 150, 30, 1)',
                'rgba(72, 149, 239, 1)',
                'rgba(20, 184, 166, 1)',
                'rgba(139, 92, 246, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
                rtl: true,
                labels: {
                    font: {
                        family: 'Tajawal',
                        size: 14
                    }
                }
            },
            title: {
                display: true,
                text: 'توزيع ساعات التدريس خلال الأسبوع',
                font: {
                    family: 'Tajawal',
                    size: 18
                }
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y + ' ساعة';
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return value + ' ساعة';
                    }
                }
            }
        }
    }
});
</script>
</body>
</html>