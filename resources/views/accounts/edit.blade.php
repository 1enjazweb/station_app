<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تعديل الحساب - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --danger: #ef4444;
            --bg-body: #f1f5f9;
            --white: #ffffff;
            --text-main: #1e293b;
            --navbar-height: 70px;
            --transition: all 0.3s ease;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-body);
            padding-top: calc(var(--navbar-height) + 50px);
            color: var(--text-main);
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

        .btn-back {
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

        /* حاوية النموذج */
        .form-container {
            max-width: 500px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .form-card {
            background: var(--white);
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .form-card h1 {
            color: var(--primary);
            font-size: 1.6rem;
            margin-bottom: 30px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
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
            color: var(--primary);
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
        }

        .actions {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-update {
            background: var(--primary);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: var(--transition);
        }

        .btn-update:hover { background: var(--secondary); transform: translateY(-2px); }

        .btn-cancel {
            background: #f1f5f9;
            color: #64748b;
            text-decoration: none;
            padding: 16px;
            border-radius: 12px;
            text-align: center;
            font-weight: 600;
            transition: var(--transition);
        }

        .btn-cancel:hover { background: #e2e8f0; color: var(--danger); }

        .error-box {
            background: #fee2e2;
            color: #b91c1c;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        footer { margin-top: 40px; text-align: center; color: #94a3b8; font-size: 0.85rem; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span>محطتي</span>
        </a>
        <a href="{{ route('accounts.index') }}" class="btn-back">
            <i class="fas fa-times"></i> إلغاء
        </a>
    </nav>

    <div class="form-container">
        <div class="form-card">
            <h1><i class="fas fa-edit"></i> تعديل الحساب</h1>

            @if ($errors->any())
                <div class="error-box">
                    <ul style="list-style: none;">
                        @foreach ($errors->all() as $error)
                            <li><i class="fas fa-exclamation-triangle"></i> {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('accounts.update', $account->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>نوع الحساب:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-university"></i>
                        <input type="text" name="account_type" value="{{ $account->account_type }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>رقم الحساب:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-hashtag"></i>
                        <input type="text" name="account_number" value="{{ $account->account_number }}" required>
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn-update">
                        <i class="fas fa-sync-alt"></i> تحديث البيانات
                    </button>
                    <a href="{{ route('accounts.index') }}" class="btn-cancel">إلغاء</a>
                </div>
            </form>
        </div>
        
        <footer>
            <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
        </footer>
    </div>

</body>
</html>