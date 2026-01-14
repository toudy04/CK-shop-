<header>
    <div class="container">
        <div class="row-flex">

            <div class="header__logo">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('frontend/asset/images/logo ck.webp') }}" alt="">
                </a>
            </div>

            <div class="header__nav">
                <nav>
                    <ul>
                        <li>
                            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">
                                Trang Chủ
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('underwear') }}" class="{{ request()->routeIs('underwear') ? 'active' : '' }}">
                                Đồ Lót
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('daily') }}" class="{{ request()->routeIs('daily') ? 'active' : '' }}">
                                Mặc Hàng Ngày
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('sport') }}" class="{{ request()->routeIs('sport') ? 'active' : '' }}">
                                Đồ Thể Thao
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('private') }}" class="{{ request()->routeIs('private') ? 'active' : '' }}">
                                Sản Xuất Riêng
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>

            <div class="header__search">
                <input type="text" placeholder="Tìm kiếm">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>

            <div class="header__cart">
                <a href="{{ url('/cart') }}">
                    <i class="fa-solid fa-basket-shopping"
                       number="{{ session('cart') ? array_sum(session('cart')) : 0 }}">
                    </i>
                </a>
            </div>

            <!-- AUTH -->
            <div class="header__auth">

                @guest
                    <div class="auth__text">
                        <a href="{{ route('login') }}">Đăng nhập</a> |
                        <a href="{{ route('register') }}">Đăng ký</a>
                    </div>
                @else
                    <div class="auth__user">
                        <span class="auth__name">{{ Auth::user()->name }}</span>
                        <i class="fa-solid fa-regular fa-user"></i>
                    </div>

                    <ul class="auth__dropdown">
                        <li>
                            <a href="/account/info">
                             <i class=" fa-solid fa-regular fa-user"></i>
                                Thông tin tài khoản
                            </a>
                        </li>

                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    Đăng xuất
                                </button>
                            </form>
                        </li>
                    </ul>
                @endguest

            </div>

        </div>
    </div>
</header>
