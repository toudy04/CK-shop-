<div class="admin-content__top">
            <div class="admin-content__left">
            <ul class="admin-content__icons-list">
                <li class="admin-content__icon"><i class="fa-solid fa-magnifying-glass"></i></li>
                <li class="admin-content__icon"><i class="fa-solid fa-location-crosshairs"></i></li>
            </ul>
        </div>
        <div class="admin-content__right">
            <ul class="admin-content__icons-list">
                <li class="admin-content__icon--notify" number="3"><i class="fa-regular fa-bell" ></i></li>
                <li class="admin-content__icon--notify" number="5"><i class="fa-regular fa-message" ></i></li>
                <li class="admin-content__user">
                    <img class="admin-content__user-avatar" src="{{asset('backend/asset/images/logo mobile.png')}}" alt="">
                    <p class="admin-content__user-name">Ck </p>
                    <form action="{{ route('logout') }}" method="POST">
                     @csrf
                     <button type="submit">Đăng xuất</button>
                    </form>

                </li>
            </ul>
        </div>