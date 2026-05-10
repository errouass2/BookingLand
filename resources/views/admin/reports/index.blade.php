{{-- resources/views/admin/reports/index.blade.php --}}
@extends('adminlte::page')
@section('title', 'Signalements')
@section('content_header')<h1>Signalements</h1>@stop

@section('content')

<div class="theme-toggle" onclick="toggleTheme()">
    <i class="fas fa-moon" id="theme-icon"></i>
    <div class="toggle-track"><div class="toggle-thumb"></div></div>
    <span id="theme-label">Dark</span>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <form class="d-flex gap-2" method="GET">
            <select name="status" class="form-control" style="width:180px">
                <option value="">Tous les statuts</option>
                <option value="pending"   {{ request('status') == 'pending'   ? 'selected' : '' }}>En attente</option>
                <option value="reviewed"  {{ request('status') == 'reviewed'  ? 'selected' : '' }}>Traités</option>
                <option value="dismissed" {{ request('status') == 'dismissed' ? 'selected' : '' }}>Rejetés</option>
            </select>
            <button class="btn btn-primary">Filtrer</button>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-dark">
                <tr><th>#</th><th>Signalé par</th><th>Type</th><th>Raison</th><th>Statut</th><th>Date</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($reports as $report)
                <tr>
                    <td>{{ $report->id }}</td>
                    <td>{{ $report->reporter->name }}</td>
                    <td>
                        <span class="badge badge-secondary">
                            {{ class_basename($report->reportable_type) }} #{{ $report->reportable_id }}
                        </span>
                    </td>
                    <td>{{ Str::limit($report->reason, 40) }}</td>
                    <td>
                        <span class="badge badge-{{ $report->status === 'pending' ? 'warning' : ($report->status === 'reviewed' ? 'success' : 'secondary') }}">
                            {{ ucfirst($report->status) }}
                        </span>
                    </td>
                    <td>{{ $report->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($report->status === 'pending')
                            <form action="{{ route('admin.reports.review', $report) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-success" title="Marquer traité">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.reports.dismiss', $report) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-secondary" title="Rejeter">
                                    <i class="fas fa-ban"></i>
                                </button>
                            </form>
                            @endif
                            <form action="{{ route('admin.reports.destroy', $report) }}" method="POST"
                                  onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Aucun signalement.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $reports->withQueryString()->links() }}</div>
</div>
@stop

@section('css')
<style>
body.dark-mode{--bg:#141b2d;--bg2:#1a2438;--bg3:#1f2c42;--bg4:#243350;--border:#2a3a5c;--green:#22c55e;--text:#e2e8f0;--text2:#94a3b8;--text3:#4a6080;--card-shadow:none;--track-left:2px}
body:not(.dark-mode){--bg:#f1f5f9;--bg2:#ffffff;--bg3:#f8fafc;--bg4:#e8f5e9;--border:#e2e8f0;--green:#16a34a;--text:#0f172a;--text2:#475569;--text3:#94a3b8;--card-shadow:0 1px 3px rgba(0,0,0,.08);--track-left:18px}
.theme-toggle{position:fixed;bottom:20px;right:20px;z-index:9999;display:flex;align-items:center;gap:8px;background:var(--bg2);border:1px solid var(--border);border-radius:30px;padding:6px 14px;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,.15);transition:.25s}
.theme-toggle span{font-size:12px;font-weight:600;color:var(--text2)}.theme-toggle i{font-size:14px;color:var(--text2)}
.toggle-track{width:36px;height:20px;border-radius:10px;background:var(--green);position:relative;transition:.25s}
.toggle-thumb{width:16px;height:16px;border-radius:50%;background:#fff;position:absolute;top:2px;left:var(--track-left);transition:.25s;box-shadow:0 1px 3px rgba(0,0,0,.2)}
body.dark-mode .content-wrapper,body.dark-mode .main-sidebar,body.dark-mode .main-header,body.dark-mode .card,body.dark-mode .modal-content{background:var(--bg2)!important;border-color:var(--border)!important}
body.dark-mode .wrapper{background:var(--bg)!important}
body.dark-mode .card-header,body.dark-mode .card-footer{background:var(--bg3)!important;border-color:var(--border)!important}
body.dark-mode .table{color:var(--text2)}
body.dark-mode .table thead th{background:var(--bg3)!important;color:var(--text3);border-color:var(--border)}
body.dark-mode .table td,body.dark-mode .table th{border-color:var(--border)}
body.dark-mode .table-hover tbody tr:hover td{background:var(--bg3)}
body.dark-mode .form-control{background:var(--bg3);border-color:var(--border);color:var(--text)}
body.dark-mode .modal-header,body.dark-mode .modal-footer{border-color:var(--border)}
body.dark-mode h1,body.dark-mode h5,body.dark-mode strong{color:var(--text)}
body.dark-mode .text-muted{color:var(--text3)!important}
body.dark-mode .alert-success{background:#1a3a2a;border-color:#2a5a3a;color:#4ade80}
</style>
@stop

@section('js')
<script>
function toggleTheme(){const d=document.body.classList.toggle('dark-mode');document.getElementById('theme-icon').className=d?'fas fa-moon':'fas fa-sun';document.getElementById('theme-label').textContent=d?'Dark':'Light';localStorage.setItem('adminTheme',d?'dark':'light')}
if(localStorage.getItem('adminTheme')==='dark'){document.body.classList.add('dark-mode');document.addEventListener('DOMContentLoaded',function(){var i=document.getElementById('theme-icon'),l=document.getElementById('theme-label');if(i)i.className='fas fa-moon';if(l)l.textContent='Dark';})}
</script>
@stop