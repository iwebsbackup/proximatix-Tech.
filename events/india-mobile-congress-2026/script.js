// Small progressive enhancements for the Proximatix landing page.
document.addEventListener('DOMContentLoaded', function () {
  const year = document.getElementById('year');
  if (year) year.textContent = new Date().getFullYear();

  const backToTop = document.getElementById('backToTop');
  const updateTopButton = () => {
    if (backToTop) backToTop.classList.toggle('visible', window.scrollY > 450);
  };
  updateTopButton();
  window.addEventListener('scroll', updateTopButton, { passive: true });

  // Close the mobile navigation after selecting an in-page link.
  document.querySelectorAll('#mainNav a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function () {
      const nav = document.getElementById('mainNav');
      if (nav && nav.classList.contains('show') && window.bootstrap) {
        window.bootstrap.Collapse.getOrCreateInstance(nav).hide();
      }
    });
  });
});
