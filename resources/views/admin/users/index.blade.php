{{-- resources/views/admin/users/index.blade.php --}}
@extends('adminlte::page')
@section('title', 'Utilisateurs')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>Utilisateurs</h1>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nouvel utilisateur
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
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <form class="d-flex flex-wrap gap-2" method="GET">
            <input type="text" name="search" class="form-control" style="width:200px"
                   placeholder="Nom ou email..." value="{{ request('search') }}">
            <select name="role" class="form-control" style="width:140px">
                <option value="">Tous les rôles</option>
                <option value="admin"   {{ request('role') == 'admin'   ? 'selected' : '' }}>Admin</option>
                <option value="owner"   {{ request('role') == 'owner'   ? 'selected' : '' }}>Propriétaire</option>
                <option value="student" {{ request('role') == 'student' ? 'selected' : '' }}>Étudiant</option>
            </select>
            <select name="status" class="form-control" style="width:140px">
                <option value="">Tous</option>
                <option value="active"   {{ request('status') == 'active'   ? 'selected' : '' }}>Actifs</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Bloqués</option>
            </select>
            <button class="btn btn-primary">Filtrer</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Reset</a>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-dark">
                <tr>
                    <th>#</th><th>Nom</th><th>Email</th><th>Rôle</th>
                    <th>Statut</th><th>Vérifié</th><th>Inscrit le</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>
                        <strong>{{ $user->name }}</strong>
                        @if($user->phone)
                        <br><small class="text-muted">{{ $user->phone }}</small>
                        @endif
                    </td>
                    <td>{{ $user->email }}</td>
                    <td>
                        <span class="badge badge-{{ $user->role === 'admin' ? 'danger' : ($user->role === 'owner' ? 'warning' : 'info') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ $user->is_active ? 'success' : 'secondary' }}">
                            {{ $user->is_active ? 'Actif' : 'Bloqué' }}
                        </span>
                    </td>
                    <td class="text-center">
                        @if($user->is_verified)
                            <i class="fas fa-check-circle text-success"></i>
                        @else
                            <i class="fas fa-times-circle text-danger"></i>
                        @endif
                    </td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-info" title="Voir">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.users.toggle', $user) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-{{ $user->is_active ? 'secondary' : 'success' }}"
                                        title="{{ $user->is_active ? 'Bloquer' : 'Activer' }}">
                                    <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }}"></i>
                                </button>
                            </form>
                            @if(!$user->is_verified)
                            <form action="{{ route('admin.users.verify', $user) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-primary" title="Vérifier">
                                    <i class="fas fa-user-check"></i>
                                </button>
                            </form>
                            @endif
                            @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                  onsubmit="return confirm('Supprimer {{ $user->name }} ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Aucun utilisateur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $users->withQueryString()->links() }}</div>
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