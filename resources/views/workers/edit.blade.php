<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل بيانات العامل - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --info: #0ea5e9;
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
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .logo { display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; font-weight: 700; }
        .logo img { width: 35px; height: 35px; border-radius: 8px; border: 2px solid var(--secondary); }

        .btn-cancel-nav {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }
        .btn-cancel-nav:hover { color: white; }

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
            border-top: 5px solid var(--info);
        }

        .form-card h2 {
            color: var(--primary);
            text-align: center;
            margin-bottom: 25px;
            font-size: 1.5rem;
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
            border-color: var(--info);
            background: white;
            box-shadow: 0 0 0 4px rgba(14, 165, 233, 0.1);
        }

        .pw-hint {
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 5px;
            display: block;
        }

        .btn-submit {
            width: 100%;
            background: var(--info);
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
            margin-top: 15px;
            transition: var(--transition);
        }

        .btn-submit:hover {
            background: var(--primary);
            transform: translateY(-2px);
        }

        .btn-cancel-link {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.9rem;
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
        <a href="{{ route('workers.index') }}" class="btn-cancel-nav">
            <i class="fas fa-times"></i> إلغاء التعديل
        </a>
    </nav>

    <div class="form-container">
        <div class="form-card">
            <h2><i class="fas fa-user-edit"></i> تعديل بيانات العامل</h2>

            <form action="{{ route('workers.update', $worker->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="form-group">
                    <label>اسم العامل:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-user"></i>
                        <input type="text" name="name" value="{{ $worker->name }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>رقم الهاتف:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-phone-alt"></i>
                        <input type="text" name="phone" value="{{ $worker->phone }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>كلمة المرور الجديدة:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-key"></i>
                        <input type="password" name="password" placeholder="أدخل كلمة مرور جديدة">
                    </div>
                    <small class="pw-hint">* اترك الحقل فارغاً إذا كنت لا ترغب في تغيير كلمة المرور الحالية.</small>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> حفظ التحديثات
                </button>

                <a href="{{ route('workers.index') }}" class="btn-cancel-link">العودة بدون حفظ</a>
            </form>
        </div>
        
        <footer>
            <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
        </footer>
    </div>

</body>
</html>