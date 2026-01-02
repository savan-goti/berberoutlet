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



function toggleCustomSize() {
    const customSize = document.getElementById("customSize");
    const customButtom = document.getElementById("customButtom");

    if (customSize.classList.contains("hidden")) {
        customSize.classList.remove("hidden");
    } else {
        customSize.classList.add("hidden");
    }

    if (customButtom.classList.contains("bg-[#1A1817]")) {
        customButtom.classList.remove("bg-[#1A1817]");
        customButtom.classList.remove("text-white");
        customButtom.classList.add("text-[#1A1817]");
    } else {
        customButtom.classList.add("bg-[#1A1817]");
        customButtom.classList.remove("text-[#1A1817]");
        customButtom.classList.add("text-white");
    }
}
