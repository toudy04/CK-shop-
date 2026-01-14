@include('parts.header')
@include('parts.head')

    <title>Trang Tài Khoản</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('frontend/asset/css/account.css')}}">

<body>
    
    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <ul>
                <li><a href="{{route('home')}}">Trang chủ</a></li>
                <li class="separator">/</li>
                <li><span class="current">Trang tài khoản</span></li>
            </ul>
        </div>
    </div>

    <!-- Main -->
    <div class="container">
        <div class="account-wrapper">
            
            <!-- Sidebar -->
            <aside class="account-sidebar">
                <div class="sidebar-header">
                    <h2>TRANG TÀI KHOẢN</h2>
                    <p>Xin chào, <strong>{{ Auth::user()->name }}</strong></p>
                </div>
                <ul class="sidebar-menu">
                   <li class="{{ request()->is('account/info') ? 'active' : '' }}">
                        <a href="/account/info">Thông tin tài khoản</a>
                    </li>
                    <li class="{{request()->is('account/orders') ? 'active' : ''}}">
                        <a href="/account/orders">Đơn hàng của bạn</a>
                    </li>
                    <li class="{{request()->is('account/change_password') ? 'active' : ''}}">
                        <a href="/account/change_password">Đổi mật khẩu</a>
                    </li>
                    <li class="{{request()->is('account/address') ? 'active' : ''}}">
                        <a href="/account/address">Sổ địa chỉ </a>
                    </li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="account-content">
               @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-error">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-error">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
              @yield('content')
              
            </main>

        </div>
    </div>

</body>
</html>
        @include('parts.footer')