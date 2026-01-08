  <header>
        <div class="container">
            <div class="row-flex">
                <div class="header__logo">
                     <a href="/"><img src="{{asset('frontend/asset/images/logo ck.webp')}}" alt=""></a>
                </div>
              <div class="header__nav">
    <nav>
        <ul>
            <li>
                <a href="{{ route('home') }}"
                   class="{{ request()->routeIs('home') ? 'active' : '' }}">
                    Trang Chủ
                </a>
            </li>

            <li>
                <a href="{{ route('underwear') }}"
                   class="{{ request()->routeIs('underwear') ? 'active' : '' }}">
                    Đồ Lót
                </a>
            </li>

            <li>
                <a href="{{ route('daily') }}"
                   class="{{ request()->routeIs('daily') ? 'active' : '' }}">
                    Mặc Hàng Ngày
                </a>
            </li>

            <li>
                <a href="{{ route('sport') }}"
                   class="{{ request()->routeIs('sport') ? 'active' : '' }}">
                    Đồ Thể Thao
                </a>
            </li>

            <li>
                <a href="{{ route('private') }}"
                   class="{{ request()->routeIs('private') ? 'active' : '' }}">
                    Sản Xuất Riêng
                </a>
              </li>
              </ul>
              </nav>
           </div>

                 <div class="header__search">
                    <input type="text" placeholder = "Tìm kiếm">
                    <i class="fa-solid fa-magnifying-glass"></i>
                 </div>
                <div class="header__cart">
        <a href="/cart">
        <i 
            class="fa-solid fa-basket-shopping"
            number="{{ session('cart') ? array_sum(session('cart')) : 0 }}"
        ></i>
    </a>
</div>
            </div>
        </div>
    </header>