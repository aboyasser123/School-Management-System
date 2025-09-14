<?php
session_start();
include 'db_connect.php';

$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);
    $role     = $_POST['role'];

    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $error_message = "⚠️ البريد الإلكتروني مستخدم بالفعل!";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $hashedPassword, $role);
        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $error_message = "حدث خطأ أثناء إنشاء الحساب. ❌";
        }
    }
}
?> 


<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل مستخدم جديد | منصة التعليم</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6c5ce7;
            --primary-dark: #5649c0;
            --primary-light: #a29bfe;
            --secondary: #00cec9;
            --accent: #fd79a8;
            --success: #00b894;
            --danger: #d63031;
            --text: #2d3436;
            --text-light: #636e72;
            --light: #f5f6fa;
            --white: #ffffff;
            --gray: #dfe6e9;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.15);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.2);
            --transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            --transition-bounce: all 0.5s cubic-bezier(0.68, -0.6, 0.32, 1.6);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Tajawal', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            line-height: 1.6;
            color: var(--text);
            position: relative;
            overflow-x: hidden;
        }

        /* تأثيرات الخلفية المتحركة */
        .bg-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: -1;
        }

        .bg-circle {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            opacity: 0.1;
            animation: float 15s infinite linear;
        }

        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
            100% { transform: translateY(0) rotate(360deg); }
        }

        .register-container {
            width: 100%;
            max-width: 500px;
            perspective: 1000px;
            animation: fadeInUp 0.8s ease-out;
        }

        .register-card {
            position: relative;
            width: 100%;
            background: var(--white);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            transform-style: preserve-3d;
            transition: var(--transition);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .register-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to bottom right,
                rgba(255, 255, 255, 0.3) 0%,
                rgba(255, 255, 255, 0) 60%
            );
            transform: rotate(30deg);
            pointer-events: none;
        }

        .card-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 30px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .card-header::after {
            content: '';
            position: absolute;
            bottom: -50px;
            right: -50px;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -30px;
            left: -30px;
            width: 100px;
            height: 100px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .card-header h1 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }

        .card-header p {
            opacity: 0.9;
            font-size: 0.9rem;
            position: relative;
            z-index: 1;
        }

        .card-body {
            padding: 30px;
            position: relative;
        }

        .error-message {
            background-color: rgba(214, 48, 49, 0.1);
            color: var(--danger);
            border-left: 4px solid var(--danger);
            padding: 12px 15px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: shake 0.5s;
            font-size: 0.9rem;
        }

        .error-message i {
            font-size: 1.2rem;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--primary-dark);
            font-size: 0.95rem;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 38px;
            color: var(--primary);
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid var(--gray);
            border-radius: var(--radius-md);
            font-size: 1rem;
            transition: var(--transition);
            background-color: var(--light);
            color: var(--text);
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(108, 92, 231, 0.2);
            outline: none;
            background-color: var(--white);
        }

        .form-control:focus + .input-icon {
            color: var(--accent);
            transform: scale(1.2);
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%236c5ce7' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 15px center;
            background-size: 12px;
            padding-right: 35px;
        }

        .password-toggle {
            position: absolute;
            left: 15px;
            top: 38px;
            cursor: pointer;
            color: var(--text-light);
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .btn-submit {
            width: 100%;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 14px;
            font-size: 1.1rem;
            font-weight: 600;
            border: none;
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition-bounce);
            margin-top: 10px;
            box-shadow: var(--shadow-md);
            position: relative;
            overflow: hidden;
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.2),
                transparent
            );
            transition: var(--transition);
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .card-footer {
            text-align: center;
            padding: 20px;
            border-top: 1px solid var(--gray);
            font-size: 0.95rem;
            color: var(--text-light);
        }

        .card-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
            position: relative;
        }

        .card-footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            right: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }

        .card-footer a:hover {
            color: var(--primary-dark);
        }

        .card-footer a:hover::after {
            width: 100%;
            left: 0;
            right: auto;
        }

        /* Animations */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-5px); }
            40%, 80% { transform: translateX(5px); }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .register-card {
                border-radius: var(--radius-lg);
            }
            
            .card-header {
                padding: 25px 15px;
            }
            
            .card-header h1 {
                font-size: 1.5rem;
            }
            
            .card-body {
                padding: 25px 20px;
            }
            
            .btn-submit {
                padding: 12px;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
                display: block;
            }
            
            .register-container {
                margin-top: 30px;
                margin-bottom: 30px;
            }
            
            .card-header {
                padding: 20px 15px;
                border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            }
            
            .card-header h1 {
                font-size: 1.3rem;
            }
            
            .card-body {
                padding: 20px 15px;
            }
            
            .form-control {
                padding: 10px 15px 10px 40px;
                font-size: 0.95rem;
            }
            
            .input-icon, .password-toggle {
                top: 33px;
                font-size: 1rem;
            }
            
            .error-message {
                padding: 10px 12px;
                font-size: 0.9rem;
            }
            
            .bg-circle {
                display: none;
            }
        }

        /* تأثيرات إضافية للهاتف */
        @media (max-width: 576px) {
            .register-card {
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }
            
            .btn-submit {
                margin-top: 15px;
            }
            
            .form-group {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="bg-pattern">
        <div class="bg-circle" style="width: 300px; height: 300px; top: -100px; right: -100px; animation-duration: 20s;"></div>
        <div class="bg-circle" style="width: 200px; height: 200px; bottom: 50px; left: 50px; animation-duration: 25s; animation-delay: 2s;"></div>
        <div class="bg-circle" style="width: 150px; height: 150px; top: 30%; left: 60%; animation-duration: 18s; animation-delay: 1s;"></div>
    </div>
    
    <div class="register-container">
        <div class="register-card">
            <div class="card-header">
                <h1><i class="fas fa-user-plus" style="margin-left: 10px;"></i>إنشاء حساب جديد</h1>
             </div>
            
            <div class="card-body">
                <?php if (!empty($error_message)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error_message; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name"><i class="fas fa-user" style="margin-left: 5px;"></i> الاسم الكامل</label>
                        <input type="text" id="name" name="name" class="form-control" required placeholder="أدخل اسمك الكامل">
                        <span class="input-icon"><i class="fas fa-user"></i></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope" style="margin-left: 5px;"></i> البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" class="form-control" required placeholder="example@domain.com">
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock" style="margin-left: 5px;"></i> كلمة المرور</label>
                        <input type="password" id="password" name="password" class="form-control" required placeholder="••••••••">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <span class="password-toggle" id="togglePassword"><i class="fas fa-eye"></i></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="role"><i class="fas fa-user-tag" style="margin-left: 5px;"></i> الدور</label>
                        <select id="role" name="role" class="form-control" required>
                            <option value="" disabled selected>اختر دورك</option>
                            <option value="student">طالب</option>
                            <option value="teacher">معلم</option>
                            <!-- <option value="admin">مدير</option> -->
                        </select>
                        <span class="input-icon"><i class="fas fa-user-tag"></i></span>
                    </div>
                    
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-user-plus" style="margin-left: 8px;"></i>
                        تسجيل الحساب
                    </button>
                </form>
            </div>
            
            <div class="card-footer">
                لديك حساب بالفعل؟ <a href="index.php">سجل الدخول الآن</a>
            </div>
        </div>
    </div>

    <script>
        // إظهار/إخفاء كلمة المرور
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');
        
        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
        });

        // تأثيرات عند تحميل الصفحة
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('.form-control');
            
            inputs.forEach(input => {
                // حفظ القيم عند تحديث الصفحة
                if(input.type !== 'password') {
                    input.value = localStorage.getItem(input.id) || '';
                }
                
                input.addEventListener('input', () => {
                    if(input.type !== 'password') {
                        localStorage.setItem(input.id, input.value);
                    }
                });
            });
        });
    </script>
</body>
</html>