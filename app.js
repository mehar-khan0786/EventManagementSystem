let mobileMenu = document.querySelector("#mobileMenu");
let navLink = document.querySelector(".nav-links");

mobileMenu.addEventListener('click', () => {
  navLink.classList.toggle("active");
});
