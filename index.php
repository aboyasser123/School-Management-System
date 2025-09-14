<?php
ob_start();
session_start();
include 'db_connect.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role']      = $user['role'];
            $_SESSION['email'] = $user['email']; 
            switch ($user['role']) {
                case 'admin':
                    header("Location: admin/dashboard.php");
                    break;
                case 'teacher':
                    header("Location: teacher/dashboard.php");
                    break;
                case 'student':
                    header("Location: student/dashboard.php");
                    break;
                default:
                    $error = "دور المستخدم غير معروف.";
            }
            exit();
        } else {
            $error = "كلمة المرور غير صحيحة.";
        }
    } else {
        $error = "لا يوجد مستخدم بهذا البريد.";
    }
}
?>

<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | منصة التعليم</title>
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

        .login-container {
            width: 100%;
            max-width: 500px;
            perspective: 1000px;
            animation: fadeInUp 0.8s ease-out;
        }

        .login-card {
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

        .login-card::before {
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

        .password-toggle {
            position: absolute;
            left: 40px;
            top: 40px;
            cursor: pointer;
            color: var(--text-light);
            font-size: 1.1rem;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        .btn-login {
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

        .btn-login::before {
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

        .btn-login:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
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

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .remember-me {
            display: flex;
            align-items: center;
        }

        .remember-me input {
            margin-left: 8px;
        }

        .forgot-password {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .forgot-password:hover {
            color: var(--primary-dark);
            text-decoration: underline;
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
            .login-card {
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
            
            .btn-login {
                padding: 12px;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
                display: block;
            }
            
            .login-container {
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
            .login-card {
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }
            
            .btn-login {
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
    
    <div class="login-container">
        <div class="login-card">
            <div class="card-header">
                <h1><i class="fas fa-sign-in-alt" style="margin-left: 10px;"></i>تسجيل الدخول</h1>
                <p>مرحبًا بعودتك! سجل الدخول للوصول إلى حسابك</p>
            </div>
            
            <div class="card-body">
                <?php if (!empty($error)): ?>
                    <div class="error-message">
                        <i class="fas fa-exclamation-circle"></i>
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label for="email"><i class="fas fa-envelope" style="margin-left: 5px;"></i> البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" class="form-control" required placeholder="أدخل بريدك الإلكتروني">
                        <span class="input-icon"><i class="fas fa-envelope"></i></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="password"><i class="fas fa-lock" style="margin-left: 5px;"></i> كلمة المرور</label>
                        <input type="password" id="password" name="password" class="form-control" required placeholder="أدخل كلمة المرور">
                        <span class="input-icon"><i class="fas fa-lock"></i></span>
                        <span class="password-toggle" id="togglePassword"><i class="fas fa-eye"></i></span>
                    </div>
                    
                    <div class="remember-forgot">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">تذكرني</label>
                        </div>
                        <a href="forgot_password.php" class="forgot-password">نسيت كلمة المرور؟</a>
                    </div>
                    
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt" style="margin-left: 8px;"></i>
                        تسجيل الدخول
                    </button>
                </form>
            </div>
            
            <div class="card-footer">
                ليس لديك حساب؟ <a href="create_account.php">إنشاء حساب جديد</a>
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

        // حفظ بيانات تسجيل الدخول عند اختيار "تذكرني"
        document.addEventListener('DOMContentLoaded', function() {
            const rememberCheckbox = document.querySelector('#remember');
            const emailInput = document.querySelector('#email');
            
            // تحقق مما إذا كان هناك بيانات محفوظة
            if(localStorage.getItem('rememberEmail') && localStorage.getItem('rememberEmail') === 'true') {
                rememberCheckbox.checked = true;
                emailInput.value = localStorage.getItem('savedEmail') || '';
            }
            
            // حفظ البيانات عند إرسال النموذج
            document.querySelector('form').addEventListener('submit', function() {
                if(rememberCheckbox.checked) {
                    localStorage.setItem('rememberEmail', 'true');
                    localStorage.setItem('savedEmail', emailInput.value);
                } else {
                    localStorage.removeItem('rememberEmail');
                    localStorage.removeItem('savedEmail');
                }
            });
        });
    </script>
</body>
</html>