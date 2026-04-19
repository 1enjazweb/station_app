<h1>دخول العمال</h1>
<hr>

@if(session('error'))
    <p style="color: red;">{{ session('error') }}</p>
@endif

<form action="{{ route('worker.login.post') }}" method="POST">
    @csrf
    <label>رقم الهاتف:</label><br>
    <input type="text" name="phone" required><br><br>

    <label>كلمة المرور:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">دخول</button>
</form>