const menuItems = document.querySelectorAll('.admin-sidebar-menu__item');

menuItems.forEach(item => {
    const link = item.querySelector('.admin-sidebar-menu__link');
    const submenu = item.querySelector('.admin-sidebar-submenu');

    if (submenu) {
        submenu.style.display = "none"; // Ẩn mặc định

        link.addEventListener('click', (e) => {
            e.preventDefault(); // chặn nhảy trang

            if (submenu.style.display === "none") {
                submenu.style.display = "block";
            } else {
                submenu.style.display = "none";
            }
        });
    }
});


