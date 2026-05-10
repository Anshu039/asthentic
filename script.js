const navbar = document.getElementById("navbar");
const mobileMenu = document.getElementById("mobileMenu");

window.addEventListener("scroll", () => {
  if (window.scrollY > 50) {
    navbar.classList.add("scrolled");
    navbar.classList.remove("transparent");
  } else {
    navbar.classList.add("transparent");
    navbar.classList.remove("scrolled");
  }
});

/* DEFAULT TRANSPARENT */
navbar.classList.add("transparent");

/* MENU OPEN */
document.getElementById("openMenu").onclick = () => {
  mobileMenu.classList.add("active");
};

/* MENU CLOSE */
document.getElementById("closeMenu").onclick = () => {
  mobileMenu.classList.remove("active");
};

const mobileDropdown = document.querySelector(".mobile-dropdown");

mobileDropdown.addEventListener("click", () => {
  mobileDropdown.classList.toggle("active");
});







