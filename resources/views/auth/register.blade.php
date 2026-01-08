@include('parts.head')
<link rel="stylesheet" href="{{ asset('frontend/asset/css/login.css') }}">

<div class="login-wrapper">
    <h2 class="login-title">ĐĂNG KÝ TÀI KHOẢN</h2>
@if (session('message'))
    <div class="alert alert-success">
        {{ session('message') }}
    </div>
@endif

    <form action="{{ url('/auth/register') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Họ và tên</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nhập họ và tên">
            @error('name')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="text" name="email" value="{{ old('email') }}" placeholder="Nhập email">
            @error('email')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group password-group">
            <label>Mật khẩu</label>
            <input type="password" name="password" id="password" placeholder="Mật khẩu">
            <span class="toggle-password" onclick="togglePassword()">Hiện</span>
            @error('password')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label>Xác nhận mật khẩu</label>
            <input type="password" name="password_confirmation" placeholder="Nhập lại mật khẩu">
        </div>

        <button type="submit" class="btn-login">ĐĂNG KÝ</button>

        <div class="login-links">
            <a href="{{ url('auth/login') }}">Đã có tài khoản? Đăng nhập</a>
        </div>
    </form>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('password');
    const toggle = document.querySelector('.toggle-password');

    if (input.type === 'password') {
        input.type = 'text';
        toggle.innerText = 'Ẩn';
    } else {
        input.type = 'password';
        toggle.innerText = 'Hiện';
    }
}
</script>
