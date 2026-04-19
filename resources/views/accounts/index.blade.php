<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الحسابات - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --danger: #ef4444;
            --success: #22c55e;
            --bg-body: #f8fafc;
            --white: #ffffff;
            --navbar-height: 70px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-body);
            padding-top: calc(var(--navbar-height) + 30px);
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
        .logo img { width: 40px; height: 40px; border-radius: 10px; border: 2px solid var(--secondary); }

        .btn-back {
            background: rgba(255,255,255,0.1);
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-back:hover { background: var(--secondary); }

        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px; }

        /* رأس الصفحة */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-section h1 { color: var(--primary); font-size: 1.8rem; }

        .btn-add {
            background-color: var(--success);
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(34, 197, 94, 0.2);
            transition: 0.3s;
        }
        .btn-add:hover { transform: translateY(-2px); filter: brightness(1.1); }

        /* تنسيق الجدول */
        .table-wrapper {
            background: var(--white);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse;
            text-align: right;
        }

        .styled-table thead tr {
            background-color: #f1f5f9;
            color: var(--primary);
        }

        .styled-table th, .styled-table td {
            padding: 18px 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        .account-badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 5px 12px;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .account-number {
            font-family: monospace;
            font-size: 1.1rem;
            color: var(--text-main);
            font-weight: 700;
        }

        /* أزرار الإجراءات */
        .actions { display: flex; gap: 10px; }
        
        .btn-edit {
            color: var(--accent, #3b82f6);
            text-decoration: none;
            background: #eff6ff;
            padding: 8px 12px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-edit:hover { background: var(--accent, #3b82f6); color: white; }

        .btn-delete {
            background: #fef2f2;
            color: var(--danger);
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-delete:hover { background: var(--danger); color: white; }

        footer {
            margin-top: 50px;
            padding: 20px;
            text-align: center;
            color: var(--text-muted, #64748b);
            border-top: 1px solid #e2e8f0;
        }

        @media (max-width: 600px) {
            .header-section { flex-direction: column; gap: 15px; align-items: flex-start; }
            .btn-add { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span>محطتي</span>
        </a>
        <a href="{{ route('station.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-right"></i> رجوع للرئيسية
        </a>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1><i class="fas fa-wallet" style="color: var(--secondary);"></i> حسابات المحطة</h1>
            <a href="{{ route('accounts.create') }}" class="btn-add">
                <i class="fas fa-plus-circle"></i> إضافة حساب جديد
            </a>
        </div>

        <div class="table-wrapper">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-tag"></i> نوع الحساب</th>
                        <th><i class="fas fa-hashtag"></i> رقم الحساب / المعرف</th>
                        <th><i class="fas fa-tools"></i> الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($accounts as $account)
                    <tr>
                        <td>
                            <div class="account-badge">
                                <i class="fas fa-university"></i>
                                {{ $account->account_type }}
                            </div>
                        </td>
                        <td><span class="account-number">{{ $account->account_number }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('accounts.edit', $account->id) }}" class="btn-edit" title="تعديل">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <form action="{{ route('accounts.destroy', $account->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الحساب؟')">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" title="حذف">
                                        <i class="fas fa-trash-alt"></i> حذف
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
    </footer>

</body>
</html>