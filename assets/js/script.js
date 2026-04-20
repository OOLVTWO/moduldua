/**
 * Kalkulator PHP — script.js
 * Interaksi UI: operator selector, form validation, & theme toggle
 */

/* ============================================================
   THEME TOGGLE
   ============================================================ */

/**
 * Terapkan tema ke <html> dan simpan ke localStorage
 * @param {'dark'|'light'} theme
 */
function setTheme(theme) {
  document.documentElement.setAttribute('data-theme', theme);
  localStorage.setItem('phpcalc-theme', theme);

  // Update aria label tombol dropdown biar accessible
  const toggleBtn = document.getElementById('themeDropdown');
  if (toggleBtn) {
    toggleBtn.setAttribute(
      'aria-label',
      theme === 'dark' ? 'Tema: Mode Gelap' : 'Tema: Mode Terang'
    );
  }
}

// Inisialisasi tema saat DOM siap (inline script di head sudah handle ini,
// tapi kita tetap panggil di sini untuk update aria-label)
(function initTheme() {
  const saved = localStorage.getItem('phpcalc-theme') || 'dark';
  setTheme(saved);
})();


document.addEventListener('DOMContentLoaded', function () {

  /* ==========================================================
     OPERATOR RADIO BUTTONS — update class 'active'
     ========================================================== */
  const opButtons = document.querySelectorAll('.op-btn');

  opButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      opButtons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
    });
  });

  /* ==========================================================
     FORM VALIDATION
     ========================================================== */
  const form = document.getElementById('calcForm');
  if (form) {
    form.addEventListener('submit', function (e) {
      const bil1 = document.getElementById('bil1');
      const bil2 = document.getElementById('bil2');

      if (bil1.value.trim() === '' || bil2.value.trim() === '') {
        e.preventDefault();
        shakeInput(bil1.value.trim() === '' ? bil1 : bil2);
      }
    });
  }

  /**
   * Efek shake + highlight merah jika input kosong
   * @param {HTMLElement} el
   */
  function shakeInput(el) {
    el.style.transition  = 'border-color 0.2s, box-shadow 0.2s';
    el.style.borderColor = 'var(--accent-red)';
    el.style.boxShadow   = '0 0 0 3px rgba(255,79,79,0.15)';
    el.focus();

    setTimeout(function () {
      el.style.borderColor = '';
      el.style.boxShadow   = '';
    }, 1500);
  }

  /* ==========================================================
     DROPDOWN — close on outside click (optional helper)
     ========================================================== */
  // Bootstrap already handles this via data-bs-toggle, but we
  // add a smooth active-state visual for the toggle button.
  const themeBtn = document.getElementById('themeDropdown');
  if (themeBtn) {
    themeBtn.addEventListener('shown.bs.dropdown', function () {
      themeBtn.style.borderColor = 'var(--accent)';
    });
    themeBtn.addEventListener('hidden.bs.dropdown', function () {
      themeBtn.style.borderColor = '';
    });
  }

});