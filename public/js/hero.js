document.addEventListener("DOMContentLoaded", function() {
  // Hamburger menu functionality
  const navToggle = document.querySelector('.nav-toggle');
  const navOverlay = document.querySelector('.nav-overlay');
  const navClose = document.querySelector('.nav-close');
  const overlayLinks = navOverlay.querySelectorAll('a');

  function closeMenu() {
    navOverlay.classList.remove('active');
    document.body.style.overflow = '';
  }
  function openMenu() {
    navOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
    navOverlay.focus();
  }

  navToggle.addEventListener('click', openMenu);
  navClose.addEventListener('click', closeMenu);
  overlayLinks.forEach(link => {
    link.addEventListener('click', closeMenu);
  });

  // ESC to close
  navOverlay.addEventListener('keydown', function(e) {
    if (e.key === "Escape") closeMenu();
  });

  // Smooth scroll for all nav links (desktop & overlay)
  const scrollLinks = document.querySelectorAll('.nav-links a, .nav-overlay a');
  scrollLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href && href.startsWith('#')) {
        const target = document.querySelector(href);
        if (target) {
          e.preventDefault();
          closeMenu(); // overlays are closed anyway, safe to call
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
      }
    });
  });
});



document.querySelectorAll('.orbit').forEach(orbit => {
    let duration = parseFloat(getComputedStyle(orbit).animationDuration);
    let angle = 0;

    function animate() {
        orbit.style.transform = `rotate(${angle}deg)`;
        angle = (angle + 360 / (60 * duration)) % 360;
        requestAnimationFrame(animate);
    }

    animate();
});



document.addEventListener('DOMContentLoaded', function() {
  // Disable right-click on the whole document
  document.body.addEventListener('contextmenu', function(e) {
    e.preventDefault();
  });
  // Disable key copy shortcuts
  document.body.addEventListener('keydown', function(e) {
    // Block Ctrl/Cmd+C, Ctrl/Cmd+U (view source), Ctrl/Cmd+S (save), F12 (dev tools), Ctrl+Shift+I (dev tools)
    if ((e.ctrlKey || e.metaKey) && ['c', 'u', 's'].includes(e.key.toLowerCase())) e.preventDefault();
    if (e.key === 'F12' || ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key.toLowerCase() === 'i')) e.preventDefault();
  });
  // Disable image drag
  document.querySelectorAll('img').forEach(img => {
    img.addEventListener('dragstart', e => e.preventDefault());
  });
});
