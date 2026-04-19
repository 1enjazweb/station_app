<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسديد دين - {{ $customer->name }}</title>
    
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

        .btn-back-nav {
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

        .container { max-width: 600px; margin: 0 auto; padding: 0 20px 40px; }

        /* بطاقة الرصيد الحالي */
        .balance-card {
            background: var(--white);
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 5px solid var(--danger);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .balance-card h2 { font-size: 1.1rem; color: #64748b; margin-bottom: 10px; }
        .balance-amount { font-size: 2.2rem; font-weight: 800; color: var(--danger); }
        .balance-amount span { font-size: 1rem; color: #94a3b8; }

        /* نموذج الدفع */
        .payment-card {
            background: var(--white);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);
        }

        .payment-card h1 {
            color: var(--primary);
            font-size: 1.4rem;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 700; color: #475569; font-size: 0.9rem; }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            background: #f8fafc;
            transition: 0.3s;
        }

        textarea { padding: 12px 15px; min-height: 80px; resize: vertical; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--success); background: white; }

        .btn-submit {
            width: 100%;
            background: var(--success);
            color: white;
            border: none;
            padding: 16px;
            border-radius: 15px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 8px 15px rgba(5, 150, 105, 0.2);
            transition: 0.3s;
        }

        .btn-submit:hover { transform: translateY(-2px); filter: brightness(1.1); }

        footer { text-align: center; margin-top: 40px; color: #94a3b8; font-size: 0.85rem; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span>محطتي</span>
        </a>
        <a href="{{ route('customers.show', $customer->id) }}" class="btn-back-nav">
            <i class="fas fa-arrow-right"></i> رجوع للزبون
        </a>
    </nav>

    <div class="container">
        <div class="balance-card">
            <h2><i class="fas fa-exclamation-circle"></i> إجمالي الدين المتبقي على الزبون</h2>
            <div class="balance-amount">{{ number_format($customer->balance(), 2) }} <span>أوقية</span></div>
            <p style="margin-top: 10px; color: #64748b; font-size: 0.9rem;">الزبون: <strong>{{ $customer->name }}</strong></p>
        </div>

        <div class="payment-card">
            <h1><i class="fas fa-hand-holding-usd"></i> تسجيل عملية تسديد</h1>

            <form action="{{ route('debts.store') }}" method="POST">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $customer->id }}">

                <div class="form-group">
                    <label>المبلغ المراد دفعه الآن:</label>
                    <div class="input-wrapper">
                        <i class="fas fa-money-bill-wave"></i>
                        <input type="number" step="0.01" name="amount_paid" placeholder="0.00" required autofocus>
                    </div>
                </div>

                <div class="form-group">
                    <label>طريقة الاستلام (الدفع):</label>
                    <div class="input-wrapper">
                        <i class="fas fa-wallet"></i>
                        <select name="payment_method" required style="padding-right: 45px;">
                            <option value="cash">💵 كاش (نقدي)</option>
                            @foreach($accounts as $account)
                                <option value="{{ $account->account_type }}">📱 {{ $account->account_type }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>ملاحظات إضافية:</label>
                    <textarea name="note" placeholder="مثلاً: دفعة عن شهر يناير، أو تسديد جزئي..."></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-check-circle"></i> تأكيد الدفع وتحديث الرصيد
                </button>
            </form>
        </div>
        
        <footer>
            <p>تمت البرمجة بواسطة المطور <strong>الشيخ احميدات</strong> &copy; 2026</p>
        </footer>
    </div>

</body>
</html>