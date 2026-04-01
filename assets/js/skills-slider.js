document.addEventListener("DOMContentLoaded", function () {
  const track = document.querySelector(".skill-slider-track");
  const slides = document.querySelectorAll(".skill-slide");
  const prevBtn = document.querySelector(".skill-prev");
  const nextBtn = document.querySelector(".skill-next");

  if (!track || slides.length === 0 || !prevBtn || !nextBtn) return;

  let currentIndex = 0;

  function updateSlider() {
    const slideWidth = slides[0].getBoundingClientRect().width;
    track.style.transform = `translateX(-${currentIndex * slideWidth}px)`;
  }

  nextBtn.addEventListener("click", () => {
    if (currentIndex < slides.length - 1) {
      currentIndex++;
      updateSlider();
    }
  });

  prevBtn.addEventListener("click", () => {
    if (currentIndex > 0) {
      currentIndex--;
      updateSlider();
    }
  });

  window.addEventListener("resize", updateSlider);
  updateSlider(); // initial position
});
