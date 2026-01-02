function toggleMenu() {
    const mobileMenu = document.getElementById("mobile-menu");
    mobileMenu.classList.toggle("hidden");
    mobileMenu.classList.toggle("block");
}

function addToCart() {
    const cartDrawer = document.getElementById("cartDrawer");
    cartDrawer.classList.remove("hidden");
}

function closeCart() {
    const cartDrawer = document.getElementById("cartDrawer");
    cartDrawer.classList.add("hidden");
}

let number = 1;
let counter = document.getElementById("counter");
if(counter){
counter.innerHTML = number;
}

function increment() {
    number++;
    console.log(number);
    counter.innerHTML = number;
}

function decrement() {
    if (number > 1) {
        number--;
    }
    counter.innerHTML = number;
}

function updateCartSubtotal() {
    let subtotal = 0;
    $(".cart-item").each(function() {
        let totalPrice = parseFloat($(this).find(".cart-item-modal-price").html());
        subtotal += totalPrice;
    });
    $("#sub-total-cart-item-modal-price").text(`€${subtotal}`);
}

document.querySelectorAll('.remove-cart-item').forEach(button => {
    button.addEventListener('click', function () {
        $(this).closest('.cart-modal-item').remove();
        updateSubtotal();
    });
});

function updateSubtotal() {
    let subtotal = 0;
    $(".cart-modal-item").each(function() {
        let totalPrice = parseFloat($(this).find(".cart-item-modal-price").html());
        subtotal += totalPrice;
    });
    $("#sub-total-cart-item-modal-price").text(`€${parseFloat(subtotal)}`);
}
updateSubtotal();

function cartSubtotal() {
    let subtotal = 0;
    $(".cart-list-item").each(function() {
        let totalPrice = parseFloat($(this).find(".cart-item-price").html());
        subtotal += totalPrice;
    });
    $(".sub-total-cart-item-price").text(`€${parseFloat(subtotal)}`);
}
cartSubtotal();
