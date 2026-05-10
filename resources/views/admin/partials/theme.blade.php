{{-- resources/views/admin/partials/_theme.blade.php --}}
{{-- Include in every admin page inside @section('css') and @section('js') --}}

@push('css')
<style>
/* ===== DARK THEME ===== */
body.dark-mode {
    --bg:#141b2d;--bg2:#1a2438;--bg3:#1f2c42;--bg4:#243350;
    --border:#2a3a5c;
    --green:#22c55e;
    --text:#e2e8f0;--text2:#94a3b8;--text3:#4a6080;
    --red:#ef4444;--yellow:#f59e0b;--blue:#3b82f6;
    --card-shadow:none;
    --track-left:2px;
}
/* ===== LIGHT THEME ===== */
body:not(.dark-mode) {
    --bg:#f1f5f9;--bg2:#ffffff;--bg3:#f8fafc;--bg4:#e8f5e9;
    --border:#e2e8f0;
    --green:#16a34a;
    --text:#0f172a;--text2:#475569;--text3:#94a3b8;
    --red:#dc2626;--yellow:#d97706;--blue:#2563eb;
    --card-shadow:0 1px 3px rgba(0,0,0,.08);
    --track-left:18px;
}

/* THEME TOGGLE */
.theme-toggle {
    position:fixed;bottom:20px;right:20px;z-index:9999;
    display:flex;align-items:center;gap:8px;
    background:var(--bg2);border:1px solid var(--border);
    border-radius:30px;padding:6px 14px;cursor:pointer;
    box-shadow:0 2px 8px rgba(0,0,0,.15);transition:.25s;
}
.theme-toggle span { font-size:12px;font-weight:600;color:var(--text2) }
.theme-toggle i    { font-size:14px;color:var(--text2) }
.toggle-track {
    width:36px;height:20px;border-radius:10px;
    background:var(--green);position:relative;transition:.25s;
}
.toggle-thumb {
    width:16px;height:16px;border-radius:50%;background:#fff;
    position:absolute;top:2px;left:var(--track-left);
    transition:.25s;box-shadow:0 1px 3px rgba(0,0,0,.2);
}

/* Dark mode AdminLTE wrappers */
body.dark-mode .content-wrapper,
body.dark-mode .main-sidebar,
body.dark-mode .main-header,
body.dark-mode .card,
body.dark-mode .modal-content { background:var(--bg2) !important;border-color:var(--border) !important }
body.dark-mode .wrapper        { background:var(--bg) !important }
body.dark-mode .card-header,
body.dark-mode .card-footer    { background:var(--bg3) !important;border-color:var(--border) !important }
body.dark-mode .table          { color:var(--text2) }
body.dark-mode .table thead th { background:var(--bg3) !important;color:var(--text3);border-color:var(--border) }
body.dark-mode .table td,
body.dark-mode .table th       { border-color:var(--border) }
body.dark-mode .table-hover tbody tr:hover td { background:var(--bg3) }
body.dark-mode .form-control   { background:var(--bg3);border-color:var(--border);color:var(--text) }
body.dark-mode .modal-header,
body.dark-mode .modal-footer   { border-color:var(--border) }
body.dark-mode h1,body.dark-mode h5,body.dark-mode strong { color:var(--text) }
body.dark-mode .text-muted     { color:var(--text3) !important }
body.dark-mode .alert-success  { background:#1a3a2a;border-color:#2a5a3a;color:#4ade80 }
</style>
@endpush

@push('js')
<script>
function toggleTheme() {
    const isDark = document.body.classList.toggle('dark-mode');
    document.getElementById('theme-icon').className  = isDark ? 'fas fa-moon' : 'fas fa-sun';
    document.getElementById('theme-label').textContent = isDark ? 'Dark' : 'Light';
    localStorage.setItem('adminTheme', isDark ? 'dark' : 'light');
}
if (localStorage.getItem('adminTheme') === 'dark') {
    document.body.classList.add('dark-mode');
    document.addEventListener('DOMContentLoaded', function() {
        const icon  = document.getElementById('theme-icon');
        const label = document.getElementById('theme-label');
        if (icon)  icon.className  = 'fas fa-moon';
        if (label) label.textContent = 'Dark';
    });
}
</script>
@endpush