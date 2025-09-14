<?php
session_start();

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'teacher') {
    header("Location: ../../index.php");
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
$classesCount = count($classes);

// جلب عدد الطلاب في صفوف المعلم
if ($classesCount > 0) {
    $classIds = implode(',', array_column($classes, 'Id'));
    $sql = "SELECT COUNT(*) AS total_students FROM students WHERE classId IN ($classIds)";
    $res = $conn->query($sql);
    $studentsCount = ($res) ? $res->fetch_assoc()['total_students'] : 0;
} else {
    $studentsCount = 0;
}

// جلب المواد التي يدرسها المعلم (مع الاسم)
$stmt = $conn->prepare("SELECT Id, subject_name FROM subjects WHERE techerid = ?");
$stmt->bind_param("i", $teacherId);
$stmt->execute();
$subjectsResult = $stmt->get_result();

$subjects = [];
while ($row = $subjectsResult->fetch_assoc()) {
    $subjects[] = $row;
}
$subjectCount = count($subjects);

// حساب الواجبات غير المصححة (درجات ناقصة)
if (!empty($classIds) && $subjectCount > 0) {
    $subjectIdsStr = implode(',', array_column($subjects, 'Id'));
    $sql = "SELECT COUNT(*) AS missing_grades FROM grades WHERE classId IN ($classIds) AND subjectId IN ($subjectIdsStr) AND (graed IS NULL OR graed = '')";
    $res = $conn->query($sql);
    $missingGrades = ($res) ? $res->fetch_assoc()['missing_grades'] : 0;
} else {
    $missingGrades = 0;
}

// رسائل الإدارة (مثال ثابت)
$messagesCount = 1;

// أيام الأسبوع بالأرقام => بالعربية (مطابقة لـ date('N'))
$weekDays = [
    1 => 'الأحد',
    2 => 'الإثنين',
    3 => 'الثلاثاء',
    4 => 'الأربعاء',
    5 => 'الخميس',
    6=>'الجمعة ',
    7=>'السبت '

];
$weekDaysP = [
    1 => 'الأحد',
    2 => 'الإثنين',
    3 => 'الثلاثاء',
    4 => 'الأربعاء',
    5 => 'الخميس',
  

];

$dayNum = date('N'); // 1=الإثنين ... 7=الأحد
$todayName = $weekDays[$dayNum];

// جلب جدول الحصص لكل أيام الأسبوع
$scheduleByDay = [];

foreach ($weekDays as $dayIndex => $dayName) {
    $scheduleByDay[$dayName] = [];

    $query = "
        SELECT 
            sp.period_number, 
            s.subject_name, 
            c.className, 
            sp.start_time, 
            sp.end_time
        FROM schoolprogramme sp
        INNER JOIN subjects s ON sp.subjectId = s.Id
        INNER JOIN classes c ON sp.classId = c.Id
        WHERE s.techerid = ? AND sp.day = ?
        ORDER BY sp.period_number ASC
    ";

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        die("خطأ في التحضير: " . $conn->error);
    }

    $stmt->bind_param("ii", $teacherId, $dayIndex);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $scheduleByDay[$dayName][] = [
            'period_number' => $row['period_number'],
            'subject_name' => $row['subject_name'],
            'className'    => $row['className'],
            'start_time'   => $row['start_time'],
            'end_time'     => $row['end_time'],
        ];
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>لوحة المعلم | <?= htmlspecialchars($teacherName) ?></title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="dashboard.css">
 
</head>
<body>
  <div class="container">
    <header>
      <h1>لوحة تحكم المعلم</h1>
      <p class="teacher-info">مرحباً بك أ. <?= htmlspecialchars($teacherName) ?></p>
      <div class="date-info">
        <i class="far fa-calendar-alt"></i>
        <span><?= date('Y/m/d') ?> - <?= $todayName ?></span>
      </div>
    </header>
    
    <div class="stats-grid">
      <a href="my_classes.php" class="stat-card classes">
        <h3><i class="fas fa-chalkboard"></i> صفوفي</h3>
        <div class="count"><?= $classesCount ?></div>
        <p class="description">إجمالي الصفوف التي تقوم بتدريسها</p>
        <i class="tclass"> أخذ حضور -- إضافة علامات -- عرض العلامات 
         </i>
      </a>
      
      <a href="class_details.php" class="stat-card students" >
        <h3><i class="fas fa-user-graduate"></i> الطلاب</h3>
        <div class="count"><?= $studentsCount ?></div>
        <p class="description">إجمالي عدد الطلاب في صفوفك</p>
      </a>
      
      <a href="../assets/soory.php" class="stat-card assignments">
        <h3><i class="fas fa-user-circle"></i> البيانات الشخصية</h3>
        <div class="count"><?= $missingGrades ?></div>
        <p class="description">العلامات الناقصة للتقييم</p>
      </a>
    </div>
    
    <div class="content-grid">
      <div class="schedule-section">
        <div class="section-header">
          <h2><i class="far fa-calendar-check"></i> جدول الحصص</h2>
        </div>
        
        <div class="tabs">
          <?php foreach ($weekDaysP as $index => $day): ?>
            <div class="tab <?= ($day == $todayName) ? 'active' : '' ?>" 
                 onclick="showDay('<?= $day ?>')">
              <i class="far <?= ($day == $todayName) ? 'fa-dot-circle' : 'fa-circle' ?>"></i>
              <?= $day ?>
            </div>
          <?php endforeach; ?>
        </div>
        
        <?php foreach ($weekDaysP as $index => $day): ?>
          <div id="<?= $day ?>" class="day-schedule <?= ($day == $todayName) ? 'active' : '' ?>">
            <table>
              <thead>
                <tr>
                  <th>الحصة</th>
                  <th>المادة</th>
                  <th>الصف</th>
                  <th>الوقت</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($scheduleByDay[$day])): ?>
                  <?php foreach ($scheduleByDay[$day] as $lesson): ?>
                    <tr>
                      <td><?= $lesson['period_number'] ?></td>
                      <td><?= $lesson['subject_name'] ?></td>
                      <td><?= $lesson['className'] ?></td>
                      <td><?= $lesson['start_time'] ?> - <?= $lesson['end_time'] ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4">
                      <div class="no-classes">
                        <i class="far fa-calendar-times"></i>
                        <p>لا توجد حصص لهذا اليوم</p>
                      </div>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        <?php endforeach; ?>
      </div>
      
      <div class="subjects-section">
        <div class="section-header">
          <h2><i class="fas fa-book-open"></i> المواد الدراسية</h2>
          <span class="count"><?= $subjectCount ?></span>
        </div>
        
        <ul class="subjects-list">
          <?php foreach ($subjects as $sub): ?>
            <li class="subject-item">
              <div class="subject-icon">
                <i class="fas fa-book"></i>
              </div>
              <span class="subject-name"><?= $sub['subject_name'] ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
  
  <div class="floating-notification">
    <div class="notification-icon">
      <i class="fas fa-bell"></i>
    </div>
    <div class="notification-text">
      لديك <?= $classesCount ?> صفوف و<?= $studentsCount ?> طالب لإدارتهم اليوم
    </div>
    <div class="notification-close" onclick="this.parentElement.style.display='none'">
      <i class="fas fa-times"></i>
    </div>
  </div>

  <script>
    function showDay(dayId) {
      // إخفاء جميع الجداول
      document.querySelectorAll('.day-schedule').forEach(day => {
        day.classList.remove('active');
      });
      
      // إلغاء تنشيط جميع الألسنة
      document.querySelectorAll('.tab').forEach(tab => {
        tab.classList.remove('active');
        tab.querySelector('i').className = 'far fa-circle';
      });
      
      // إظهار الجدول المحدد
      document.getElementById(dayId).classList.add('active');
      
      // تفعيل اللسان المحدد
      const clickedTab = event.target.closest('.tab');
      if (clickedTab) {
        clickedTab.classList.add('active');
        clickedTab.querySelector('i').className = 'far fa-dot-circle';
      }
    }
  </script>
</body>
</html>