     <!-- SIDEBAR -->

            <div class="admin-sidebar-top">
                <a href="/admin"><img src="{{asset('backend/asset/images/logo mobile.png')}}" alt=""></a>
            </div>

            <nav class="admin-sidebar-content">
                <ul class="admin-sidebar-menu">

                    <!-- Dashboard -->
                    <li class="admin-sidebar-menu__item ">
                        <a href="#" class="admin-sidebar-menu__link">
                           <i class="fa-solid fa-grip"></i>
                            Dashboard
                            <i class="fa-solid fa-plus"></i>
                        </a>
                        <ul class="admin-sidebar-submenu">
                            <li class="admin-sidebar-submenu__item">
                                <a href="/admin" class="admin-sidebar-submenu__link">Tổng quan</a>
                            </li>
                            
                        </ul>
                    </li>

                    <!-- Đơn hàng -->
                    <li class="admin-sidebar-menu__item">
                        <a href="#" class="admin-sidebar-menu__link">
                            <i class="fa-solid fa-list"></i>
                            Đơn Hàng
                            <i class="fa-solid fa-plus"></i>
                        </a>
                        <ul class="admin-sidebar-submenu">
                            <li class="admin-sidebar-submenu__item">
                                <a href="/admin/order/list" class="admin-sidebar-submenu__link">Danh sách</a>
                            </li>
                            <li class="admin-sidebar-submenu__item">
                                <a href="#" class="admin-sidebar-submenu__link admin-sidebar-submenu__link--delete">Xóa</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Sản Phẩm -->
                    <li class="admin-sidebar-menu__item">
                        <a href="#" class="admin-sidebar-menu__link">
                            <i class="fa-solid fa-list"></i>
                            Sản Phẩm
                            <i class="fa-solid fa-plus"></i>
                        </a>

                        <ul class="admin-sidebar-submenu">
                            <li class="admin-sidebar-submenu__item">
                                <a href="/admin/product/list" class="admin-sidebar-submenu__link">Danh sách</a>
                            </li>
                            <li class="admin-sidebar-submenu__item">
                                <a href="/admin/product/add" class="admin-sidebar-submenu__link admin-sidebar-submenu__link--add">Thêm</a>
                            </li>
                        </ul>
                    </li>

                    <!-- Menu -->
                    <li class="admin-sidebar-menu__item">
                        <a href="#" class="admin-sidebar-menu__link">
                            <i class="fa-solid fa-list"></i>
                            Menu
                            <i class="fa-solid fa-plus"></i>
                        </a>

                        <ul class="admin-sidebar-submenu">
                            <li class="admin-sidebar-submenu__item">
                                <a href="/admin/product/list" class="admin-sidebar-submenu__link">Danh sách</a>
                            </li>
                            <li class="admin-sidebar-submenu__item">
                                <a href="/admin/menu" class="admin-sidebar-submenu__link admin-sidebar-submenu__link--add">Thêm</a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </nav>