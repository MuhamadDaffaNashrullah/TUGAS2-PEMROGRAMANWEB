/* ═══════════════════════════════════════════
   CV — JavaScript
   ═══════════════════════════════════════════ */

(function () {

  /* ─── DARK / LIGHT MODE TOGGLE ─── */
  const toggle = document.getElementById('themeToggle');
  const icon   = toggle.querySelector('i');
  const saved  = localStorage.getItem('theme');

  // Apply saved preference or follow system setting
  if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme:dark)').matches)) {
    document.documentElement.classList.add('dark');
    icon.className = 'fa-solid fa-sun';
  }

  toggle.addEventListener('click', function () {
    document.documentElement.classList.toggle('dark');
    var isDark = document.documentElement.classList.contains('dark');
    icon.className = isDark ? 'fa-solid fa-sun' : 'fa-solid fa-moon';
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
  });


  /* ─── ANIMATE SKILL PROGRESS BARS ─── */
  window.addEventListener('load', function () {
    var bars = document.querySelectorAll('.skill-fill');
    bars.forEach(function (bar, i) {
      setTimeout(function () {
        bar.style.width = bar.getAttribute('data-w') + '%';
      }, 200 + i * 120);
    });
  });

})();
