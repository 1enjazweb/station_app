<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كشف حساب - {{ $customer->name }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --success: #059669;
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
            color: #1e293b;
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

        .container { max-width: 1000px; margin: 0 auto; padding: 0 20px 50px; }

        /* رأس الكشف - بيانات الزبون */
        .statement-header {
            background: var(--white);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            display: grid;
            grid-template-columns: 1fr auto;
            align-items: center;
            border-right: 8px solid var(--primary);
        }

        .customer-info h1 { font-size: 1.6rem; color: var(--primary); margin-bottom: 10px; }
        .customer-info p { color: #64748b; font-size: 0.95rem; display: flex; gap: 15px; }
        .customer-info i { color: var(--secondary); }

        .balance-box {
            background: #fff1f2;
            padding: 15px 25px;
            border-radius: 15px;
            text-align: center;
            border: 1px solid #fecdd3;
        }
        .balance-box span { display: block; font-size: 0.85rem; color: #9f1239; font-weight: 700; }
        .balance-box strong { font-size: 1.8rem; color: var(--danger); }

        /* الأزرار */
        .action-bar { display: flex; gap: 12px; margin-bottom: 25px; }
        .btn {
            padding: 12px 20px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }
        .btn-pay { background: var(--success); color: white; }
        .btn-pay:hover { filter: brightness(1.1); transform: translateY(-2px); }
        .btn-back { background: #e2e8f0; color: #475569; }

        /* الجدول */
        .table-wrapper {
            background: var(--white);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        }

        table { width: 100%; border-collapse: collapse; text-align: center; }
        th { background: #f8fafc; padding: 20px 15px; color: var(--primary); font-weight: 700; border-bottom: 2px solid #e2e8f0; }
        td { padding: 18px 15px; border-bottom: 1px solid #f1f5f9; font-size: 0.95rem; }

        .debit { color: var(--danger); font-weight: 700; }
        .credit { color: var(--success); font-weight: 700; }
        .running-bal { background: #f8fafc; font-weight: 800; color: #1e293b; }

        .badge-type {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .bg-sale { background: #fef2f2; color: #b91c1c; }
        .bg-payment { background: #ecfdf5; color: #065f46; }

        @media print {
            .navbar, .action-bar, footer { display: none; }
            body { padding-top: 0; background: white; }
            .statement-header { border: 1px solid #eee; box-shadow: none; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span>محطتي</span>
        </a>
        <a href="{{ route('customers.index') }}" class="btn-back" style="padding: 5px 15px; font-size: 0.8rem;">
            إغلاق الكشف
        </a>
    </nav>

    <div class="container">
        <div class="statement-header">
            <div class="customer-info">
                <h1>كشف حساب: {{ $customer->name ?? 'غير معروف' }}</h1>
                <p>
                    <span><i class="fas fa-phone"></i> {{ $customer->phone ?? '-' }}</span>
                    <span><i class="fas fa-car"></i> {{ $customer->car_number ?? '-' }}</span>
                </p>
            </div>
            <div class="balance-box">
                <span>الرصيد المتبقي المستحق</span>
                <strong>{{ number_format($customer->balance(), 2) }} <small style="font-size: 0.5em">أوقية</small></strong>
            </div>
        </div>

        <div class="action-bar">
            <a href="{{ route('debts.pay', $customer->id) }}" class="btn btn-pay">
                <i class="fas fa-plus-circle"></i> تسجيل دفعة جديدة
            </a>
            <button onclick="window.print()" class="btn btn-back">
                <i class="fas fa-print"></i> طباعة الكشف
            </button>
            <a href="{{ route('customers.index') }}" class="btn btn-back">
                <i class="fas fa-arrow-left"></i> عودة للقائمة
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>البيان والنوع</th>
                        <th>مدين (+) <br><small>مسحوبات</small></th>
                        <th>دائن (-) <br><small>مدفوعات</small></th>
                        <th>الرصيد التراكمي</th>
                    </tr>
                </thead>
                <tbody>
                    @php 
                        $runningBalance = 0; 
                        $allTransactions = $debts->concat($payments)->sortBy('created_at');
                    @endphp

                    @forelse($allTransactions as $item)
                        @php
                            $isSale = isset($item->amount);
                            $amount = $isSale ? $item->amount : $item->amount_paid;
                            $isSale ? ($runningBalance += $amount) : ($runningBalance -= $amount);
                        @endphp
                        <tr>
                            <td>{{ $item->created_at->format('Y-m-d') }}</td>
                            <td>
                                <span class="badge-type {{ $isSale ? 'bg-sale' : 'bg-payment' }}">
                                    {{ $isSale ? 'شراء وقود' : 'تسديد مبلغ' }}
                                </span>
                                <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px;">
                                    {{ $isSale ? $item->fuel_type : 'طريقة: ' . $item->payment_method }}
                                </div>
                            </td>
                            <td class="debit">{{ $isSale ? number_format($amount, 2) : '-' }}</td>
                            <td class="credit">{{ !$isSale ? number_format($amount, 2) : '-' }}</td>
                            <td class="running-bal">{{ number_format($runningBalance, 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="padding: 40px; color: #94a3b8;">
                                <i class="fas fa-folder-open" style="font-size: 2rem; display: block; margin-bottom: 10px;"></i>
                                لا توجد حركات مالية مسجلة لهذا الزبون.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer style="text-align: center; margin-top: 30px; color: #94a3b8; font-size: 0.8rem;">
            <p>كشف حساب آلي مستخرج من نظام "محطتي" - {{ date('Y-m-d H:i') }}</p>
            <p>تمت البرمجة بواسطة <strong>الشيخ احميدات</strong></p>
        </footer>
    </div>

</body>
</html>