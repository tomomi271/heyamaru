const menuBtn = document.querySelector(".menu-btn");
const spNav = document.querySelector(".sp-nav");

menuBtn.addEventListener("click", () => {
  spNav.classList.toggle("active");
  menuBtn.classList.toggle("active");
});

const spLinks = document.querySelectorAll(".sp-nav a");

spLinks.forEach(link => {
  link.addEventListener("click", () => {
    spNav.classList.remove("active");
    menuBtn.classList.remove("active");
  });
});

const fadeItems = document.querySelectorAll(".fade-up");

const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry) => {
    if (entry.isIntersecting) {
      entry.target.classList.add("show");
    }
  });
}, {
  threshold: 0.2
});

fadeItems.forEach((item) => {
  observer.observe(item);
});