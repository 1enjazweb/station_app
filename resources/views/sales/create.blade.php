<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل بيع - محطتي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --success: #22c55e;
            --bg-body: #f1f5f9;
            --white: #ffffff;
            --navbar-height: 70px;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: var(--bg-body);
            margin: 0;
            padding-top: calc(var(--navbar-height) + 20px);
            color: #334155;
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
            padding: 0 25px;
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

        .container { max-width: 800px; margin: 0 auto; padding: 0 20px 40px; }

        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 25px;
            color: var(--primary);
        }

        /* نمط الصناديق (Cards) */
        .section-card {
            background: var(--white);
            padding: 25px;
            border-radius: 18px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }

        .section-card h3 {
            font-size: 1.1rem;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary);
            border-bottom: 2px solid #f1f5f9;
            padding-bottom: 10px;
        }

        label { font-weight: 700; display: block; margin-bottom: 8px; font-size: 0.9rem; color: #475569; }
        
        input, select {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 15px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            font-size: 1rem;
            transition: var(--transition);
            background-color: #f8fafc;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--accent, #3b82f6);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }

        /* زر الإرسال الضخم */
        .btn-submit {
            width: 100%;
            background: var(--success);
            color: white;
            padding: 16px;
            border: none;
            border-radius: 15px;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 10px 15px -3px rgba(34, 197, 94, 0.3);
            transition: var(--transition);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 20px -3px rgba(34, 197, 94, 0.4);
            filter: brightness(1.1);
        }

        /* تنبيهات النجاح والخطأ */
        .alert { padding: 15px; border-radius: 12px; margin-bottom: 20px; font-weight: 600; }
        .alert-success { background: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
        .alert-error { background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

        #receipt_div {
            background: #f1f5f9;
            padding: 15px;
            border-radius: 12px;
            border: 2px dashed #cbd5e1;
        }

        @media (max-width: 600px) {
            .container { padding: 0 15px; }
            .brand-name { display: none; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('station.dashboard') }}" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="محطتي">
            <span class="brand-name">محطتي</span>
        </a>
        <a href="{{ route('station.dashboard') }}" class="btn-back">
            <i class="fas fa-arrow-right"></i> رجوع
        </a>
    </nav>

    <div class="container">
        <div class="page-title">
            <i class="fas fa-gas-pump fa-2x"></i>
            <h1>تسجيل عملية بيع جديدة</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-error">
                <ul style="margin:0; padding-right:20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sales.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="section-card">
                <h3><i class="fas fa-exchange-alt"></i> نوع المعاملة</h3>
                <select name="transaction_type" id="transaction_type" onchange="toggleAllFields()" required>
                    <option value="direct">💰 بيع مباشر (كاش/تحويل)</option>
                    <option value="debt">📝 دين (تسجيل على زبون)</option>
                </select>
            </div>

            <div class="section-card">
                <h3><i class="fas fa-barrel"></i> تفاصيل الكمية والمبلغ</h3>
                <label>نوع الوقود:</label>
                <select name="fuel_type" required>
                    <option value="">-- اختر من المخزون --</option>
                    @foreach($stocks as $stock)
                        <option value="{{ $stock->type }}">
                            {{ $stock->type }} (المتوفر: {{ $stock->quantity }} لتر)
                        </option>
                    @endforeach
                </select>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <label>الكمية (لتر):</label>
                        <input type="number" step="0.01" name="sold_quantity" placeholder="0.00" required>
                    </div>
                    <div>
                        <label>المبلغ الإجمالي:</label>
                        <input type="number" step="0.01" name="amount" placeholder="0.00" required>
                    </div>
                </div>
            </div>

            <div id="payment_section" class="section-card">
                <h3><i class="fas fa-credit-card"></i> طريقة الدفع</h3>
                <select name="payment_method" id="payment_method" onchange="toggleAllFields()">
                    <option value="cash">💵 كاش (نقدي)</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->account_type }}">📱 {{ $account->account_type }}</option>
                    @endforeach
                </select>

                <div id="receipt_div" style="display:none;">
                    <label><i class="fas fa-camera"></i> صورة الوصل / التحويل:</label>
                    <input type="file" name="receipt_image" accept="image/*">
                </div>
            </div>

            <div id="customer_section" class="section-card" style="display:none;">
                <h3><i class="fas fa-user-tag"></i> اختيار الزبون</h3>
                <label>البحث بالاسم أو رقم السيارة:</label>
                <select name="customer_id">
                    <option value="">-- اختر الزبون --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">
                            {{ $customer->car_number }} | {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> تأكيد وحفظ العملية
            </button>
        </form>
    </div>

    <script>
    function toggleAllFields() {
        var type = document.getElementById('transaction_type').value;
        var payment = document.getElementById('payment_method').value;

        if (type === 'debt') {
            document.getElementById('customer_section').style.display = 'block';
            document.getElementById('payment_section').style.display = 'none';
        } else {
            document.getElementById('customer_section').style.display = 'none';
            document.getElementById('payment_section').style.display = 'block';
            
            // إظهار حقل الوصل إذا كانت طريقة الدفع ليست كاش
            document.getElementById('receipt_div').style.display = (payment !== 'cash') ? 'block' : 'none';
        }
    }
    window.onload = toggleAllFields;
    </script>

</body>
</html>