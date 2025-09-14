<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../../index.php");
    exit();
}

include '../../db_connect.php';

// أيام الأسبوع
$days = [
    1 => 'الأحد',
    2 => 'الإثنين',
    3 => 'الثلاثاء',
    4 => 'الأربعاء',
    5 => 'الخميس',
];

$periodsCount = 5;  
$periodTimes = [
    1 => '08:00 - 09:00',
    2 => '09:15 - 10:15',
    3 => '10:30 - 11:30',
    4 => '11:45 - 12:45',
    5 => '13:00 - 14:00',
];

// جلب بيانات الجدول
$sql = "
SELECT sp.*, s.subject_name, t.FirstName, t.LastName, c.className AS class_name
FROM schoolprogramme sp
LEFT JOIN subjects s ON sp.subjectId = s.Id
LEFT JOIN techers t ON s.techerid = t.Id
LEFT JOIN classes c ON sp.classId = c.Id
ORDER BY sp.day, sp.period_number
";

$result = $conn->query($sql);
$schedule = [];
while ($row = $result->fetch_assoc()) {
    $day = (int)$row['day'];
    $period = (int)$row['period_number'];
    $schedule[$day][$period][] = $row;
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
 <head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>الجدول المدرسي</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css">
 <link rel="stylesheet" href="schedule_list.css">
 <style>

</style>
</head>
<body>
<canvas id="bgCanvas"></canvas>

<div class="container py-4">
    <div class="header animate__animated animate__fadeInDown">
        <h1><i class="fas fa-calendar-alt me-2"></i> الجدول المدرسي</h1>
        <p>عرض كامل للجدول الأسبوعي للمدرسة</p>
    </div>
  <div class="quick-links mt-4 d-flex flex-wrap">
    <a href="add_schedule.php" class="btn-action btn-add">
        <i class="fas fa-plus-circle"></i>
        <span>إضافة حصة</span>
        <div class="btn-glow"></div>
    </a>
    <a href="edit_schedule.php" class="btn-action btn-edit">
        <i class="fas fa-calendar-edit"></i>
        <span>تعديل حصة</span>
        <div class="btn-glow"></div>
    </a>
    <a href="delete.php" class="btn-action btn-edit">
        <i class="fas fa-calendar-edit"></i>
        <span>حذف حصة</span>
        <div class="btn-glow"></div>
    </a>
  </div>
</div>
    <div class="table-container table-responsive animate__animated animate__fadeInUp">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>اليوم / الحصة</th>
                    <?php foreach ($periodTimes as $num => $time): ?>
                        <th>
                            الحصة <?= $num ?>
                            <small class="d-block"><?= $time ?></small>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($days as $dayNum => $dayName): ?>
                    <tr data-aos="fade-up">
                        <th><?= $dayName ?></th>
                        <?php for ($p = 1; $p <= $periodsCount; $p++): ?>
                            <td>
                                <?php if (!empty($schedule[$dayNum][$p])): ?>
                                    <?php foreach ($schedule[$dayNum][$p] as $entry): ?>
                                        <?php
                                            $subject = htmlspecialchars($entry['subject_name'] ?? 'غير محدد');
                                            $teacher = htmlspecialchars(trim($entry['FirstName'].' '.$entry['LastName'])) ?: 'لم يُحدد مدرس';
                                            $class = htmlspecialchars($entry['class_name'] ?? 'غير محدد');
                                        ?>
                                        <div class="lesson-card animate__animated animate__fadeIn">
                                            <div class="subject"><i class="fas fa-book-open"></i><?= $subject ?></div>
                                            <div class="teacher"><i class="fas fa-user-tie"></i><?= $teacher ?></div>
                                            <div class="class"><i class="fas fa-users"></i><?= $class ?></div>
                                              
               

                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="empty-cell">—</div>
                                <?php endif; ?>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<a href="javascript:history.back()" class="back-btn animate__animated animate__fadeInLeft">
    <i class="fas fa-arrow-left"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
// Initialize AOS animations
AOS.init({
    duration: 800,
    easing: 'ease-in-out',
    once: true,
    offset: 50
});

// خلفية متحركة
const canvas = document.getElementById('bgCanvas');
const ctx = canvas.getContext('2d');
let w,h;
function resize(){ w=canvas.width=window.innerWidth; h=canvas.height=window.innerHeight; }
window.addEventListener('resize',resize); resize();

const particles=[]; const num=120;
for(let i=0;i<num;i++){
    particles.push({
        x:Math.random()*w,
        y:Math.random()*h,
        dx:(Math.random()-0.5)*1.5,
        dy:(Math.random()-0.5)*1.5,
        size:Math.random()*3+1,
        hue:200+Math.random()*40
    });
}

function animate(){
    ctx.clearRect(0,0,w,h);
    for(let i=0;i<num;i++){
        let p=particles[i];
        p.x+=p.dx; p.y+=p.dy;
        if(p.x<0||p.x>w)p.dx*=-1; if(p.y<0||p.y>h)p.dy*=-1;
        ctx.fillStyle=`hsla(${p.hue},100%,60%,0.9)`; 
        ctx.shadowColor=`hsla(${p.hue},100%,70%,0.8)`; 
        ctx.shadowBlur=10;
        ctx.beginPath(); ctx.arc(p.x,p.y,p.size,0,Math.PI*2); ctx.fill();
        for(let j=i+1;j<num;j++){
            let p2=particles[j];
            let dist=Math.hypot(p.x-p2.x,p.y-p2.y);
            if(dist<150){
                ctx.strokeStyle=`hsla(${p.hue},100%,70%,${1-dist/150})`;
                ctx.lineWidth=1.5;
                ctx.beginPath(); ctx.moveTo(p.x,p.y); ctx.lineTo(p2.x,p2.y); ctx.stroke();
            }
        }
    }
    requestAnimationFrame(animate);
}
animate();

// Add hover effect to table cells
document.querySelectorAll('.table td').forEach(cell => {
    cell.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.02)';
        this.style.zIndex = '10';
        this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.2)';
    });
    
    cell.addEventListener('mouseleave', function() {
        this.style.transform = '';
        this.style.zIndex = '';
        this.style.boxShadow = '';
    });
});
</script>
</body>
</html>