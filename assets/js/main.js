document.addEventListener("DOMContentLoaded", function () {
  // ─────────────────────────────
  // Mobile Menu Toggle
  // ─────────────────────────────
  const toggleBtn = document.querySelector('.mobile-menu-toggle');
  const mobileMenu = document.querySelector('.mobile-menu-wrapper');

  if (toggleBtn && mobileMenu) {
    toggleBtn.addEventListener('click', () => {
      const isVisible = mobileMenu.style.display === 'block';
      mobileMenu.style.display = isVisible ? 'none' : 'block';
    });
  }

  // ─────────────────────────────
  // Back to Top Button
  // ─────────────────────────────
  const backToTop = document.getElementById('backToTop');

  if (backToTop) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 300) {
        backToTop.classList.add('show');
      } else {
        backToTop.classList.remove('show');
      }
    });

    backToTop.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }
// ─────────────────────────────
  // Loader
  // ─────────────────────────────
window.addEventListener('load', function () {
    const loader = document.getElementById('site-loader');
    if (loader) {
      loader.classList.add('fade-out');
    }
  });
  // ─────────────────────────────
  // Desktop Overlay Menu Toggle (with fade + slide)
  // ─────────────────────────────
  const burgerBtn = document.querySelector('.hamburger-btn');
  const overlayMenu = document.getElementById('headerOverlayMenu');
  const closeBtn = document.querySelector('.hamburger-close');
  const overlayBg = document.querySelector('.overlay-background');

  function openOverlay() {
    overlayMenu.classList.add('active');
    burgerBtn.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeOverlay() {
    overlayMenu.classList.remove('active');
    burgerBtn.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (burgerBtn) burgerBtn.addEventListener('click', openOverlay);
  if (closeBtn) closeBtn.addEventListener('click', closeOverlay);
  if (overlayBg) overlayBg.addEventListener('click', closeOverlay);

  // ─────────────────────────────
  // Sticky Logo Swap on Scroll
  // ─────────────────────────────
  const header = document.querySelector('.header-desktop');
  if (header) {
    const defaultLogo = header.querySelector('.default-logo');
    const stickyLogo = header.querySelector('.sticky-logo');

    window.addEventListener('scroll', function () {
      if (window.scrollY > 50) {
        if (stickyLogo) stickyLogo.style.display = 'block';
        if (defaultLogo) defaultLogo.style.display = 'none';
      } else {
        if (stickyLogo) stickyLogo.style.display = 'none';
        if (defaultLogo) defaultLogo.style.display = 'block';
      }
    });
  }
// Submenu Toggle on Click with Animation
const parentMenuItems = document.querySelectorAll('.overlay-content .nav li.menu-item-has-children > a');

parentMenuItems.forEach(function (link) {
  link.addEventListener('click', function (e) {
    e.preventDefault();
    const parentLi = link.parentElement;
    const submenu = parentLi.querySelector('.sub-menu');

    // Close other submenus
    document.querySelectorAll('.overlay-content .nav li.menu-item-has-children.submenu-open').forEach(function (item) {
      if (item !== parentLi) {
        item.classList.remove('submenu-open');
        const siblings = item.querySelectorAll('.sub-menu li');
        siblings.forEach((el) => el.classList.remove('animated'));
        item.querySelector('.sub-menu').style.display = 'none';
      }
    });

    // Toggle current submenu
    const isOpen = parentLi.classList.contains('submenu-open');
    parentLi.classList.toggle('submenu-open');

    if (!isOpen) {
      submenu.style.display = 'flex';

      const items = submenu.querySelectorAll('li');
      items.forEach((item, index) => {
        item.classList.remove('animated');
        setTimeout(() => {
          item.classList.add('animated');
        }, 100 * index); // Delay per item
      });
    } else {
      const items = submenu.querySelectorAll('li');
      items.forEach(item => item.classList.remove('animated'));
      setTimeout(() => {
        submenu.style.display = 'none';
      }, 300);
    }
  });
});


}); 