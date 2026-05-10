{{-- resources/views/admin/logements/index.blade.php --}}
@extends('adminlte::page')
@section('title', 'Logements')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1 class="page-title">Logements</h1>
        <a href="{{ route('admin.logements.create') }}" class="btn-site-primary">
            <i class="fas fa-plus"></i> Nouveau logement
        </a>
    </div>
@stop

@section('content')

<div class="theme-toggle" onclick="toggleTheme()">
    <i class="fas fa-moon" id="theme-icon"></i>
    <div class="toggle-track"><div class="toggle-thumb"></div></div>
    <span id="theme-label">Dark</span>
</div>

@if(session('success'))
    <div class="site-alert site-alert-success">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif
@if(session('error'))
    <div class="site-alert site-alert-danger">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

{{-- FILTERS --}}
<div class="site-card mb-3">
    <div class="site-card-header">
        <i class="fas fa-filter text-green"></i> Filtres
    </div>
    <div class="site-card-body">
        <form class="filters-row" method="GET">
            <input type="text" name="search" class="site-input" style="width:220px"
                   placeholder="Titre ou adresse..." value="{{ request('search') }}">
            <select name="status" class="site-input" style="width:150px">
                <option value="">Tous les statuts</option>
                <option value="pending"  {{ request('status') == 'pending'  ? 'selected' : '' }}>En attente</option>
                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approuvés</option>
                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejetés</option>
            </select>
            <select name="featured" class="site-input" style="width:150px">
                <option value="">Tous</option>
                <option value="1" {{ request('featured') ? 'selected' : '' }}>En vedette</option>
            </select>
            <button type="submit" class="btn-site-primary"><i class="fas fa-search"></i> Filtrer</button>
            <a href="{{ route('admin.logements.index') }}" class="btn-site-secondary">Reset</a>
        </form>
    </div>
</div>

{{-- TABLE --}}
<div class="site-card">
    <div class="site-card-header">
        <i class="fas fa-home text-green"></i>
        Liste des logements
        <span class="count-badge">{{ $logements->total() }}</span>
    </div>
    <div class="table-wrap">
        <table class="site-table">
            <thead>
                <tr>
                    <th style="width:60px">#</th>
                    <th style="width:60px">Photo</th>
                    <th>Titre / Adresse</th>
                    <th>Propriétaire</th>
                    <th>Prix</th>
                    <th>Statut</th>
                    <th style="width:50px">Vedette</th>
                    <th style="width:180px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logements as $logement)
                <tr>
                    <td class="td-num">{{ $logement->id }}</td>
                    <td>
                        @php $photo = $logement->photos->first(); @endphp
                        @if($photo)
                            <img src="{{ asset('storage/' . $photo->path) }}"
                                 alt="photo"
                                 class="logement-thumb">
                        @else
                            <div class="no-photo"><i class="fas fa-image"></i></div>
                        @endif
                    </td>
                    <td>
                        <div class="td-main">{{ Str::limit($logement->titre, 38) }}</div>
                        <div class="td-sub">{{ Str::limit($logement->adresse, 45) }}</div>
                        @if($logement->rejection_reason)
                            <div class="td-reject"><i class="fas fa-exclamation-triangle"></i> {{ Str::limit($logement->rejection_reason, 40) }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="td-main">{{ $logement->owner->name }}</div>
                        <div class="td-sub">{{ $logement->owner->email }}</div>
                    </td>
                    <td class="td-price">{{ number_format($logement->prix, 0) }} <span>MAD</span></td>
                    <td>
                        @if($logement->status === 'approved')
                            <span class="status-badge status-green"><i class="fas fa-check"></i> Approuvé</span>
                        @elseif($logement->status === 'pending')
                            <span class="status-badge status-orange"><i class="fas fa-clock"></i> En attente</span>
                        @else
                            <span class="status-badge status-red"><i class="fas fa-times"></i> Rejeté</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.logements.feature', $logement) }}" method="POST" class="d-inline">
                            @csrf @method('PATCH')
                            <button type="submit" class="star-btn {{ $logement->is_featured ? 'star-on' : 'star-off' }}" title="Vedette">
                                <i class="fas fa-star"></i>
                            </button>
                        </form>
                    </td>
                    <td>
                        <div class="actions-row">
                            <a href="{{ route('admin.logements.show', $logement) }}" class="act-btn act-view" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.logements.edit', $logement) }}" class="act-btn act-edit" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($logement->status === 'pending')
                            <form action="{{ route('admin.logements.approve', $logement) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="act-btn act-approve" title="Approuver">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <button class="act-btn act-reject" title="Rejeter"
                                    data-toggle="modal" data-target="#rejectModal{{ $logement->id }}">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif
                            <form action="{{ route('admin.logements.destroy', $logement) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Supprimer ce logement ?')">
                                @csrf @method('DELETE')
                                <button class="act-btn act-delete" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>

                        {{-- Modal rejet --}}
                        <div class="modal fade" id="rejectModal{{ $logement->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content site-modal">
                                    <form action="{{ route('admin.logements.reject', $logement) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <div class="modal-header">
                                            <h5 class="modal-title"><i class="fas fa-times-circle text-danger"></i> Rejeter le logement</h5>
                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="modal-label">Raison du rejet <span class="text-muted">(optionnel)</span></label>
                                            <textarea name="rejection_reason" class="site-input w-100" rows="3"
                                                      placeholder="Expliquer pourquoi..."></textarea>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn-site-secondary" data-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn-site-danger">Confirmer le rejet</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="td-empty">
                        <i class="fas fa-home" style="font-size:2rem;opacity:.2;display:block;margin-bottom:8px"></i>
                        Aucun logement trouvé.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="site-card-footer">
        {{ $logements->withQueryString()->links() }}
    </div>
</div>

@stop

@section('css')
<style>
/* ============================
   VARIABLES — LIGHT (défaut)
   ============================ */
body:not(.dark-mode) {
    --bg:        #f4f6f8;
    --bg2:       #ffffff;
    --bg3:       #f8fafc;
    --bg4:       #edf7ed;
    --border:    #e3e8ee;
    --green:     #16a34a;
    --green-lt:  #dcfce7;
    --text:      #111827;
    --text2:     #4b5563;
    --text3:     #9ca3af;
    --shadow:    0 1px 4px rgba(0,0,0,.07);
    --track-left: 18px;
}

/* ============================
   VARIABLES — DARK
   ============================ */
body.dark-mode {
    --bg:        #0f172a;
    --bg2:       #1e293b;
    --bg3:       #253347;
    --bg4:       #1a3a2a;
    --border:    #2d3f55;
    --green:     #22c55e;
    --green-lt:  rgba(34,197,94,.12);
    --text:      #e2e8f0;
    --text2:     #94a3b8;
    --text3:     #64748b;
    --shadow:    none;
    --track-left: 2px;
}

/* ============================
   AdminLTE overrides
   ============================ */
body, .content-wrapper            { background: var(--bg) !important; }
.main-sidebar, .main-header       { background: var(--bg2) !important; border-color: var(--border) !important; }
.wrapper                          { background: var(--bg) !important; }
.content-header h1                { color: var(--text) !important; }

/* ============================
   THEME TOGGLE
   ============================ */
.theme-toggle {
    position: fixed; bottom: 20px; right: 20px; z-index: 9999;
    display: flex; align-items: center; gap: 8px;
    background: var(--bg2); border: 1px solid var(--border);
    border-radius: 30px; padding: 6px 14px; cursor: pointer;
    box-shadow: 0 2px 10px rgba(0,0,0,.12); transition: .25s;
}
.theme-toggle span { font-size: 12px; font-weight: 600; color: var(--text2); }
.theme-toggle i    { font-size: 14px; color: var(--green); }
.toggle-track {
    width: 36px; height: 20px; border-radius: 10px;
    background: var(--green); position: relative; transition: .25s;
}
.toggle-thumb {
    width: 16px; height: 16px; border-radius: 50%; background: #fff;
    position: absolute; top: 2px; left: var(--track-left);
    transition: .25s; box-shadow: 0 1px 3px rgba(0,0,0,.2);
}

/* ============================
   PAGE TITLE
   ============================ */
.page-title {
    font-size: 20px; font-weight: 700; color: var(--text);
    margin: 0;
}

/* ============================
   ALERTS
   ============================ */
.site-alert {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 16px; border-radius: 10px; margin-bottom: 16px;
    font-size: 13px; font-weight: 500;
}
.site-alert .close { margin-left: auto; background: none; border: none; font-size: 16px; cursor: pointer; opacity: .5; }
.site-alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
.site-alert-danger  { background: #fef2f2; border: 1px solid #fecaca; color: #dc2626; }
body.dark-mode .site-alert-success { background: #1a3a2a; border-color: #166534; color: #4ade80; }
body.dark-mode .site-alert-danger  { background: #3a1a1a; border-color: #7f1d1d; color: #f87171; }

/* ============================
   CARDS
   ============================ */
.site-card {
    background: var(--bg2);
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: var(--shadow);
    overflow: hidden;
    margin-bottom: 16px;
}
.site-card-header {
    display: flex; align-items: center; gap: 8px;
    padding: 13px 18px;
    border-bottom: 1px solid var(--border);
    font-size: 13px; font-weight: 600; color: var(--text);
    background: var(--bg3);
}
.site-card-body  { padding: 16px 18px; }
.site-card-footer {
    padding: 12px 18px;
    border-top: 1px solid var(--border);
    background: var(--bg3);
}
.text-green { color: var(--green) !important; }
.count-badge {
    margin-left: auto;
    background: var(--green-lt); color: var(--green);
    font-size: 11px; font-weight: 700;
    padding: 2px 8px; border-radius: 20px;
}

/* ============================
   FILTERS
   ============================ */
.filters-row {
    display: flex; flex-wrap: wrap; align-items: center; gap: 10px;
}
.site-input {
    height: 36px;
    padding: 0 12px;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 13px;
    color: var(--text);
    background: var(--bg2);
    outline: none;
    transition: border-color .2s;
}
.site-input:focus { border-color: var(--green); }
.site-input.w-100 { width: 100%; height: auto; padding: 10px 12px; }
textarea.site-input { height: auto; padding: 10px 12px; resize: none; }
body.dark-mode .site-input { background: var(--bg3); color: var(--text); }
body.dark-mode select.site-input option { background: var(--bg3); }

/* ============================
   BUTTONS
   ============================ */
.btn-site-primary {
    display: inline-flex; align-items: center; gap: 6px;
    height: 36px; padding: 0 16px;
    background: var(--green); color: #fff;
    border: none; border-radius: 8px;
    font-size: 13px; font-weight: 600;
    cursor: pointer; text-decoration: none; transition: .15s;
}
.btn-site-primary:hover { background: #15803d; color: #fff; }
.btn-site-secondary {
    display: inline-flex; align-items: center; gap: 6px;
    height: 36px; padding: 0 16px;
    background: var(--bg3); color: var(--text2);
    border: 1px solid var(--border); border-radius: 8px;
    font-size: 13px; font-weight: 500;
    cursor: pointer; text-decoration: none; transition: .15s;
}
.btn-site-secondary:hover { background: var(--border); color: var(--text); }
.btn-site-danger {
    display: inline-flex; align-items: center; gap: 6px;
    height: 36px; padding: 0 16px;
    background: #ef4444; color: #fff;
    border: none; border-radius: 8px;
    font-size: 13px; font-weight: 600;
    cursor: pointer; transition: .15s;
}
.btn-site-danger:hover { background: #dc2626; }

/* ============================
   TABLE
   ============================ */
.table-wrap { overflow-x: auto; }
.site-table { width: 100%; border-collapse: collapse; }
.site-table thead th {
    padding: 10px 14px;
    font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: .6px;
    color: var(--text3);
    background: var(--bg3);
    border-bottom: 1px solid var(--border);
    white-space: nowrap;
}
.site-table tbody td {
    padding: 10px 14px;
    font-size: 13px; color: var(--text2);
    border-bottom: 1px solid var(--border);
    vertical-align: middle;
}
.site-table tbody tr:last-child td { border-bottom: none; }
.site-table tbody tr:hover td { background: var(--bg3); }

.td-main   { font-weight: 600; color: var(--text) !important; font-size: 13px; }
.td-sub    { font-size: 11px; color: var(--text3); margin-top: 2px; }
.td-reject { font-size: 11px; color: #ef4444; margin-top: 2px; }
.td-num    { color: var(--text3); font-size: 12px; }
.td-price  { font-weight: 700; color: var(--green); font-size: 13px; }
.td-price span { font-weight: 400; color: var(--text3); font-size: 11px; }
.td-empty  { text-align: center; padding: 40px; color: var(--text3); }

/* ============================
   PHOTO THUMBNAIL
   ============================ */
.logement-thumb {
    width: 46px; height: 38px;
    object-fit: cover;
    border-radius: 7px;
    border: 1px solid var(--border);
    display: block;
}
.no-photo {
    width: 46px; height: 38px;
    border-radius: 7px;
    border: 1px dashed var(--border);
    background: var(--bg3);
    display: flex; align-items: center; justify-content: center;
    color: var(--text3); font-size: 14px;
}

/* ============================
   STATUS BADGES
   ============================ */
.status-badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 9px; border-radius: 20px;
    font-size: 11px; font-weight: 700; white-space: nowrap;
}
.status-green  { background: #f0fdf4; color: #16a34a; border: 1px solid #bbf7d0; }
.status-orange { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
.status-red    { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
body.dark-mode .status-green  { background: rgba(34,197,94,.1);  color: #4ade80; border-color: rgba(34,197,94,.2); }
body.dark-mode .status-orange { background: rgba(245,158,11,.1); color: #fbbf24; border-color: rgba(245,158,11,.2); }
body.dark-mode .status-red    { background: rgba(239,68,68,.1);  color: #f87171; border-color: rgba(239,68,68,.2); }

/* ============================
   STAR BUTTON
   ============================ */
.star-btn {
    width: 30px; height: 30px; border-radius: 7px;
    border: 1px solid var(--border);
    background: var(--bg3);
    cursor: pointer; transition: .15s;
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 14px;
}
.star-on  { background: #fffbeb; border-color: #fde68a; color: #f59e0b; }
.star-off { color: var(--text3); }
.star-off:hover { border-color: #fde68a; color: #f59e0b; }

/* ============================
   ACTION BUTTONS
   ============================ */
.actions-row {
    display: flex; flex-wrap: wrap; gap: 4px; align-items: center;
}
.act-btn {
    width: 30px; height: 30px; border-radius: 7px;
    border: 1px solid var(--border);
    background: var(--bg3); color: var(--text3);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 12px; cursor: pointer; text-decoration: none;
    transition: .15s;
}
.act-view:hover   { background: #eff6ff; border-color: #93c5fd; color: #2563eb; }
.act-edit:hover   { background: #fffbeb; border-color: #fde68a; color: #d97706; }
.act-approve:hover{ background: #f0fdf4; border-color: #bbf7d0; color: #16a34a; }
.act-reject:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }
.act-delete:hover { background: #fef2f2; border-color: #fecaca; color: #dc2626; }

/* ============================
   MODAL
   ============================ */
.site-modal { border-radius: 12px; border: 1px solid var(--border); }
.site-modal .modal-header {
    border-bottom: 1px solid var(--border);
    background: var(--bg3);
    border-radius: 12px 12px 0 0;
}
.site-modal .modal-footer {
    border-top: 1px solid var(--border);
    background: var(--bg3);
    display: flex; gap: 8px; justify-content: flex-end;
}
.modal-label {
    display: block; font-size: 12px; font-weight: 600;
    color: var(--text2); margin-bottom: 6px;
}
body.dark-mode .site-modal,
body.dark-mode .modal-content { background: var(--bg2) !important; }
body.dark-mode .site-modal .modal-header,
body.dark-mode .site-modal .modal-footer { background: var(--bg3) !important; border-color: var(--border) !important; }
body.dark-mode .modal-title { color: var(--text) !important; }
</style>
@stop

@section('js')
<script>
function toggleTheme() {
    const isDark = document.body.classList.toggle('dark-mode');
    document.getElementById('theme-icon').className   = isDark ? 'fas fa-moon' : 'fas fa-sun';
    document.getElementById('theme-label').textContent = isDark ? 'Dark' : 'Light';
    localStorage.setItem('adminTheme', isDark ? 'dark' : 'light');
}
if (localStorage.getItem('adminTheme') === 'dark') {
    document.body.classList.add('dark-mode');
    document.addEventListener('DOMContentLoaded', function() {
        const i = document.getElementById('theme-icon');
        const l = document.getElementById('theme-label');
        if (i) i.className   = 'fas fa-moon';
        if (l) l.textContent = 'Dark';
    });
}
</script>
@stop