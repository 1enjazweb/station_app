<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المخزون - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --bg-body: #f8fafc;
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

        .container { max-width: 1100px; margin: 0 auto; padding: 0 20px; }

        /* رأس الصفحة */
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header-section h1 { color: var(--primary); font-size: 1.8rem; display: flex; align-items: center; gap: 12px; }

        .btn-add {
            background-color: var(--secondary);
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.2);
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

        .styled-table th {
            padding: 18px 15px;
            background-color: #f1f5f9;
            color: var(--primary);
            font-weight: 700;
        }

        .styled-table td {
            padding: 18px 15px;
            border-bottom: 1px solid #f1f5f9;
        }

        /* أنواع الوقود (Badges) */
        .fuel-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.9rem;
        }
        .fuel-gasoil { background: #fee2e2; color: #b91c1c; } /* المازوت */
        .fuel-essence { background: #dcfce7; color: #15803d; } /* البنزين */

        .quantity-text { font-family: 'monospace'; font-size: 1.1rem; font-weight: 700; color: #334155; }
        .price-text { color: var(--secondary); font-weight: 700; }

        /* الأزرار */
        .actions { display: flex; gap: 8px; }
        .btn-edit { color: #3b82f6; background: #eff6ff; padding: 8px 12px; border-radius: 8px; text-decoration: none; transition: 0.3s; }
        .btn-edit:hover { background: #3b82f6; color: white; }
        .btn-delete { color: #ef4444; background: #fef2f2; border: none; padding: 8px 12px; border-radius: 8px; cursor: pointer; transition: 0.3s; }
        .btn-delete:hover { background: #ef4444; color: white; }

        footer { margin-top: 50px; padding: 20px; text-align: center; color: #64748b; border-top: 1px solid #e2e8f0; }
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
            <h1><i class="fas fa-boxes-stacked"></i> إدارة المخزون</h1>
            <a href="{{ route('stocks.create') }}" class="btn-add">
                <i class="fas fa-plus-circle"></i> إضافة مادة جديدة
            </a>
        </div>

        <div class="table-wrapper">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>النوع</th>
                        <th>الكمية المتوفرة</th>
                        <th>سعر اللتر (أوقية)</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stocks as $stock)
                    <tr>
                        <td>
                            <span class="fuel-badge {{ $stock->type == 'مازوت' ? 'fuel-gasoil' : 'fuel-essence' }}">
                                <i class="fas fa-gas-pump"></i> {{ $stock->type }}
                            </span>
                        </td>
                        <td>
                            <span class="quantity-text">{{ number_format($stock->quantity, 2) }}</span> 
                            <small style="color: #64748b;">لتر</small>
                        </td>
                        <td><span class="price-text">{{ number_format($stock->price, 2) }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('stocks.edit', $stock->id) }}" class="btn-edit" title="تعديل">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('stocks.destroy', $stock->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه المادة؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" title="حذف">
                                        <i class="fas fa-trash-alt"></i>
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