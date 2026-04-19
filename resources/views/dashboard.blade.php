<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - محطتي</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary: #1e3a8a;
            --secondary: #f97316;
            --success: #16a34a;
            --danger: #ef4444;
            --white: #ffffff;
            --bg-body: #f8fafc;
            --sidebar-width: 260px;
            --navbar-height: 75px;
            --transition: all 0.3s ease;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Cairo', sans-serif; background-color: var(--bg-body); direction: rtl; }

        /* --- النافبار --- */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; height: var(--navbar-height);
            background-color: var(--primary); display: flex; justify-content: space-between;
            align-items: center; padding: 0 30px; z-index: 1000; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; color: var(--white); }
        .logo img { width: 45px; height: 45px; border-radius: 12px; border: 2px solid var(--secondary); }

        .nav-actions { display: flex; align-items: center; gap: 12px; }

        /* زر التفعيل الديناميكي */
        .btn-status {
            text-decoration: none; padding: 8px 16px; border-radius: 10px;
            font-weight: 700; font-size: 0.85rem; display: flex; align-items: center; gap: 8px;
            transition: var(--transition); color: white;
        }

        /* الحالة: غير مفعل (أحمر) */
        .status-expired { background-color: var(--danger); animation: pulse-red 2s infinite; }
        @keyframes pulse-red {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.5); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        /* الحالة: مفعل (أخضر) */
        .status-active { background-color: var(--success); cursor: default; }

        .btn-sale {
            background-color: var(--secondary); color: white; text-decoration: none;
            padding: 10px 20px; border-radius: 10px; font-weight: 600; display: flex;
            align-items: center; gap: 8px; transition: var(--transition);
        }

        .btn-logout {
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2);
            color: var(--white); padding: 10px; border-radius: 10px; cursor: pointer;
        }

        /* --- السايدبار والمحتوى --- */
        .main-wrapper { display: flex; margin-top: var(--navbar-height); }
        .sidebar {
            width: var(--sidebar-width); height: calc(100vh - var(--navbar-height));
            background: var(--white); position: fixed; right: 0; border-left: 1px solid #e2e8f0;
            padding-top: 20px;
        }
        .sidebar ul { list-style: none; }
        .sidebar ul li a {
            display: flex; align-items: center; gap: 12px; padding: 15px 25px;
            color: #64748b; text-decoration: none; font-weight: 600; border-right: 4px solid transparent;
        }
        .sidebar ul li a.active { background: #eff6ff; color: var(--primary); border-right-color: var(--secondary); }

        .content { flex: 1; margin-right: var(--sidebar-width); padding: 30px; }

        .cards-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;
        }
        .card {
            background: var(--white); padding: 25px; border-radius: 20px; text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); transition: var(--transition); text-decoration: none; color: inherit;
        }
        .card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .card-icon { font-size: 2rem; margin-bottom: 10px; color: var(--primary); }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .content { margin-right: 0; }
            .brand-name { display: none; }
        }
    </style>
</head>
<body>

    <header class="navbar">
        <a href="#" class="logo">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo">
            <span class="brand-name">محطتي</span>
        </a>
        
        <div class="nav-actions">
            {{-- التحقق من حالة التفعيل --}}
          @php
    $station = auth('station')->user() ?? auth('worker')->user()?->station;
    
    // استخدام العلامة ? يمنع الخطأ إذا كان المتغير null
    $isActivated = $station?->is_activated ?? false;
    $trialEnds = $station?->trial_ends_at ? \Carbon\Carbon::parse($station->trial_ends_at) : now()->addDays(7);
    $isExpired = now()->greaterThan($trialEnds);
@endphp
            @if($isActivated)
                <div class="btn-status status-active">
                    <i class="fas fa-check-circle"></i>
                    <span>النظام مفعل ✅</span>
                </div>
            @else
                <a href="{{ route('activation.page') }}" class="btn-status status-expired">
                    <i class="fas fa-clock"></i>
                    <span id="trial-timer">جاري الحساب...</span>
                </a>
            @endif

            <a href="{{ route('sales.create') }}" class="btn-sale">
                <i class="fas fa-gas-pump"></i>
                <span>بيع جديد</span>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn-logout"><i class="fas fa-power-off"></i></button>
            </form>
        </div>
    </header>

    <div class="main-wrapper">
        <aside class="sidebar">
            <ul>
                <li><a href="#" class="active"><i class="fas fa-home"></i> <span>الرئيسية</span></a></li>
                <li><a href="{{ route('accounts.index') }}"><i class="fas fa-wallet"></i> <span>الحسابات</span></a></li>
                <li><a href="{{ route('sales.index') }}"><i class="fas fa-list-ul"></i> <span>المبيعات</span></a></li>
                <li><a href="{{ route('customers.index') }}"><i class="fas fa-users"></i> <span>الزبناء</span></a></li>
                <li><a href="{{ route('stocks.index') }}"><i class="fas fa-database"></i> <span>المخزون</span></a></li>
            </ul>
        </aside>

        <main class="content">
            <div class="cards-grid">
                <a href="{{ route('accounts.index') }}" class="card">
                    <div class="card-icon"><i class="fas fa-vault"></i></div>
                    <h3>الحسابات</h3>
                </a>
                <a href="{{ route('sales.index') }}" class="card">
                    <div class="card-icon"><i class="fas fa-receipt"></i></div>
                    <h3>المبيعات</h3>
                </a>
                <a href="{{ route('customers.index') }}" class="card">
                    <div class="card-icon"><i class="fas fa-user-friends"></i></div>
                    <h3>الزبناء</h3>
                </a>
                <a href="{{ route('stocks.index') }}" class="card">
                    <div class="card-icon"><i class="fas fa-oil-can"></i></div>
                    <h3>المخزون</h3>
                </a>
                 <a href="{{ route('workers.index') }}" class="card">
                    <div class="card-icon"><i class="fas fa-user"></i></div>
                    <h3>العمال</h3>
                </a>
            </div>

            <div style="background: white; padding: 25px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                <canvas id="salesChart" style="max-height: 350px;"></canvas>
            </div>
        </main>
    </div>

    {{-- جافاسكريبت للمؤقت التنازلي --}}
    @if(!$isActivated)
    <script>
        function updateTimer() {
            const endDate = new Date("{{ $station->trial_ends_at }}").getTime();
            const now = new Date().getTime();
            const distance = endDate - now;

            if (distance < 0) {
                document.getElementById("trial-timer").innerHTML = "انتهت التجربة! فعل الآن";
                return;
            }

            const days = Math.floor(distance / (1000 * 60 * 60 * 24));
            const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));

            document.getElementById("trial-timer").innerHTML = تجريبي: متبقي ${days}ي و ${hours}س;
        }
        setInterval(updateTimer, 60000);
        updateTimer();
    </script>
    @endif

</body>
</html>