/* =============================================================
   assets/js/app.js  —  Maritime MERS shared JavaScript
   ============================================================= */

// ── Sidebar open/close (mobile) ─────────────────────────────
function sidebarOpen() {
  document.getElementById('sidebar').classList.add('open');
  document.getElementById('overlay').classList.add('open');
}
function sidebarClose() {
  document.getElementById('sidebar').classList.remove('open');
  document.getElementById('overlay').classList.remove('open');
}

// ── Auto-dismiss flash alerts after 5 s ─────────────────────
document.addEventListener('DOMContentLoaded', () => {
  setTimeout(() => {
    document.querySelectorAll('.flash-region .alert').forEach(el => {
      el.classList.remove('show');
      setTimeout(() => el.remove(), 350);
    });
  }, 5000);
});

// ── DataTables default init ──────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  if (typeof $ !== 'undefined' && $.fn.DataTable) {
    $('.mers-datatable').DataTable({
      responsive: true,
      pageLength: 15,
      language: {
        search: '',
        searchPlaceholder: 'Search…',
        lengthMenu: 'Show _MENU_ entries',
      },
    });
  }
});

// ── Generic delete confirm ───────────────────────────────────
function confirmDelete(msg) {
  return confirm(msg || 'Delete this record? This cannot be undone.');
}

// ── Password show/hide toggle ────────────────────────────────
function togglePw(inputId, iconId) {
  const inp  = document.getElementById(inputId);
  const icon = document.getElementById(iconId);
  if (!inp) return;
  inp.type   = inp.type === 'password' ? 'text' : 'password';
  if (icon) icon.className = inp.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
}
