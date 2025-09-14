<?php
session_start();

// التأكد من أن المستخدم مدير
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../db_connect.php';

// جلب الإحصائيات
$studentCount = $conn->query("SELECT COUNT(*) FROM students")->fetch_row()[0];
$teacherCount = $conn->query("SELECT COUNT(*) FROM techers")->fetch_row()[0];
$classCount = $conn->query("SELECT COUNT(*) FROM classes")->fetch_row()[0];
$subjectCount = $conn->query("SELECT COUNT(*) FROM subjects")->fetch_row()[0];

$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>لوحة تحكم المدير</title>
<link rel="stylesheet" href="../branding.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Tajawal', sans-serif;
        margin: 0;
        overflow-x: hidden;
        color: #fff;
        background: #0b0f1a;
    }

    /* الخلفية */
    #bgCanvas {
        position: fixed;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        z-index: -1;
        background: #0b0f1a;
    }

    /* Sidebar - تحسين للهاتف */
    .sidebar {
        position: fixed;
        right: 0;
        top: 0;
        width: 240px;
        height: 100vh;
        background: rgba(0,0,0,0.9);
        backdrop-filter: blur(10px);
        border-left: 2px solid #1e90ff;
        box-shadow: -2px 0 20px rgba(30,144,255,0.2);
        display: flex;
        flex-direction: column;
        padding: 20px 10px;
        z-index: 1000;
        transition: transform 0.3s ease;
    }
    
    .sidebar-collapse {
        transform: translateX(100%);
    }
    
    .sidebar-toggle {
        display: none;
        position: fixed;
        top: 20px;
        right: 20px;
        background: rgba(30,144,255,0.7);
        color: white;
        border: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        font-size: 1.5rem;
        z-index: 1100;
        cursor: pointer;
        box-shadow: 0 0 15px rgba(30,144,255,0.5);
    }

    .sidebar h3 {
        color: #1e90ff;
        font-weight: 700;
        text-align: center;
        margin-bottom: 30px;
        text-shadow: 0 0 10px rgba(30,144,255,0.4);
    }
    .sidebar a {
        color: #bcdfff;
        text-decoration: none;
        padding: 12px 15px;
        margin: 5px 0;
        border-radius: 8px;
        display: flex;
        align-items: center;
        transition: 0.3s;
    }
    .sidebar a i {
        margin-left: 10px;
        color: #1e90ff;
        width: 25px;
        text-align: center;
    }
    .sidebar a:hover {
        background: rgba(30,144,255,0.2);
        color: #fff;
        transform: translateX(-5px);
    }

    /* محتوى الصفحة - تحسين للهاتف */
    .content {
        margin-right: 260px;
        padding: 20px;
        transition: margin 0.3s ease;
    }
    
    .admin-header {
        background: rgba(0,0,0,0.6);
        backdrop-filter: blur(8px);
        padding: 20px;
        margin-bottom: 30px;
        border-bottom: 2px solid #1e90ff;
        box-shadow: 0 0 20px rgba(30,144,255,0.2);
        border-radius: 12px;
    }

    .admin-header h1 {
        font-size: 1.9rem;
        font-weight: 700;
        text-shadow: 0 0 10px rgba(255,255,255,0.2);
    }

    /* بطاقات الإحصائيات - تحسين للهاتف */
    .stat-card {
        background: rgba(255,255,255,0.07);
        border-radius: 16px;
        padding: 25px 20px;
        text-align: center;
        border: 1px solid rgba(255,255,255,0.15);
        /* backdrop-filter: blur(2px); */
        box-shadow: 0 0 20px rgba(30,144,255,0.15);
        transition: 0.4s;
        margin-bottom: 20px;
    }
    .stat-card:hover {
        transform: translateY(-7px);
        box-shadow: 0 0 35px rgba(30,144,255,0.4);
    }
    .stat-icon {
        font-size: 2.3rem;
        color: #1e90ff;
        background: rgba(30,144,255,0.1);
        border-radius: 50%;
        width: 70px; height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        box-shadow: 0 0 15px rgba(30,144,255,0.3);
    }
    .stat-number {
        font-size: 2.4rem;
        font-weight: 800;
        color: #fff;
        margin-bottom: 8px;
        text-shadow: 0 0 10px rgba(255,255,255,0.25);
    }
    .card-title {
        font-size: 1.3rem;
        color: #cde5ff;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .text-muted {color: #a0bcd4 !important;}

    /* تحسينات للهاتف */
    @media (max-width: 992px) {
        .sidebar {
            width: 220px;
        }
        .content {
            margin-right: 240px;
        }
        .admin-header h1 {
            font-size: 1.7rem;
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            font-size: 2rem;
        }
        .stat-number {
            font-size: 2rem;
        }
        .card-title {
            font-size: 1.1rem;
        }
    }
    
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(100%);
        }
        .sidebar.active {
            transform: translateX(0);
        }
        .sidebar-toggle {
            display: block;
        }
        .content {
            margin-right: 0;
            padding: 15px;
        }
        .admin-header {
            padding: 15px;
            margin-bottom: 20px;
        }
        .admin-header h1 {
            font-size: 1.5rem;
            padding-right: 50px;
        }
        .stat-card {
            padding: 20px 15px;
        }
    }
    
    @media (max-width: 576px) {
        .admin-header h1 {
            font-size: 1.3rem;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            font-size: 1.8rem;
        }
        .stat-number {
            font-size: 1.8rem;
        }
        .card-title {
            font-size: 1rem;
        }
        .text-muted {
            font-size: 0.9rem;
        }
    }
</style>
</head>
<body>
<canvas id="bgCanvas"></canvas>

<!-- زر تبديل القائمة الجانبية للهاتف -->
<button class="sidebar-toggle" id="sidebarToggle">
    <i class="fas fa-bars"></i>
</button>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <h3>القائمة الرئيسية</h3>
    <a href="../Student_list_procedures/Student_list.php"><i class="fas fa-user-graduate"></i> الطلاب</a>
    <a href="teachers_procedures/teachers_list.php"><i class="fas fa-chalkboard-teacher"></i> المعلمين</a>
    <a href="classes_list.php"><i class="fas fa-school"></i> الصفوف</a>
    <a href="subjects_procedures/subjects_list.php"><i class="fas fa-book"></i> المواد</a>
    <a href="School programme/schedule_list.php"><i class="fas fa-calendar-alt"></i> الجدول المدرسي</a>
</div>

<!-- Main Content -->
<div class="content" id="mainContent">
    <div class="admin-header">
        <h1><i class="fas fa-user-shield"></i> أهلاً بك أ. <?php echo $_SESSION['user_name']; ?> في لوحة التحكم الإدارية</h1>
    </div>

    <div class="row g-4">
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
                <h5 class="card-title">الطلاب</h5>
                <div class="stat-number"><?= number_format($studentCount) ?></div>
                <p class="text-muted">إجمالي الطلاب المسجلين</p>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                <h5 class="card-title">المعلمين</h5>
                <div class="stat-number"><?= number_format($teacherCount) ?></div>
                <p class="text-muted">عدد الكادر التدريسي</p>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-school"></i></div>
                <h5 class="card-title">الصفوف</h5>
                <div class="stat-number"><?= number_format($classCount) ?></div>
                <p class="text-muted">عدد الصفوف الدراسية</p>
            </div>
        </div>
        <div class="col-xl-3 col-lg-6 col-md-6 col-sm-12">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-book"></i></div>
                <h5 class="card-title">المواد</h5>
                <div class="stat-number"><?= number_format($subjectCount) ?></div>
                <p class="text-muted">إجمالي المواد الدراسية</p>
            </div>
        </div>
    </div>
</div>

<script>
// الخلفية المتحركة
const canvas = document.getElementById('bgCanvas');
const ctx = canvas.getContext('2d');
let w,h;
function resize(){
  w = canvas.width = window.innerWidth;
  h = canvas.height = window.innerHeight;
}
window.addEventListener('resize',resize);
resize();

const particles = [];
const numParticles = 100; 
for(let i=0;i<numParticles;i++){
  particles.push({
    x: Math.random()*w,
    y: Math.random()*h,
    dx: (Math.random()-0.5)*1.2,
    dy: (Math.random()-0.5)*1.2,
    size: Math.random()*2+1,
    hue: 200 + Math.random()*40
  });
}

const mouse = { x: null, y: null };
canvas.addEventListener('mousemove', e => {
    mouse.x = e.clientX;
    mouse.y = e.clientY;
});
canvas.addEventListener('mouseleave', e => {
    mouse.x = null;
    mouse.y = null;
});

let time = 0;
function animate(){
  ctx.clearRect(0,0,w,h);
  time += 0.03;

  for(let i=0;i<numParticles;i++){
    let p1 = particles[i];
    p1.x += p1.dx;
    p1.y += p1.dy;
    if(p1.x<0||p1.x>w) p1.dx*=-1;
    if(p1.y<0||p1.y>h) p1.dy*=-1;
    
    if(mouse.x && mouse.y){
      const distToMouse = Math.hypot(mouse.x - p1.x, mouse.y - p1.y);
      if(distToMouse < 120){
        p1.x += (mouse.x - p1.x) * 0.01;
        p1.y += (mouse.y - p1.y) * 0.01;
      }
    }

    let pulse = Math.sin(time + i) * 1 + 2;

    p1.hue += 0.2;
    if(p1.hue > 240) p1.hue = 200;

    ctx.fillStyle = `hsla(${p1.hue}, 100%, 60%, 0.9)`;
    ctx.shadowColor = `hsla(${p1.hue}, 100%, 70%, 0.8)`;
    ctx.shadowBlur = 10;
    ctx.beginPath();
    ctx.arc(p1.x,p1.y,pulse*0.6,0,Math.PI*2);
    ctx.fill();

    for(let j=i+1;j<numParticles;j++){
      let p2 = particles[j];
      let dist = Math.hypot(p1.x-p2.x,p1.y-p2.y);
      if(dist<150){
        let alpha = 1 - dist/150;
        ctx.strokeStyle = `hsla(${p1.hue}, 100%, 70%, ${alpha})`;
        ctx.shadowColor = `hsla(${p1.hue}, 100%, 70%, ${alpha*0.8})`;
        ctx.shadowBlur = 12;
        ctx.lineWidth = 0.7;
        ctx.beginPath();
        ctx.moveTo(p1.x,p1.y);
        ctx.lineTo(p2.x,p2.y);
        ctx.stroke();
      }
    }

    if(mouse.x && mouse.y){
      let distMouse = Math.hypot(mouse.x-p1.x,mouse.y-p1.y);
      if(distMouse < 150){
        let alpha = 1-distMouse/150;
        ctx.strokeStyle = `hsla(190, 100%, 60%, ${alpha})`;
        ctx.shadowColor = `hsla(190, 100%, 70%, ${alpha})`;
        ctx.shadowBlur = 15;
        ctx.lineWidth = 0.8;
        ctx.beginPath();
        ctx.moveTo(mouse.x,mouse.y);
        ctx.lineTo(p1.x,p1.y);
        ctx.stroke();
      }
    }
  }
  
  ctx.shadowBlur = 0;
  requestAnimationFrame(animate);
}
animate();

// تبديل القائمة الجانبية للهاتف
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.getElementById('sidebar');
const mainContent = document.getElementById('mainContent');

sidebarToggle.addEventListener('click', function() {
    sidebar.classList.toggle('active');
});

// إغلاق القائمة عند النقر خارجها
document.addEventListener('click', function(event) {
    if (window.innerWidth <= 768) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnToggle = sidebarToggle.contains(event.target);
        
        if (!isClickInsideSidebar && !isClickOnToggle && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    }
});
</script>
</body>
</html>