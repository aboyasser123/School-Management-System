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

// التحقق من classId
if (!isset($_GET['classId']) || !is_numeric($_GET['classId'])) {
    die("صف غير محدد");
}

$classId = intval($_GET['classId']);

// جلب اسم الصف
$stmt = $conn->prepare("SELECT className FROM classes WHERE Id = ?");
$stmt->bind_param("i", $classId);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows == 0) {
    die("الصف غير موجود");
}
$className = $res->fetch_assoc()['className'];

// جلب المواد
$stmt = $conn->prepare("
    SELECT s.Id, s.subject_name
    FROM subjects s
    JOIN schoolprogramme sp ON s.Id = sp.subjectId
    WHERE sp.classId = ? AND s.techerid = ?
");
$stmt->bind_param("ii", $classId, $teacherId);
$stmt->execute();
$subjectsResult = $stmt->get_result();

$subjects = [];
while ($row = $subjectsResult->fetch_assoc()) {
    $subjects[$row['Id']] = $row['subject_name'];
}

if (empty($subjects)) {
    die("لا توجد مواد تدرسها في هذا الصف.");
}

// جلب الطلاب مع التفاصيل
$stmt = $conn->prepare("
    SELECT Id, FirstName, LastName, email, phone, addres 
    FROM students WHERE classId = ?
");
$stmt->bind_param("i", $classId);
$stmt->execute();
$studentsResult = $stmt->get_result();

$students = [];
while ($row = $studentsResult->fetch_assoc()) {
    $students[] = $row;
}

// جلب العلامات
$grades = [];
if (!empty($subjects)) {
    $subjectIds = array_keys($subjects);
    $placeholders = implode(',', array_fill(0, count($subjectIds), '?'));
    $sql = "SELECT studentId, subjectId, graed FROM grades WHERE classId = ? AND subjectId IN ($placeholders)";
    $stmt = $conn->prepare($sql);

    $params = array_merge([$classId], $subjectIds);
    $types = str_repeat('i', count($params));
    $tmp = [];
    foreach ($params as $k => $v) $tmp[$k] = &$params[$k];
    array_unshift($tmp, $types);
    call_user_func_array([$stmt, 'bind_param'], $tmp);

    $stmt->execute();
    $gradesResult = $stmt->get_result();
    while ($row = $gradesResult->fetch_assoc()) {
        $grades[$row['studentId']][$row['subjectId']] = $row['graed'];
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عرض العلامات | نظام إدارة المدارس</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Tajawal', sans-serif; 
            background-color: #f1f5f9;
            padding: 0;
            margin: 0;
        }
        .container {
            padding: 15px;
            max-width: 100%;
            overflow-x: hidden;
        }
        .header-card {
            background: white; 
            padding: 15px; 
            border-radius: 10px;
            margin-bottom: 15px; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            border-right: 4px solid #2563eb;
        }
        .header-card h2 {
            font-size: 1.3rem;
            margin-bottom: 10px;
        }
        .grades-card {
            background: white; 
            border-radius: 10px; 
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        .card-header {
            background-color: #2563eb; 
            color: white; 
            padding: 12px 15px;
            font-weight: 600; 
            display: flex; 
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            border-radius: 10px 10px 0 0 !important;
        }
        .btn-export {
            padding: 5px 10px; 
            border-radius: 8px; 
            font-size: 0.8rem;
            margin: 3px;
        }
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .grades-table {
            width: 100%;
            min-width: 800px;
            border-collapse: collapse;
            font-size: 0.85rem;
        }
        .grades-table th, 
        .grades-table td {
            text-align: center; 
            padding: 8px; 
            border: 1px solid #e2e8f0;
        }
        .grades-table th {
            background: #f1f5f9;
            font-weight: 600;
        }
        .grade-missing {
            color: gray; 
            font-style: italic;
        }
        
        /* تحسينات للهواتف */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            .header-card {
                padding: 12px;
            }
            .header-card h2 {
                font-size: 1.2rem;
            }
            .card-header {
                padding: 10px;
                flex-direction: column;
                align-items: flex-start;
            }
            .export-buttons {
                margin-top: 10px;
                width: 100%;
                display: flex;
                justify-content: space-between;
            }
            .btn-export {
                flex: 1;
                margin: 0 5px;
                font-size: 0.75rem;
                padding: 5px 8px;
            }
            .grades-table {
                font-size: 0.8rem;
            }
            .grades-table th, 
            .grades-table td {
                padding: 6px 4px;
            }
        }
    </style>
</head>
<body>
<div class="container" id="grades-container">
    <div class="header-card">
        <h2><i class="fas fa-graduation-cap"></i> عرض العلامات</h2>
        <p class="mb-0">المعلم: <?= htmlspecialchars($teacherName) ?> | الصف: <?= htmlspecialchars($className) ?></p>
    </div>

    <div class="grades-card">
        <div class="card-header">
            <span><i class="fas fa-table"></i> جدول العلامات التفصيلي</span>
            <div class="export-buttons">
                <button class="btn btn-light btn-export" onclick="exportToPDF()">
                    <i class="fas fa-file-pdf"></i> PDF
                </button>
                <button class="btn btn-light btn-export" onclick="exportToExcel()">
                    <i class="fas fa-file-excel"></i> Excel
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="grades-table table-bordered">
                <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم الكامل</th>
                    <th>البريد</th>
                    <th>الهاتف</th>
                    <th>العنوان</th>
                    <?php foreach ($subjects as $subjectName): ?>
                        <th><?= htmlspecialchars($subjectName) ?></th>
                    <?php endforeach; ?>
                </tr>
                </thead>
                <tbody>
                <?php $i = 1; foreach ($students as $student): ?>
                
                     <tr> 
                       
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($student['FirstName'].' '.$student['LastName']) ?></td>
                        <td><?= htmlspecialchars($student['email']) ?></td>
                        <td><?= htmlspecialchars($student['phone']) ?></td>
                        <td><?= htmlspecialchars($student['addres']) ?></td>
                        <?php foreach ($subjects as $subjectId => $subjectName): ?>
                       
                             <td>
                                 <a href="add_grades.php">
                                <?= isset($grades[$student['Id']][$subjectId]) ? htmlspecialchars($grades[$student['Id']][$subjectId]) : '<span class="grade-missing">لم تُدرج</span>' ?>
                             </a> 
                            </td>
                       
                        <?php endforeach; ?>
                  
                </tr>
                 
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- pdfmake ومكتبة XLSX -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
function exportToPDF() {
    // بناء بيانات الجدول لـ pdfmake
    const tableBody = [];

    // رؤوس الجدول
    const headers = [];
    document.querySelectorAll(".grades-table thead th").forEach(th => {
        headers.push({ text: th.innerText.trim(), style: 'tableHeader', alignment: 'center' });
    });
    tableBody.push(headers);

    // صفوف البيانات
    document.querySelectorAll(".grades-table tbody tr").forEach(tr => {
        const rowData = [];
        tr.querySelectorAll('td').forEach(td => {
            rowData.push({ text: td.innerText.trim(), alignment: 'center' });
        });
        tableBody.push(rowData);
    });

    const docDefinition = {
        content: [
            { text: 'نظام إدارة المدارس', style: 'header', alignment: 'center' },
            { text: 'علامات الصف: <?= htmlspecialchars($className) ?>', style: 'subheader', alignment: 'center', margin: [0, 0, 0, 20] },
            {
                style: 'tableExample',
                table: {
                    headerRows: 1,
                    widths: Array(headers.length).fill('*'),
                    body: tableBody
                },
                layout: {
                    fillColor: function (rowIndex) {
                        return (rowIndex % 2 === 0) ? '#f3f3f3' : null;
                    }
                }
            }
        ],
        defaultStyle: {
            fontSize: 10,
            alignment: 'right'
        },
        styles: {
            header: { fontSize: 18, bold: true },
            subheader: { fontSize: 14 },
            tableHeader: { bold: true, fontSize: 12, color: 'black' }
        },
        pageOrientation: 'landscape',
        pageSize: 'A3',
    };

    pdfMake.createPdf(docDefinition).download('علامات_<?= htmlspecialchars($className) ?>.pdf');
}

function exportToExcel() {
    const wb = XLSX.utils.book_new();
    const ws = XLSX.utils.table_to_sheet(document.querySelector(".grades-table"));
    XLSX.utils.book_append_sheet(wb, ws, "العلامات");
    XLSX.writeFile(wb, "علامات_<?= htmlspecialchars($className) ?>.xlsx");
}
</script>
</body>
</html>