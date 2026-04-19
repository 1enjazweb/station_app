extends('layouts.app') {{-- أو أي تصميم أساسي تستخدمينه --}}

@section('content')
<div class="container" style="max-width: 600px; margin-top: 50px;">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white text-center">
            <h4><i class="fas fa-key"></i> تفعيل نظام المحطة</h4>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="alert alert-info">
                <strong>معلومات المحطة الفنية:</strong><br>
                رقم المحطة (ID): <strong>{{ $station->id }}</strong><br>
                رقم الهاتف المسجل: <strong>{{ $station->phone_number }}</strong>
            </div>

            <p class="text-muted">
                الفترة التجريبية تنتهي في: 
                <span class="badge bg-warning text-dark">
                    {{ \Carbon\Carbon::parse($station->trial_ends_at)->format('Y-m-d') }}
                </span>
            </p>

            <form action="{{ route('activation.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="code" class="form-label">أدخل كود التفعيل الخاص بك:</label>
                    <input type="text" name="code" id="code" class="form-control form-control-lg text-center" 
                           placeholder="Ex: 1234_maha0..." required autofocus>
                    <div class="form-text">للحصول على الكود، يرجى تزويد الإدارة برقم المحطة ورقم الهاتف.</div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg">
                        <i class="fas fa-check-circle"></i> تفعيل الآن
                    </button>
                </div>
            </form>
        </div>
        <div class="card-footer text-center">
            <a href="https://wa.me/YOUR_PHONE_NUMBER" class="text-decoration-none">
                <i class="fab fa-whatsapp"></i> تواصل مع الدعم الفني للحصول على الكود
            </a>
        </div>
    </div>
</div>
@endsection