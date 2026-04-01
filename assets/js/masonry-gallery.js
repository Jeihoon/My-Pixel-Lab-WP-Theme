document.addEventListener("DOMContentLoaded", () => {
  const galleryWrapper = document.querySelector(".gallery-wrapper");
  const filterButtons = document.querySelectorAll(".filter-btn");
  const items = document.querySelectorAll(".gallery-item");
  const galleryGrid = document.querySelector(".gallery-grid");

  // Shuffle items once on load
  const shuffled = Array.from(items).sort(() => Math.random() - 0.5);
  shuffled.forEach(item => galleryGrid.appendChild(item));

  // ✅ Reveal gallery after DOM manipulation
  setTimeout(() => {
    if (galleryWrapper) {
      galleryWrapper.classList.remove("loading");
      galleryWrapper.classList.add("loaded");
    }
  }, 100); // Slight delay to avoid layout shift

  // Filter buttons functionality
  filterButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelector(".filter-btn.active")?.classList.remove("active");
      btn.classList.add("active");

      const filter = btn.getAttribute("data-filter");

      // Fade-out all first
      items.forEach(item => {
        item.classList.add("fade-out");
        item.classList.remove("show");
      });

      setTimeout(() => {
        items.forEach(item => {
          const matchesFilter = filter === "*" || item.classList.contains(filter.substring(1));

          if (matchesFilter) {
            item.classList.remove("hide");
            item.classList.add("show");
          } else {
            item.classList.add("hide");
            item.classList.remove("show");
          }

          item.classList.remove("fade-out");
        });
      }, 300); // match your CSS transition
    });
  });

  // Lightbox functionality
  const lightboxLinks = document.querySelectorAll(".lightbox-trigger");

  if (typeof basicLightbox !== "undefined") {
    lightboxLinks.forEach(link => {
      link.addEventListener("click", e => {
        e.preventDefault();
        const imgSrc = link.getAttribute("href");

        const instance = basicLightbox.create(`
          <div class="lightbox-content">
            <button class="lightbox-close">&times;</button>
            <img src="${imgSrc}" class="lightbox-image" alt="">
          </div>
        `);

        const content = instance.element();
        content.querySelector(".lightbox-close").addEventListener("click", () => {
          instance.close();
        });

        instance.show();
      });
    });
  }
});
