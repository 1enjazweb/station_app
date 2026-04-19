<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الزبناء - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --success: #16a34a;
            --danger: #dc2626;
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
            display: flex; align-items: center; gap: 8px;
            transition: var(--transition);
        }
        .btn-add:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(249, 115, 22, 0.3); }

        /* تصميم الجدول */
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
            background-color: #f8fafc;
            color: var(--primary);
            font-weight: 700;
            border-bottom: 2px solid #e2e8f0;
        }

        .styled-table td {
            padding: 18px 15px;
            border-bottom: 1px solid #f1f5f9;
            color: #475569;
        }

        /* تنسيق الرصيد */
        .balance-badge {
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: 700;
            display: inline-block;
        }
        .balance-danger { background: #fee2e2; color: var(--danger); }
        .balance-zero { background: #f1f5f9; color: #64748b; }

        /* الأزرار والإجراءات */
        .actions { display: flex; gap: 10px; }
        .btn-pay {
            background: #dcfce7;
            color: var(--success);
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-pay:hover { background: var(--success); color: white; }

        .btn-show {
            background: #e0f2fe;
            color: var(--primary);
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-show:hover { background: var(--primary); color: white; }

        footer { text-align: center; margin-top: 50px; padding: 20px; color: #94a3b8; font-size: 0.85rem; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span>محطتي</span>
        </a>
        <a href="{{ route('station.dashboard') }}" style="color: white; text-decoration: none; font-size: 0.9rem;">
            <i class="fas fa-home"></i> الرئيسية
        </a>
    </nav>

    <div class="container">
        <div class="header-section">
            <h1><i class="fas fa-users"></i> إدارة الزبناء والديون</h1>
            <a href="{{ route('customers.create') }}" class="btn-add">
                <i class="fas fa-user-plus"></i> إضافة زبون جديد
            </a>
        </div>

        <div class="table-wrapper">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th><i class="fas fa-user"></i> اسم الزبون</th>
                        <th><i class="fas fa-phone"></i> الهاتف</th>
                        <th><i class="fas fa-car"></i> رقم السيارة</th>
                        <th><i class="fas fa-money-bill-wave"></i> الرصيد الحالي</th>
                        <th><i class="fas fa-cog"></i> الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $customer)
                    <tr>
                        <td style="font-weight: 600; color: var(--primary);">{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td><span style="background: #eee; padding: 4px 8px; border-radius: 5px; font-family: monospace;">{{ $customer->car_number }}</span></td>
                        <td>
                            @php $balance = $customer->balance(); @endphp
                            <span class="balance-badge {{ $balance > 0 ? 'balance-danger' : 'balance-zero' }}">
                                {{ number_format($balance, 2) }} أوقية
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('debts.pay', $customer->id) }}" class="btn-pay" title="تسديد دين">
                                    <i class="fas fa-hand-holding-usd"></i> تسديد
                                </a>
                                <a href="{{ route('customers.show', $customer->id) }}" class="btn-show" title="كشف حساب">
                                    <i class="fas fa-file-invoice-dollar"></i> كشف
                                </a>
                                 <a href="{{ route('customers.edit', $customer->id) }}" class="btn-show" title="تعديل الزبون">
                                    <i class="fas fa-edit"></i> تعديل
                                </a>
                            </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p>بكل فخر، نعتز بكوننا جزءاً من نجاح استثماركم.</p>
        <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
    </footer>

</body>
</html>