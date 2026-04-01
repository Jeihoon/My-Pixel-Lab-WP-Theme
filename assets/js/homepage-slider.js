document.addEventListener('DOMContentLoaded', function () {
  const scrollIcon = document.querySelector('.scroll-down-icon');

  if (scrollIcon) {
    scrollIcon.addEventListener('click', function () {
      window.scrollBy({
        top: window.innerHeight,
        left: 0,
        behavior: 'smooth'
      });
    });
  }
});