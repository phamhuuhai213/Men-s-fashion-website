const silderItem = document.querySelectorAll(".slider-item");
for (let index = 0; index < silderItem.length; index++) {
    silderItem[index].style.left = index * 100 + "%";
}

const sliderItems = document.querySelector(".slider-items");
const arrowright = document.querySelector(".fa-arrow-right");
const arrowleft = document.querySelector(".fa-arrow-left");
let i = 0;
if (arrowright != null && arrowleft != null) {
    arrowright.addEventListener("click", () => {
        if (i < silderItem.length - 1) {
            i++;
            console.log(i);
            sliderMove(i);
        } else {
            return false;
        }
    });
    arrowleft.addEventListener("click", () => {
        if (i <= 0) {
            return false;
        } else {
            i--;
            console.log(i);
            sliderMove(i);
        }
    });
}
function sliderMove(i) {
    sliderItems.style.left = -i * 100 + "%";
}
function autoSlider() {
    if (i < silderItem.length - 1) {
        i++;
        sliderMove(i);
    } else {
        i = 0;
        sliderMove(i);
    }
}

// setInterval(autoSlider, 1000);

// Menubar reponsive
const Menubar = document.querySelector(".header-bar-icon");
const headerNav = document.querySelector(".header-nav");
Menubar.addEventListener("click", () => {
    headerNav.classList.toggle("active");
});

// stiky header
window.addEventListener("scroll", () => {
    if (scrollY > 50) {
        document.querySelector(".header").classList.add("active");
    } else {
        document.querySelector(".header").classList.remove("active");
    }
    // console.log(scrollY);
});
// click product image detail
const imageSmall = document.querySelectorAll(".product-images-items img");
const imageMain = document.querySelector(".main-image");
for (let index = 0; index < imageSmall.length; index++) {
    imageSmall[index].addEventListener("click", () => {
        for (let a = 0; a < imageSmall.length; a++) {
            imageSmall[a].classList.remove("active");
        }
        imageMain.src = imageSmall[index].src;

        imageSmall[index].classList.add("active");
    });
}
// quantity-product
const quanPlus = document.querySelectorAll(".fa-plus");
const quanMinus = document.querySelectorAll(".fa-minus");
const quanInput = document.querySelectorAll(".quantity-input");
let qty = 1;
if (quanMinus != null && quanPlus != null && quanInput != null) {
    for (let index = 0; index < quanPlus.length; index++) {
        quanPlus[index].addEventListener("click", () => {
            inputValue = quanInput[index].value;
            inputValue++;
            quanInput[index].value = inputValue;
            // console.log(quanInput.value);
            // console.log(qty);
        });
        quanMinus[index].addEventListener("click", () => {
            inputValue = quanInput[index].value;

            if (inputValue <= 1) {
                return false;
            } else {
                inputValue--;
                quanInput[index].value = inputValue;
            }
        });
    }
}
const AddCart = document.querySelector(".add-cart");
if (AddCart != null) {
    AddCart.addEventListener("click", () => {
        location.href = "cart.html";
    });
}
const sendOrder = document.querySelector(".send-order");
if (sendOrder != null) {
    sendOrder.addEventListener("click", () => {
        location.href = "order_confirm.html";
    });
}
const ContinueShopping = document.querySelector(".continue-to-buy");
if (ContinueShopping != null) {
    ContinueShopping.addEventListener("click", () => {
        location.href = "order_success.html";
    });
}

// Thong Bao Dang Ky Thanh Cong