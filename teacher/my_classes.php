<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../index.php");
    exit();
}

include '../db_connect.php';
$email = $_SESSION['email'];

// جلب بيانات المعلم
$stmt = $conn->prepare("SELECT Id, FirstName, LastName FROM techers WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows == 0) {
    die("المعلم غير موجود");
}

$teacher = $res->fetch_assoc();
$teacherId = $teacher['Id'];
$teacherName = $teacher['FirstName'] . " " . $teacher['LastName'];

// جلب الصفوف التي يدرسها المعلم
$stmt = $conn->prepare("
    SELECT DISTINCT c.Id, c.className
    FROM classes c
    JOIN schoolprogramme sp ON c.Id = sp.classId
    JOIN subjects s ON sp.subjectId = s.Id
    WHERE s.techerid = ?
");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$classesResult = $stmt->get_result();

$classes = [];
while ($row = $classesResult->fetch_assoc()) {
    $classes[] = $row;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفوفي - نظام إدارة المعلمين</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide@4.1.4/dist/css/splide.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);
            --secondary-gradient: linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%);
            --success-gradient: linear-gradient(135deg, #0ba360 0%, #3cba92 100%);
            --warning-gradient: linear-gradient(135deg, #f46b45 0%, #eea849 100%);
            --info-gradient: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);
            --light-bg: #f8f9fa;
            --dark-text: #2c3e50;
            --light-text: #ffffff;
            --shadow-soft: 0 10px 30px rgba(0, 0, 0, 0.08);
            --shadow-medium: 0 15px 35px rgba(0, 0, 0, 0.12);
            --shadow-strong: 0 20px 40px rgba(0, 0, 0, 0.15);
            --border-radius-sm: 12px;
            --border-radius-md: 16px;
            --border-radius-lg: 24px;
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background: var(--light-bg);
            min-height: 100vh;
            padding: 0;
            color: var(--dark-text);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        .background-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
        }
        
        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
        }
        
        .shape-1 {
            width: 500px;
            height: 500px;
            background: var(--primary-gradient);
            top: -250px;
            right: -250px;
        }
        
        .shape-2 {
            width: 400px;
            height: 400px;
            background: var(--secondary-gradient);
            bottom: -200px;
            left: -200px;
        }
        
        .shape-3 {
            width: 300px;
            height: 300px;
            background: var(--success-gradient);
            top: 50%;
            left: 50px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
            position: relative;
            z-index: 1;
        }
        
        header {
            text-align: center;
            margin-bottom: 50px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: fadeInDown 0.8s ease-out;
        }
        
        header::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 6px;
            background: var(--primary-gradient);
        }
        
        .header-content {
            position: relative;
            z-index: 2;
        }
        
        h1 {
            color: var(--dark-text);
            font-size: 2.8rem;
            margin-bottom: 15px;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .teacher-info {
            font-size: 1.4rem;
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 20px;
        }
        
        .welcome-text {
            max-width: 600px;
            margin: 0 auto;
            color: #6c757d;
            font-size: 1.1rem;
            line-height: 1.8;
        }
        
        .stats-container {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 30px 0;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-sm);
            padding: 20px;
            text-align: center;
            box-shadow: var(--shadow-soft);
            min-width: 150px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            transition: var(--transition);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }
        
        .stat-number {
            font-size: 2.2rem;
            font-weight: 700;
            margin-bottom: 5px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            font-weight: 500;
        }
        
        .class-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }
        
        .class-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius-md);
            padding: 30px;
            box-shadow: var(--shadow-soft);
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.5);
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
        }
        
        .class-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100%;
            height: 5px;
            background: var(--primary-gradient);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.5s ease;
        }
        
        .class-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-strong);
        }
        
        .class-card:hover::before {
            transform: scaleX(1);
        }
        
        .class-name {
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: 25px;
            text-align: center;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.08);
            position: relative;
        }
        
        .class-name::after {
            content: '';
            position: absolute;
            bottom: -1px;
            right: 50%;
            transform: translateX(50%);
            width: 50px;
            height: 3px;
            background: var(--primary-gradient);
            border-radius: 3px;
        }
        
        .actions {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: auto;
        }
        
        .btn {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px 20px;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
            text-align: center;
            position: relative;
            overflow: hidden;
            z-index: 1;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(-100%);
            transition: transform 0.4s ease;
            z-index: -1;
        }
        
        .btn:hover::before {
            transform: translateX(0);
        }
        
        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        
        .btn i {
            margin-left: 10px;
            font-size: 1.2em;
        }
        
        .btn-attendance {
            background: var(--success-gradient);
            color: white;
        }
        
        .btn-add-grades {
            background: var(--warning-gradient);
            color: white;
        }
        
        .btn-view-grades {
            background: var(--info-gradient);
            color: white;
        }
        
        .empty-state {
            text-align: center;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            padding: 60px 40px;
            border-radius: var(--border-radius-md);
            box-shadow: var(--shadow-soft);
            max-width: 700px;
            margin: 0 auto;
            border: 1px solid rgba(255, 255, 255, 0.5);
            animation: fadeIn 1s ease-out;
        }
        
        .empty-state img {
            max-width: 250px;
            margin-bottom: 30px;
            filter: drop-shadow(0 10px 20px rgba(0, 0, 0, 0.1));
        }
        
        .empty-state h2 {
            color: var(--dark-text);
            margin-bottom: 20px;
            font-size: 2rem;
            font-weight: 700;
        }
        
        .empty-state p {
            color: #6c757d;
            font-size: 1.2rem;
            line-height: 1.8;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .floating-notification {
            position: fixed;
            bottom: 30px;
            left: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 50px;
            box-shadow: var(--shadow-medium);
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 1000;
            animation: slideInLeft 0.5s ease-out;
        }
        
        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--success-gradient);
            color: white;
            font-size: 1.2rem;
        }
        
        .notification-text {
            font-weight: 500;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            pointer-events: none;
        }
        
        .particle {
            position: absolute;
            border-radius: 50%;
            background: var(--primary-gradient);
            opacity: 0.3;
            animation: float 15s infinite linear;
        }
        
        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
            }
            100% {
                transform: translateY(-100vh) rotate(360deg);
            }
        }
        
        @media (max-width: 1200px) {
            .container {
                padding: 20px;
            }
        }
        
        @media (max-width: 768px) {
            h1 {
                font-size: 2.2rem;
            }
            
            .teacher-info {
                font-size: 1.2rem;
            }
            
            .class-container {
                grid-template-columns: 1fr;
            }
            
            .class-card {
                padding: 25px;
            }
            
            .stats-container {
                flex-direction: column;
                align-items: center;
            }
            
            .stat-card {
                width: 100%;
                max-width: 300px;
            }
        }
        
        @media (max-width: 480px) {
            header {
                padding: 20px;
            }
            
            h1 {
                font-size: 1.8rem;
            }
            
            .btn {
                padding: 12px 15px;
                font-size: 0.9rem;
            }
            
            .empty-state {
                padding: 40px 20px;
            }
            
            .empty-state h2 {
                font-size: 1.6rem;
            }
            
            .empty-state p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="background-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>
    
    <div class="particles" id="particles"></div>
    
    <div class="container">
        <header>
            <div class="header-content">
                <h1>الصفوف الدراسية</h1>
                <p class="teacher-info">مرحباً بك، <?= htmlspecialchars($teacherName) ?></p>
                <p class="welcome-text">هنا يمكنك إدارة صفوفك الدراسية، أخذ الحضور، إضافة العلامات وعرض تقارير الطلاب بكل سهولة</p>
            </div>
        </header>

        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-number"><?= count($classes) ?></div>
                <div class="stat-label">عدد الصفوف</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($classes) * 25 ?></div>
                <div class="stat-label">إجمالي الطلاب</div>
            </div>
          
        </div>

        <?php if (empty($classes)): ?>
            <div class="empty-state">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076478.png" alt="No classes">
                <h2>لا توجد صفوف حالياً</h2>
                <p>ليس لديك أي صفوف مسجلة لك في الوقت الحالي. يرجى التواصل مع الإدارة لإضافة الصفوف.</p>
            </div>
        <?php else: ?>
            <div class="class-container">
                <?php foreach ($classes as $class): ?>
                    <div class="class-card">
                        <div class="class-name"><?= htmlspecialchars($class['className']) ?></div>
                        <div class="actions">
                            <a href="attendance.php?classId=<?= $class['Id'] ?>" class="btn btn-attendance">
                                <i class="fas fa-clipboard-check"></i> أخذ الحضور
                            </a>
                            <a href="add_grades.php?classId=<?= $class['Id'] ?>" class="btn btn-add-grades">
                                <i class="fas fa-plus-circle"></i> إضافة العلامات
                            </a>
                            <a href="view_grades.php?classId=<?= $class['Id'] ?>" class="btn btn-view-grades">
                                <i class="fas fa-chart-bar"></i> عرض العلامات
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="floating-notification">
        <div class="notification-icon">
            <i class="fas fa-user-graduate"></i>
        </div>
        <div class="notification-text">مرحباً مجدداً! لديك <?= count($classes) ?> صفوف لإدارتها اليوم</div>
    </div>

    <script>
        // إنشاء جسيمات متحركة في الخلفية
        document.addEventListener('DOMContentLoaded', function() {
            const particlesContainer = document.getElementById('particles');
            const particleCount = 30;
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                
                // أحجام وألوان عشوائية
                const size = Math.random() * 20 + 5;
                const colors = [
                    'linear-gradient(135deg, #6a11cb 0%, #2575fc 100%)',
                    'linear-gradient(135deg, #ff6b6b 0%, #ff8e53 100%)',
                    'linear-gradient(135deg, #0ba360 0%, #3cba92 100%)',
                    'linear-gradient(135deg, #f46b45 0%, #eea849 100%)'
                ];
                
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                particle.style.background = colors[Math.floor(Math.random() * colors.length)];
                particle.style.opacity = Math.random() * 0.2 + 0.1;
                
                // وضعيات عشوائية
                particle.style.left = `${Math.random() * 100}%`;
                particle.style.top = `${Math.random() * 100}%`;
                
                // مدة وتأخير عشوائي للحركة
                const duration = Math.random() * 20 + 15;
                const delay = Math.random() * 5;
                particle.style.animationDuration = `${duration}s`;
                particle.style.animationDelay = `${delay}s`;
                
                particlesContainer.appendChild(particle);
            }
            
            // إضافة تأثيرات عند التمرير
            const classCards = document.querySelectorAll('.class-card');
            classCards.forEach(card => {
                card.addEventListener('mouseenter', () => {
                    card.style.transform = 'translateY(-10px) scale(1.02)';
                });
                
                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'translateY(0) scale(1)';
                });
            });
        });
    </script>
</body>
</html>