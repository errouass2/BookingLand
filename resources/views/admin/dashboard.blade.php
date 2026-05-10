{{-- resources/views/admin/dashboard.blade.php --}}
@extends('adminlte::page')

@section('title', 'Dashboard Admin')

@section('plugins.Fontawesome', true)

@section('content_header')
    <h1>Dashboard <small class="text-muted">BookingLand</small></h1>
@stop

@section('content')

{{-- THEME TOGGLE --}}
<div class="theme-toggle" onclick="toggleTheme()">
    <i class="fas fa-moon" id="theme-icon"></i>
    <div class="toggle-track"><div class="toggle-thumb"></div></div>
    <span id="theme-label">Dark</span>
</div>

{{-- STAT CARDS --}}
<div class="sg">
    <div class="sc">
        <div class="sc-top">
            <div class="sc-icon si-b"><i class="fas fa-users"></i></div>
            <span class="sc-ch ch-up">+12%</span>
        </div>
        <div class="sc-val">{{ $stats['total_users'] }}</div>
        <div class="sc-lbl">Utilisateurs inscrits</div>
        <div class="pbar"><div class="pfill" style="width:72%;background:#3b82f6"></div></div>
    </div>
    <div class="sc">
        <div class="sc-top">
            <div class="sc-icon si-o"><i class="fas fa-home"></i></div>
            <span class="sc-ch ch-dn">{{ $stats['logements_pending'] }} new</span>
        </div>
        <div class="sc-val">{{ $stats['logements_pending'] }}</div>
        <div class="sc-lbl">Logements en attente</div>
        <div class="pbar"><div class="pfill" style="width:25%;background:#f59e0b"></div></div>
    </div>
    <div class="sc">
        <div class="sc-top">
            <div class="sc-icon si-g"><i class="fas fa-star"></i></div>
            <span class="sc-ch ch-up">+8%</span>
        </div>
        <div class="sc-val">{{ $stats['total_reviews'] }}</div>
        <div class="sc-lbl">Avis publiés</div>
        <div class="pbar"><div class="pfill" style="width:60%;background:#22c55e"></div></div>
    </div>
    <div class="sc">
        <div class="sc-top">
            <div class="sc-icon si-r"><i class="fas fa-flag"></i></div>
            <span class="sc-ch ch-dn">{{ $stats['reports_pending'] }} new</span>
        </div>
        <div class="sc-val">{{ $stats['reports_pending'] }}</div>
        <div class="sc-lbl">Signalements</div>
        <div class="pbar"><div class="pfill" style="width:15%;background:#ef4444"></div></div>
    </div>
</div>

{{-- LOGEMENTS + SIGNALEMENTS --}}
<div class="g2">
    {{-- Logements en attente --}}
    <div class="bl-card">
        <div class="bl-ch">
            <div class="bl-ct"><i class="fas fa-home"></i> Logements en attente</div>
            <a href="{{ route('admin.logements.index', ['status' => 'pending']) }}" class="bl-ca">Voir tout →</a>
        </div>
        <table>
            <thead><tr><th>Titre</th><th>Propriétaire</th><th></th></tr></thead>
            <tbody>
                @forelse($recent_logements as $logement)
                <tr>
                    <td class="td-main">{{ Str::limit($logement->titre, 30) }}</td>
                    <td>{{ $logement->owner->name }}</td>
                    <td>
                        <a href="{{ route('admin.logements.show', $logement) }}" class="bl-bi">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="td-empty">Aucun logement en attente</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Signalements récents --}}
    <div class="bl-card">
        <div class="bl-ch">
            <div class="bl-ct"><i class="fas fa-flag" style="color:#ef4444"></i> Signalements récents</div>
            <a href="{{ route('admin.reports.index', ['status' => 'pending']) }}" class="bl-ca">Voir tout →</a>
        </div>
        <table>
            <thead><tr><th>Signalé par</th><th>Raison</th><th></th></tr></thead>
            <tbody>
                @forelse($recent_reports as $report)
                <tr>
                    <td class="td-main">{{ $report->reporter->name }}</td>
                    <td>{{ Str::limit($report->reason, 30) }}</td>
                    <td>
                        <a href="{{ route('admin.reports.show', $report) }}" class="bl-bi">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="td-empty">Aucun signalement</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- NOUVEAUX UTILISATEURS --}}
<div class="bl-card">
    <div class="bl-ch">
        <div class="bl-ct"><i class="fas fa-users"></i> Nouveaux utilisateurs</div>
        <a href="{{ route('admin.users.index') }}" class="bl-ca">Voir tout →</a>
    </div>
    <table>
        <thead>
            <tr><th>#</th><th>Nom</th><th>Email</th><th>Rôle</th><th>Statut</th><th>Inscrit le</th><th></th></tr>
        </thead>
        <tbody>
            @foreach($recent_users as $i => $user)
            <tr>
                <td class="td-num">{{ $i + 1 }}</td>
                <td class="td-main">{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <span class="bx {{ $user->role === 'admin' ? 'admn' : ($user->role === 'owner' ? 'ownr' : 'stud') }}">
                        {{ ucfirst($user->role) }}
                    </span>
                </td>
                <td>
                    <span class="bx {{ $user->is_active ? 'actf' : 'blkd' }}">
                        {{ $user->is_active ? 'Actif' : 'Bloqué' }}
                    </span>
                </td>
                <td>{{ $user->created_at->format('d/m/Y') }}</td>
                <td>
                    <a href="{{ route('admin.users.show', $user) }}" class="bl-bi">
                        <i class="fas fa-eye"></i>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@stop

@section('css')
<style>
/* ===== DARK THEME ===== */
body.dark-mode {
    --bg:#141b2d;--bg2:#1a2438;--bg3:#1f2c42;--bg4:#243350;
    --border:#2a3a5c;
    --green:#22c55e;
    --text:#e2e8f0;--text2:#94a3b8;--text3:#4a6080;
    --card-shadow:none;
    --track-left:2px;
}

/* ===== LIGHT THEME (AdminLTE default override) ===== */
body:not(.dark-mode) {
    --bg:#f1f5f9;--bg2:#ffffff;--bg3:#f8fafc;--bg4:#e8f5e9;
    --border:#e2e8f0;
    --green:#16a34a;
    --text:#0f172a;--text2:#475569;--text3:#94a3b8;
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

/* STAT GRID */
.sg {
    display:grid;grid-template-columns:repeat(4,1fr);gap:12px;
    margin-bottom:16px;
}
.sc {
    background:var(--bg2);border:1px solid var(--border);
    border-radius:10px;padding:14px 16px;
    box-shadow:var(--card-shadow);transition:.25s;
}
.sc-top { display:flex;align-items:center;justify-content:space-between;margin-bottom:10px }
.sc-icon { width:36px;height:36px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:16px }
.si-b{background:rgba(59,130,246,.12);color:#3b82f6}
.si-o{background:rgba(245,158,11,.12);color:#f59e0b}
.si-g{background:rgba(34,197,94,.12);color:#22c55e}
.si-r{background:rgba(239,68,68,.12);color:#ef4444}
.sc-ch { font-size:10px;font-weight:700;padding:2px 7px;border-radius:5px }
.ch-up { background:rgba(34,197,94,.12);color:#22c55e }
.ch-dn { background:rgba(239,68,68,.12);color:#ef4444 }
.sc-val { font-size:22px;font-weight:700;color:var(--text);line-height:1 }
.sc-lbl { font-size:11px;color:var(--text3);margin-top:3px }
.pbar  { height:3px;background:var(--border);border-radius:2px;margin-top:10px;overflow:hidden }
.pfill { height:100%;border-radius:2px }

/* 2-COL GRID */
.g2 { display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:12px }

/* CARDS */
.bl-card {
    background:var(--bg2);border:1px solid var(--border);
    border-radius:10px;overflow:hidden;
    box-shadow:var(--card-shadow);transition:.25s;
    margin-bottom:12px;
}
.bl-ch {
    padding:12px 16px;border-bottom:1px solid var(--border);
    display:flex;align-items:center;justify-content:space-between;
}
.bl-ct { font-size:12.5px;font-weight:600;color:var(--text);display:flex;align-items:center;gap:7px }
.bl-ct i { color:var(--green);font-size:14px }
.bl-ca {
    font-size:11px;color:var(--green);cursor:pointer;
    padding:3px 9px;border:1px solid var(--border);
    border-radius:6px;text-decoration:none;transition:.15s;
}
.bl-ca:hover { background:var(--bg4);color:var(--green) }

/* TABLES */
table { width:100%;border-collapse:collapse }
th {
    padding:8px 13px;text-align:left;font-size:10px;font-weight:700;
    color:var(--text3);text-transform:uppercase;letter-spacing:.7px;
    border-bottom:1px solid var(--border);background:var(--bg3);
}
td { padding:8px 13px;font-size:12px;color:var(--text2);border-bottom:1px solid var(--border) }
tr:last-child td { border-bottom:none }
tbody tr:hover td { background:var(--bg3) }
.td-main { color:var(--text) !important;font-weight:500 }
.td-num  { color:var(--text3) }
.td-empty{ text-align:center;color:var(--text3) }

/* BADGES */
.bx { display:inline-flex;align-items:center;padding:2px 8px;border-radius:5px;font-size:10px;font-weight:700 }
.bx.admn { background:rgba(239,68,68,.1);color:#dc2626 }
.bx.ownr { background:rgba(245,158,11,.1);color:#d97706 }
.bx.stud { background:rgba(59,130,246,.1);color:#2563eb }
.bx.actf { background:rgba(34,197,94,.1);color:#16a34a }
.bx.blkd { background:rgba(100,116,139,.1);color:#64748b }

/* ACTION BUTTON */
.bl-bi {
    display:inline-flex;align-items:center;justify-content:center;
    width:25px;height:25px;border-radius:6px;cursor:pointer;
    border:1px solid var(--border);color:var(--text3);font-size:12px;
    text-decoration:none;transition:.15s;
}
.bl-bi:hover { border-color:var(--green);color:var(--green);background:var(--bg4) }

/* Dark mode overrides for AdminLTE wrappers */
body.dark-mode .content-wrapper,
body.dark-mode .main-sidebar,
body.dark-mode .main-header { background:var(--bg2) !important }
body.dark-mode .wrapper    { background:var(--bg) !important }
</style>
@stop

@section('js')
<script>
function toggleTheme() {
    const isDark = document.body.classList.toggle('dark-mode');
    document.getElementById('theme-icon').className = isDark ? 'fas fa-moon' : 'fas fa-sun';
    document.getElementById('theme-label').textContent  = isDark ? 'Dark' : 'Light';
    localStorage.setItem('adminTheme', isDark ? 'dark' : 'light');
}

// Restaurer le thème sauvegardé au chargement
if (localStorage.getItem('adminTheme') === 'dark') {
    document.body.classList.add('dark-mode');
    document.getElementById('theme-icon').className = 'fas fa-moon';
    document.getElementById('theme-label').textContent  = 'Dark';
}
</script>
@stop