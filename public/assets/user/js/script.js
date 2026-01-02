function toggleMenu() {
    const mobileMenu = document.getElementById("mobile-menu");
    mobileMenu.classList.toggle("hidden");
    mobileMenu.classList.toggle("block");
  }

  
  
  const homeMenu = document.getElementById("home-menu");
    const submenu = document.getElementById("submenu");

    homeMenu.addEventListener("mouseenter", () => {
        submenu.classList.remove("hidden");
    });

    submenu.addEventListener("mouseleave", () => {
        submenu.classList.add("hidden");
    });

    document.addEventListener("click", (event) => {
        if (!homeMenu.contains(event.target) && !submenu.contains(event.target)) {
            submenu.classList.add("hidden");
        }
    });

