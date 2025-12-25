const sliderItem = document.querySelectorAll('.slider-item');
const sliderItems = document.querySelector('.slider-items');
const arrowRight = document.querySelector('.fa-arrow-right');
const arrowLeft = document.querySelector('.fa-arrow-left');
let i = 0;
//slider

if (sliderItems && sliderItem.length > 0)//sliderItems tồn tại sẽ chạy
{
const firstClone = sliderItem[0].cloneNode(true);
sliderItems.appendChild(firstClone);
const allSlides = sliderItems.querySelectorAll('.slider-item');

allSlides.forEach((item, index) => {
    item.style.left = (index * 100) + "%";
});

function updateSlider() {
    sliderItems.style.transition = 'transform 0.5s ease';
    sliderItems.style.transform = `translateX(-${i * 100}%)`;
}

// Auto slide
function autoSlide() {
    i++;
    updateSlider();

    
    if (i === allSlides.length - 1) {
        setTimeout(() => {
            sliderItems.style.transition = 'none'; 
            i = 0;
            sliderItems.style.transform = `translateX(-${i * 100}%)`;
        }, 500); 
    }
}
 setInterval(autoSlide, 3000);

// listen arrow
arrowRight.addEventListener('click', () => {
    i++;
    updateSlider();

    if (i === allSlides.length - 1) {
        setTimeout(() => {
            sliderItems.style.transition = 'none';
            i = 0;
            sliderItems.style.transform = `translateX(-${i * 100}%)`;
        }, 500);
    }
});

arrowLeft.addEventListener('click', () => {
    i--;
    if (i < 0) {
        sliderItems.style.transition = 'none';
        i = allSlides.length - 2; 
        sliderItems.style.transform = `translateX(-${i * 100}%)`;
    } else {
        updateSlider();
    }
});
}

 // click product image detail
const imageSmall = document.querySelectorAll('.product-detail__items img')
const imageMain =document.querySelector('.main-image')
for (let index = 0; index < imageSmall.length ; index++) {
     imageSmall[index].addEventListener('click',()=>{
        for (let a = 0; a < imageSmall.length; a++) {
               imageSmall[a].classList.remove('active')
          }
          imageMain.src = imageSmall[index].src
          imageSmall[index].classList.add('active')
     })
}

//quantity product
const detailBox = document.querySelector('.product-detail__quantity'); //detail

if (detailBox) {
    const qtyInput = detailBox.querySelector('.quantity-input');
    const btnPlus = detailBox.querySelector('.qty-plus');
    const btnMinus = detailBox.querySelector('.qty-minus');

    btnPlus.addEventListener('click', () => {
        qtyInput.value = parseInt(qtyInput.value) + 1;
    });

    btnMinus.addEventListener('click', () => {
        let qty = parseInt(qtyInput.value);
        if (qty > 1) qtyInput.value = qty - 1;
    });
}

//cart
document.querySelectorAll('.cart-qty').forEach(item => {
    const plus = item.querySelector('.qty-plus');
    const minus = item.querySelector('.qty-minus');
    const input = item.querySelector('.quantity-input');

    plus.addEventListener('click', () => {
        let qty = parseInt(input.value);
        input.value = qty + 1;
    });

    minus.addEventListener('click', () => {
        let qty = parseInt(input.value);
        if (qty > 1) {
            input.value = qty - 1;
        }
    });
});



//cart-from
// API for Vietnam provinces
async function loadProvinces() {
    const res = await fetch('/api/address/provinces');
    const data = await res.json();

    const province = document.getElementById('province');
    data.forEach(p => {
        province.innerHTML += `<option value="${p.code}">${p.name}</option>`;
    });
}

document.getElementById('province').addEventListener('change', async function () {
    const code = this.value;
    const district = document.getElementById('district');
    const ward = document.getElementById('ward');

    district.innerHTML = '<option value="">Chọn quận/huyện</option>';
    ward.innerHTML = '<option value="">Chọn phường/xã</option>';
    ward.disabled = true;

    if (!code) return;

    const res = await fetch(`/api/address/districts/${code}`);
    const data = await res.json();

    data.forEach(d => {
        district.innerHTML += `<option value="${d.code}">${d.name}</option>`;
    });

    district.disabled = false;
});

document.getElementById('district').addEventListener('change', async function () {
    const code = this.value;
    const ward = document.getElementById('ward');

    ward.innerHTML = '<option value="">Chọn phường/xã</option>';

    if (!code) return;

    const res = await fetch(`/api/address/wards/${code}`);
    const data = await res.json();

    data.forEach(w => {
        ward.innerHTML += `<option value="${w.code}">${w.name}</option>`;
    });

    ward.disabled = false;
});


// Event listeners
document.addEventListener('DOMContentLoaded', function() {
    loadProvinces();
    
    // Event listener cho province select
    const provinceSelect = document.getElementById('province');
    if (provinceSelect) {
        provinceSelect.addEventListener('change', function() {
            if (this.value) {
                loadDistricts(this.value);
            }
        });
    }
    
    //  district select
    const districtSelect = document.getElementById('district');
    if (districtSelect) {
        districtSelect.addEventListener('change', function() {
            if (this.value) {
                loadWards(this.value);
            }
        });
    }
    
    //  form submit
    const deliveryForm = document.getElementById('deliveryForm');
    if (deliveryForm) {
        deliveryForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Đơn hàng của bạn đã được gửi thành công!');
        });
    }
});