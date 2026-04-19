<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفعيل النظام - محطتي</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #1e3a8a; --secondary: #f97316; --bg: #f1f5f9; }
        body { font-family: 'Cairo', sans-serif; background: var(--bg); display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .card { max-width: 450px; width: 90%; background: white; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: var(--primary); color: white; padding: 25px; text-align: center; }
        .body { padding: 30px; }
        .info { background: #f8fafc; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-size: 0.9rem; border-right: 4px solid var(--secondary); }
        .input-code { width: 100%; padding: 15px; border: 2px solid #e2e8f0; border-radius: 12px; text-align: center; font-size: 1.2rem; margin-bottom: 20px; }
        .btn-submit { width: 100%; background: #16a34a; color: white; padding: 15px; border: none; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s; }
        .btn-submit:hover { opacity: 0.9; transform: translateY(-2px); }
        .footer { text-align: center; padding: 15px; background: #f8fafc; }
        .wa-link { color: #25d366; text-decoration: none; font-weight: 700; display: flex; align-items: center; justify-content: center; gap: 8px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header"><h2><i class="fas fa-lock"></i> تفعيل نظام محطتي</h2></div>
        <div class="body">
            @if(session('error')) <div style="color:red; text-align:center; margin-bottom:15px;">{{ session('error') }}</div> @endif
            <div class="info">
                <div>رقم المحطة: <strong>{{ $station->id }}</strong></div>
                <div>الهاتف: <strong>{{ $station->phone_number }}</strong></div>
            </div>
            <form action="{{ route('activation.store') }}" method="POST">
                @csrf
                <input type="text" name="code" class="input-code" placeholder="أدخل كود التفعيل هنا" required autofocus>
                <button type="submit" class="btn-submit">تفعيل الآن</button>
            </form>
        </div>
        <div class="footer">
            <a href="https://wa.me/22241381316?text=طلب%20تفعيل%20محطة%20ID:{{ $station->id }}" class="wa-link">
                <i class="fab fa-whatsapp"></i> تواصل لطلب الكود
            </a>
        </div>
    </div>
</body>
</html>