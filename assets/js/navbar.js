// Navbar toggle untuk mobile
document.addEventListener('DOMContentLoaded', function () {
  const menuToggle = document.getElementById('menu-toggle');
  const navLinks = document.getElementById('nav-links');
  const menuIcon = document.getElementById('menu-icon');

  if (menuToggle) {
    menuToggle.addEventListener('click', function () {
      navLinks.classList.toggle('show');
      if (menuIcon) {
        menuIcon.className = navLinks.classList.contains('show')
          ? 'bi bi-x'
          : 'bi bi-list';
      }
    });
  }

  // Tutup menu kalau klik di luar
  document.addEventListener('click', function (e) {
    if (navLinks && menuToggle && !navLinks.contains(e.target) && !menuToggle.contains(e.target)) {
      navLinks.classList.remove('show');
      if (menuIcon) menuIcon.className = 'bi bi-list';
    }
  });
});
