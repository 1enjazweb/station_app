<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة مادة للمخزون - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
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
            padding-top: calc(var(--navbar-height) + 40px);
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

        .btn-back-nav {
            background: rgba(255,255,255,0.15);
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }
        .btn-back-nav:hover { background: var(--secondary); }

        /* حاوية النموذج */
        .form-container {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 20px 40px;
        }

        .form-card {
            background: var(--white);
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .form-card h1 {
            color: var(--primary);
            font-size: 1.5rem;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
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
            color: var(--secondary);
        }

        input {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-family: inherit;
            font-size: 1rem;
            transition: var(--transition);
            background: #f8fafc;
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
            padding: 15px;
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
            background: var(--secondary);
            transform: translateY(-2px);
            box-shadow: 0 8px 15px rgba(249, 115, 22, 0.2);
        }

        .btn-cancel {
            display: block;
            text-align: center;
            margin-top: 15px;
            color: #64748b;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .btn-cancel:hover { color: #ef4444; }

        footer { text-align: center; padding: 20px; color: #94a3b8; font-size: 0.85rem; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span>محطتي</span>
        </a>
        <a href="{{ route('stocks.index') }}" class="btn-back-nav">
            <i class="fas fa-arrow-right"></i> رجوع للمخزن
        </a>
    </nav>

    <div class="form-container">
        <div class="form-card">
            <h1><i class="fas fa-plus-circle"></i> إضافة مادة جديدة</h1>
            
            <form action="{{ route('stocks.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label>النوع (مثال: مازوت، بنزين، زيوت):</label>
                    <div class="input-wrapper">
                        <i class="fas fa-gas-pump"></i>
                        <input type="text" name="type" placeholder="أدخل اسم المادة" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>الكمية الحالية (باللتر):</label>
                    <div class="input-wrapper">
                        <i class="fas fa-tint"></i>
                        <input type="number" name="quantity" placeholder="0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>سعر اللتر الواحدة (أوقية):</label>
                    <div class="input-wrapper">
                        <i class="fas fa-tag"></i>
                        <input type="number" step="0.01" name="price" placeholder="0.00" required>
                    </div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> حفظ في المخزن
                </button>
                
                <a href="{{ route('stocks.index') }}" class="btn-cancel">إلغاء العملية</a>
            </form>
        </div>
        
        <footer>
            <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
        </footer>
    </div>

</body>
</html>