// Mobile navigation toggle
const menuToggle = document.getElementById("menuToggle");
const navbar = document.getElementById("navbar");

if (menuToggle && navbar) {
    menuToggle.addEventListener("click", () => {
        navbar.classList.toggle("show");
        const expanded = menuToggle.getAttribute("aria-expanded") === "true";
        menuToggle.setAttribute("aria-expanded", String(!expanded));
    });
}

// Close menu when any nav link is clicked on mobile
const navLinks = document.querySelectorAll("#navbar a");
navLinks.forEach((link) => {
    link.addEventListener("click", () => {
        if (navbar) {
            navbar.classList.remove("show");
        }
        if (menuToggle) {
            menuToggle.setAttribute("aria-expanded", "false");
        }
    });
});

// Floating social menu toggle
const floatingMenu = document.getElementById("floatingMenu");
const floatingToggle = document.getElementById("floatingToggle");

if (floatingMenu && floatingToggle) {
    floatingToggle.addEventListener("click", () => {
        const isOpen = floatingMenu.classList.toggle("open");
        floatingToggle.setAttribute("aria-expanded", String(isOpen));
    });

    document.addEventListener("click", (event) => {
        if (!floatingMenu.contains(event.target)) {
            floatingMenu.classList.remove("open");
            floatingToggle.setAttribute("aria-expanded", "false");
        }
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") {
            floatingMenu.classList.remove("open");
            floatingToggle.setAttribute("aria-expanded", "false");
        }
    });
}
