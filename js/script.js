// Description: Javascript file for the project
document.addEventListener("DOMContentLoaded", function () {
  // =================== SLIDER BANNER ====================
  const slides = document.querySelectorAll(".main-banner img");
  let currentIndex = 0;
  let lastIndex = 0;
  let autoSlideInterval;

  if (slides.length > 0) {
      function showSlide(index) {
          slides[lastIndex].classList.remove("active");
          slides[index].classList.add("active");
          lastIndex = index;
      }

      function nextSlide() {
          currentIndex = (currentIndex + 1) % slides.length;
          showSlide(currentIndex);
      }

      function prevSlide() {
          currentIndex = (currentIndex - 1 + slides.length) % slides.length;
          showSlide(currentIndex);
      }

      const btnNext = document.querySelector(".banner-controls .fa-chevron-right");
      const btnPrev = document.querySelector(".banner-controls .fa-chevron-left");

      if (btnNext) btnNext.parentElement.addEventListener("click", nextSlide);
      if (btnPrev) btnPrev.parentElement.addEventListener("click", prevSlide);

      autoSlideInterval = setInterval(nextSlide, 3000);

      const banner = document.querySelector(".main-banner");
      if (banner) {
          banner.addEventListener("mouseenter", () => clearInterval(autoSlideInterval));
          banner.addEventListener("mouseleave", () => {
              autoSlideInterval = setInterval(nextSlide, 3000);
          });
      }
  }
});
