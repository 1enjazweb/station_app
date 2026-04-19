<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة العمال - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --danger: #e11d48;
            --bg-body: #f1f5f9;
            --white: #ffffff;
            --navbar-height: 70px;
            --transition: all 0.3s ease;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-body);
            padding-top: calc(var(--navbar-height) + 30px);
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

        .container { max-width: 900px; margin: 0 auto; padding: 0 20px; }

        /* رأس الصفحة */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header-section h1 { color: var(--primary); font-size: 1.6rem; display: flex; align-items: center; gap: 10px; }

        .btn-add {
            background-color: var(--secondary);
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            display: flex; align-items: center; gap: 8px;
            transition: var(--transition);
        }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(249, 115, 22, 0.3); }

        /* الجدول */
        .table-card {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        table { width: 100%; border-collapse: collapse; text-align: right; }
        th { background: #f8fafc; padding: 18px 15px; color: var(--primary); font-weight: 700; border-bottom: 2px solid #e2e8f0; }
        td { padding: 15px; border-bottom: 1px solid #f1f5f9; color: #475569; }

        .worker-name { display: flex; align-items: center; gap: 12px; font-weight: 600; color: #1e293b; }
        .worker-avatar {
            width: 35px; height: 35px; background: #e0f2fe; color: var(--primary);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
        }

        .phone-link { color: #64748b; text-decoration: none; display: flex; align-items: center; gap: 5px; }
        .phone-link:hover { color: var(--primary); }

        /* الأزرار */
        .actions { display: flex; gap: 8px; }
        .btn-edit {
            background: #f1f5f9; color: var(--primary);
            padding: 8px 12px; border-radius: 8px; text-decoration: none; font-size: 0.85rem;
            transition: 0.3s;
        }
        .btn-edit:hover { background: var(--primary); color: white; }

        .btn-delete {
            background: #fff1f2; color: var(--danger);
            padding: 8px 12px; border-radius: 8px; border: none; font-family: inherit;
            cursor: pointer; font-size: 0.85rem; transition: 0.3s;
        }
        .btn-delete:hover { background: var(--danger); color: white; }

        footer { text-align: center; margin-top: 40px; color: #94a3b8; font-size: 0.85rem; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span>محطتي</span>
        </a>
        <a href="{{ route('station.dashboard') }}" style="color: white; text-decoration: none; font-size: 0.9rem;">الرئيسية</a>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1><i class="fas fa-id-badge"></i> فريق العمل بالمحطة</h1>
            <a href="{{ route('workers.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> إضافة عامل جديد
            </a>

        </div>

        <div class="table-card">
            <table>
                <thead>
                    <tr>
                        <th>الاسم الكامل</th>
                        <th>رقم الهاتف</th>
                        <th>إجراءات الإدارة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($workers as $worker)
                    <tr>
                        <td>
                            <div class="worker-name">
                                <div class="worker-avatar"><i class="fas fa-user"></i></div>
                                {{ $worker->name }}
                            </div>
                        </td>
                        <td>
                            <a href="tel:{{ $worker->phone }}" class="phone-link">
                                <i class="fas fa-phone-alt"></i> {{ $worker->phone }}
                            </a>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('workers.edit', $worker->id) }}" class="btn-edit">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                                <form action="{{ route('workers.destroy', $worker->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا العامل؟')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-delete">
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
        
        <footer>
            <p>تقدير العمال هو مفتاح النجاح في إدارة محطتك.</p>
            <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
        </footer>
    </div>

</body>
</html>