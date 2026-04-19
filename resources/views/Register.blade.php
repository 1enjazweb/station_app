<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - محطتي</title>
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
            padding-top: calc(var(--navbar-height) + 40px);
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

        .nav-buttons .btn-login {
            background: var(--secondary);
            color: white;
            text-decoration: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            transition: var(--transition);
        }

        /* حاوية النموذج */
        .register-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 0 20px 50px;
        }

        .register-card {
            background: var(--white);
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .register-card h2 {
            color: var(--primary);
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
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
            background: #f8fafc;
            transition: var(--transition);
        }

        input:focus {
            outline: none;
            border-color: var(--primary);
            background: white;
            box-shadow: 0 0 0 4px rgba(30, 58, 138, 0.05);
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
            margin-top: 10px;
            transition: var(--transition);
        }

        .btn-submit:hover {
            background: #152e72;
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(30, 58, 138, 0.2);
        }

        .error-alert {
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            border-right: 4px solid #ef4444;
        }

        footer {
            text-align: center;
            padding: 30px;
            color: #94a3b8;
            font-size: 0.85rem;
            border-top: 1px solid #e2e8f0;
            margin-top: 20px;
        }

        @media (max-width: 480px) {
            .register-card { padding: 30px 20px; }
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
                <a href="{{ route('login') }}" class="btn-login">تسجيل الدخول</a>
            </div>
        </nav>
    </header>

    <div class="register-container">
        <div class="register-card">
            <h2>إنشاء حساب محطة جديدة</h2>

            @if ($errors->any())
                <div class="error-alert">
                    <ul style="list-style: none;">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-circle"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>عنوان المحطة</label>
                    <div class="input-wrapper">
                        <i class="fas fa-gas-pump"></i>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="مثال: محطة الأمل - تفرغ زينة" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>اسم صاحب المحطة</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user-tie"></i>
                        <input type="text" name="owner_name" value="{{ old('owner_name') }}" placeholder="الاسم الكامل" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone-alt"></i>
                        <input type="text" name="phone_number" value="{{ old('phone_number') }}" placeholder="رقم الموبايل" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>كلمة المرور</label>
                    <div class="input-wrapper">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" placeholder="****" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-user-plus"></i> إنشاء الحساب
                </button>
            </form>
        </div>
    </div>

    <footer>
        <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
    </footer>

</body>
</html>