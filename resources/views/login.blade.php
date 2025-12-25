@include('parts.head')
 <link rel="stylesheet" href="{{asset('frontend/asset/css/login.css')}}">
<div class="login-wrapper">
    <h2 class="login-title">ĐĂNG NHẬP ĐỂ TIẾP TỤC</h2>

    <form action="{{ url('/login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Email hoặc số điện thoại</label>
            <input type="text" name="email" value="{{ old('email') }}" placeholder="Nhập email hoặc số điện thoại">
            @error('email')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group password-group">
            <label>Mật khẩu <span class="required">*</span></label>
            <input type="password" name="password" id="password" placeholder="Mật khẩu">
            <span class="toggle-password" onclick="togglePassword()">Hiện</span>

            @error('password')
                <span class="error-text">{{ $message }}</span>
            @enderror
        </div>

        <div class="login-links">
            <a href="#" class="register">Đăng ký ngay</a>
            <a href="#" class="forgot">Quên mật khẩu? <strong>Nhấn vào đây</strong></a>
        </div>
        <div class="remember-box">
            <label>
                <input type="checkbox" name="remember">
                Ghi nhớ đăng nhập
            </label>
        </div>
        <button type="submit" class="btn-login">ĐĂNG NHẬP</button>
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


