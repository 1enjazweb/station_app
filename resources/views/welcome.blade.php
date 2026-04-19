<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - محطتي</title>
    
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
            padding-top: calc(var(--navbar-height) + 60px);
            direction: rtl;
        }

        /* النافبار */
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .logo { display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; font-weight: 700; }
        .logo img { width: 35px; height: 35px; border-radius: 8px; border: 2px solid var(--secondary); }

        .btn-register {
            background: rgba(255,255,255,0.1);
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-weight: 600;
            border: 1px solid rgba(255,255,255,0.3);
            transition: var(--transition);
        }
        .btn-register:hover { background: var(--secondary); border-color: var(--secondary); }

        /* حاوية تسجيل الدخول */
        .login-container {
            max-width: 480px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .login-card {
            background: var(--white);
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            text-align: center;
        }

        .login-card .welcome-icon {
            font-size: 3rem;
            color: var(--secondary);
            margin-bottom: 15px;
        }

        .login-card h2 {
            color: var(--primary);
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-card .subtitle {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 35px;
            line-height: 1.6;
        }

        .form-group { margin-bottom: 25px; text-align: right; }
        
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: 700;
            color: #475569;
            font-size: 0.95rem;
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
            border-radius: 15px;
            font-family: inherit;
            font-size: 1rem;
            background: #f8fafc;
            transition: var(--transition);
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.05);
        }

        .btn-login-submit {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: var(--transition);
        }

        .btn-login-submit:hover {
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(249, 115, 22, 0.2);
        }

        .error-box {
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            border-right: 4px solid #ef4444;
            text-align: right;
        }

        .forgot-pw {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            text-decoration: none;
            font-size: 0.9rem;
        }
        .forgot-pw:hover { color: var(--primary); }

        footer {
            text-align: center;
            padding: 40px;
            color: #94a3b8;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

    <header>
        <nav class="navbar">
            <a href="/" class="logo">
                <img src="{{ asset('images/logo.jfif') }}" alt="محطتي">
                <span>محطتي</span>
            </a>
            <div class="nav-buttons">
                <a href="{{ route('register') }}" class="btn-register">إنشاء حساب جديد</a>
            </div>
        </nav>
    </header>

    <div class="login-container">
        <div class="login-card">
            <div class="welcome-icon">
                <i class="fas fa-user-shield"></i>
            </div>
            
            {{-- عبارات ترحيبية راقية --}}
            <h2>أهلاً بعودتك، شريك النجاح</h2>
            <p class="subtitle">يسعدنا لقاؤك مجدداً.. لنبدأ يوماً مليئاً بالإنجاز في إدارة محطتك.</p>

            @if ($errors->any())
                <div class="error-box">
                    <ul style="list-style: none;">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-triangle"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone"></i>
                        <input type="text" name="phone_number" placeholder="أدخل رقم هاتفك المسجل" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label>كلمة المرور</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="أدخل كلمة المرور الخاصة بك" required>
                    </div>
                </div>

                <button type="submit" class="btn-login-submit">
                    تسجيل الدخول للوحة التحكم <i class="fas fa-sign-in-alt"></i>
                </button>

                <a href="#" class="forgot-pw">هل تواجه مشكلة في الدخول؟ تواصل مع الدعم الفني</a>
            </form>
        </div>
    </div>

    <footer>
        <p>بكل فخر، نعتز بكوننا جزءاً من نجاح استثماركم.</p>
        <p style="margin-top: 5px;">تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
    </footer>

</body>
</html>