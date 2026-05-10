{{-- resources/views/admin/reviews/index.blade.php --}}
@extends('adminlte::page')
@section('title', 'Avis')
@section('content_header')<h1>Gestion des avis</h1>@stop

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
            <input type="text" name="search" class="form-control" style="width:200px"
                   placeholder="Nom client..." value="{{ request('search') }}">
            <select name="visibility" class="form-control" style="width:160px">
                <option value="">Tous</option>
                <option value="visible" {{ request('visibility') == 'visible' ? 'selected' : '' }}>Visibles</option>
                <option value="hidden"  {{ request('visibility') == 'hidden'  ? 'selected' : '' }}>Masqués</option>
            </select>
            <button class="btn btn-primary">Filtrer</button>
        </form>
    </div>
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="thead-dark">
                <tr><th>#</th><th>Étudiant</th><th>Logement</th><th>Note</th><th>Commentaire</th><th>Visible</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                <tr>
                    <td>{{ $review->id }}</td>
                    <td>{{ $review->user->name }}</td>
                    <td>{{ Str::limit($review->logement->titre, 30) }}</td>
                    <td>
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $review->note ? 'text-warning' : 'text-muted' }}"
                               style="font-size:11px"></i>
                        @endfor
                    </td>
                    <td>{{ Str::limit($review->commentaire, 50) }}</td>
                    <td>
                        <span class="badge badge-{{ $review->is_visible ? 'success' : 'secondary' }}">
                            {{ $review->is_visible ? 'Oui' : 'Non' }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('admin.reviews.show', $review) }}" class="btn btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.reviews.toggle', $review) }}" method="POST">
                                @csrf @method('PATCH')
                                <button class="btn btn-{{ $review->is_visible ? 'secondary' : 'success' }}"
                                        title="{{ $review->is_visible ? 'Masquer' : 'Afficher' }}">
                                    <i class="fas fa-{{ $review->is_visible ? 'eye-slash' : 'eye' }}"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.reviews.destroy', $review) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cet avis ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center py-4 text-muted">Aucun avis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer">{{ $reviews->withQueryString()->links() }}</div>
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
body.dark-mode .content-wrapper,body.dark-mode .main-sidebar,body.dark-mode .main-header,body.dark-mode .card{background:var(--bg2)!important;border-color:var(--border)!important}
body.dark-mode .wrapper{background:var(--bg)!important}
body.dark-mode .card-header,body.dark-mode .card-footer{background:var(--bg3)!important;border-color:var(--border)!important}
body.dark-mode .table{color:var(--text2)}
body.dark-mode .table thead th{background:var(--bg3)!important;color:var(--text3);border-color:var(--border)}
body.dark-mode .table td,body.dark-mode .table th{border-color:var(--border)}
body.dark-mode .table-hover tbody tr:hover td{background:var(--bg3)}
body.dark-mode .form-control{background:var(--bg3);border-color:var(--border);color:var(--text)}
body.dark-mode h1,body.dark-mode strong{color:var(--text)}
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