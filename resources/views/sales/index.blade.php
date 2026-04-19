<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تقارير المبيعات - محطتي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --bg-body: #f8fafc;
            --white: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --navbar-height: 75px;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-body);
            margin: 0;
            padding-top: var(--navbar-height);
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
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .logo { display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; font-weight: 700; font-size: 1.4rem; }
        .logo img { width: 40px; height: 40px; border-radius: 10px; border: 2px solid var(--secondary); }

        /* زر الرجوع */
        .btn-back {
            background: rgba(255,255,255,0.1);
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: 0.3s;
        }
        .btn-back:hover { background: var(--secondary); }

        .container { padding: 30px; max-width: 1200px; margin: auto; }

        /* البطاقات الإحصائية */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.4rem; }
        .total-sales .stat-icon { background: #e0e7ff; color: #4338ca; }
        .cash-vault .stat-icon { background: #dcfce7; color: #15803d; }
        .bank-accounts .stat-icon { background: #e0f2fe; color: #0369a1; }
        .external-debts .stat-icon { background: #fee2e2; color: #b91c1c; }

        .stat-info strong { display: block; font-size: 0.9rem; color: var(--text-muted); }
        .stat-value { font-size: 1.3rem; font-weight: 700; color: var(--text-main); }

        /* الجدول */
        .table-container { background: white; border-radius: 20px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); overflow-x: auto; }
        .styled-table { width: 100%; border-collapse: collapse; text-align: right; }
        .styled-table th { background: #f1f5f9; padding: 15px; color: var(--primary); }
        .styled-table td { padding: 15px; border-bottom: 1px solid #f1f5f9; }

        .badge { padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }
        .bg-direct { background: #dcfce7; color: #16a34a; }
        .bg-debt { background: #fee2e2; color: #dc2626; }

        @media (max-width: 768px) {
            .navbar { padding: 0 15px; }
            .stats-grid { grid-template-columns: 1fr; }
            .btn-back span { display: none; }
        }

        @media print {
            .navbar, .btn-back { display: none !important; }
            body { padding-top: 0; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="محطتي">
            <span>محطتي</span>
        </a>
        
        <a href="{{ route('station.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-right"></i>
            <span>رجوع للرئيسية</span>
        </a>
    </nav>

    <div class="container">
        <div style="margin-bottom: 25px;">
            <h1 style="color: var(--primary);"><i class="fas fa-file-invoice"></i> تقارير المبيعات والأرباح</h1>
        </div>

        <div class="stats-grid">
            <div class="stat-card total-sales">
                <div class="stat-icon"><i class="fas fa-coins"></i></div>
                <div class="stat-info">
                    <strong>إجمالي المبيعات</strong>
                    <div class="stat-value">{{ number_format($totalSales) }} أوقية</div>
                </div>
            </div>

            <div class="stat-card cash-vault">
                <div class="stat-icon"><i class="fas fa-vault"></i></div>
                <div class="stat-info">
                    <strong>الكاش (الخزنة)</strong>
                    <div class="stat-value" style="color: #16a34a;">{{ number_format($totalCash) }} أوقية</div>
                </div>
            </div>

            <div class="stat-card bank-accounts">
                <div class="stat-icon"><i class="fas fa-mobile-alt"></i></div>
                <div class="stat-info">
                    <strong>بنكيلي / أمانة</strong>
                    <div class="stat-value" style="color: #2563eb;">{{ number_format($totalBank) }} أوقية</div>
                </div>
            </div>

            <div class="stat-card external-debts">
                <div class="stat-icon"><i class="fas fa-hand-holding-usd"></i></div>
                <div class="stat-info">
                    <strong>الديون الخارجية</strong>
                    <div class="stat-value" style="color: #dc2626;">{{ number_format($totalDebt) }} أوقية</div>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>النوع</th>
                        <th>المادة</th>
                        <th>المبلغ</th>
                        <th>طريقة الدفع</th>
                        <th>الزبون / الوصل</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sales as $sale)
                    <tr>
                        <td>{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                        <td>
                            <span class="badge {{ $sale->transaction_type == 'direct' ? 'bg-direct' : 'bg-debt' }}">
                                {{ $sale->transaction_type == 'direct' ? 'بيع مباشر' : 'دين' }}
                            </span>
                        </td>
                        <td><strong>{{ $sale->fuel_type }}</strong></td>
                        <td style="font-weight: 700;">{{ number_format($sale->amount) }}</td>
                        <td>{{ $sale->payment_method }}</td>
                        <td>
                            @if($sale->transaction_type == 'debt')
                                {{ $sale->customer->name ?? '---' }}
                            @elseif($sale->receipt_image)
                                <a href="{{ asset('storage/' . $sale->receipt_image) }}" target="_blank" style="color: var(--secondary); text-decoration: none;">
                                    <i class="fas fa-image"></i> عرض
                                </a>
                            @else
                                ---
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>