/* ============================================================
   MAIN.JS — Interactions globales
   ============================================================ */

'use strict';

// ── Auto-hide alerts ─────────────────────────────────────────
document.querySelectorAll('.alert[data-auto-hide]').forEach(el => {
  setTimeout(() => {
    el.style.transition = 'opacity .4s, transform .4s';
    el.style.opacity = '0';
    el.style.transform = 'translateY(-8px)';
    setTimeout(() => el.remove(), 400);
  }, 3500);
});

// ── Confirm sur boutons danger ────────────────────────────────
document.querySelectorAll('[data-confirm]').forEach(btn => {
  btn.addEventListener('click', e => {
    if (!confirm(btn.dataset.confirm)) e.preventDefault();
  });
});

// ── Active nav item via URL ───────────────────────────────────
const currentPath = window.location.pathname;
document.querySelectorAll('.nav-item').forEach(link => {
  if (link.getAttribute('href') && currentPath.endsWith(link.getAttribute('href').split('/').pop())) {
    link.classList.add('active');
  }
});

// ── Table search filter ───────────────────────────────────────
const tableSearch = document.getElementById('table-search');
if (tableSearch) {
  tableSearch.addEventListener('input', function () {
    const term = this.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');
    rows.forEach(row => {
      row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
  });
}

// ── Fade-in observer ─────────────────────────────────────────
const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('visible');
  });
}, { threshold: 0.1 });

document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));
