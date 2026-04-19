<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة عامل - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --bg-body: #f1f5f9;
            --white: #ffffff;
            --navbar-height: 70px;
            --transition: all 0.3s ease;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-body);
            padding-top: calc(var(--navbar-height) + 50px);
            direction: rtl;
        }

        /* النافبار الثابتة */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--navbar-height);
            background: var(--primary);
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 30px;
            z-index: 1000;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .logo { display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; font-weight: 700; }
        .logo img { width: 35px; height: 35px; border-radius: 8px; border: 2px solid var(--secondary); }

        .btn-back-nav {
            background: rgba(255,255,255,0.15);
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .form-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 0 20px 50px;
        }

        .form-card {
            background: var(--white);
            padding: 40px 30px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-bottom: 5px solid var(--secondary);
        }

        .form-card h2 {
            color: var(--primary);
            text-align: center;
            margin-bottom: 10px;
            font-size: 1.5rem;
        }

        .form-card .info-text {
            background: #fff7ed;
            color: #9a3412;
            padding: 10px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 25px;
            text-align: center;
            border: 1px dashed #fdba74;
        }

        .form-group { margin-bottom: 20px; }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #475569;
            font-size: 0.9rem;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        input {
            width: 100%;
            padding: 14px 45px 14px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            transition: var(--transition);
            background: #f8fafc;
        }

        input:focus {
            outline: none;
            border-color: var(--secondary);
            background: white;
            box-shadow: 0 0 0 4px rgba(249, 115, 22, 0.05);
        }

        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
            transition: var(--transition);
        }

        .btn-submit:hover {
            background: #152e72;
            transform: translateY(-2px);
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #94a3b8;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span>محطتي</span>
        </a>
        <a href="{{ route('workers.index') }}" class="btn-back-nav">
            <i class="fas fa-arrow-right"></i> عودة للقائمة
        </a>
    </nav>

    <div class="form-container">
        <div class="form-card">
            <h2><i class="fas fa-user-plus"></i> إضافة عامل جديد</h2>
            <div class="info-text">
                <i class="fas fa-info-circle"></i> سيستخدم العامل رقم الهاتف للدخول إلى حسابه.
            </div>

            <form action="{{ route('workers.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>الاسم الكامل:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" name="name" placeholder="اسم العامل الثلاثي" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label>رقم الهاتف (اسم المستخدم):</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone-alt"></i>
                        <input type="text" name="phone" placeholder="أدخل رقم الهاتف" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>تعيين كلمة المرور:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="كلمة مرور الدخول" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-check-circle"></i> اعتماد العامل الجديد
                </button>
            </form>
        </div>
        
        <footer>
            <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
        </footer>
    </div>

</body>
</html>