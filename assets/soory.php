
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>النظام تحت الصيانة</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-color: #f8f9fa;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      text-align: center;
      direction: rtl;
    }

    .container {
      max-width: 500px;
      padding: 20px;
    }

    .icon {
      font-size: 80px;
      color: #ff9800;
      margin-bottom: 20px;
    }

    h1 {
      font-size: 32px;
      color: #333;
    }

    p {
      font-size: 18px;
      color: #555;
    }

    .loader {
      margin-top: 30px;
      border: 6px solid #eee;
      border-top: 6px solid #ff9800;
      border-radius: 50%;
      width: 50px;
      height: 50px;
      animation: spin 1s linear infinite;
      display: inline-block;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="icon">🚧</div>
    <h1>القسم تحت أعمال الصيانة</h1>
    <p>نقوم حالياً ببعض التحديثات لتحسين تجربتكم. الرجاء العودة لاحقاً.</p>
    <div class="loader"></div>
  </div>
</body>
</html>
