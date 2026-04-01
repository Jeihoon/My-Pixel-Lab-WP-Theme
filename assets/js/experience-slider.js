document.addEventListener("DOMContentLoaded", function () {
  const track = document.querySelector(".experience-slider-track");
  const groups = document.querySelectorAll(".experience-slide-group");
  const prevBtn = document.querySelector(".exp-prev");
  const nextBtn = document.querySelector(".exp-next");

  let currentIndex = 0;

  function updateSlider() {
    const groupWidth = groups[0].offsetWidth;
    track.style.transform = `translateX(-${currentIndex * groupWidth}px)`;
  }

  nextBtn.addEventListener("click", () => {
    if (currentIndex < groups.length - 1) {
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
  updateSlider();
});
