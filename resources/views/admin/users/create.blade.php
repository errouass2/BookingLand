{{-- resources/views/admin/users/create.blade.php --}}
@extends('adminlte::page')
@section('title', 'Créer un utilisateur')
@section('content_header')<h1>Créer un utilisateur</h1>@stop

@section('content')

<div class="theme-toggle" onclick="toggleTheme()">
    <i class="fas fa-moon" id="theme-icon"></i>
    <div class="toggle-track"><div class="toggle-thumb"></div></div>
    <span id="theme-label">Dark</span>
</div>

<div class="card col-md-7">
    <div class="card-body">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Nom complet</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
            </div>
            <div class="form-group">
                <label>Rôle</label>
                <select name="role" class="form-control">
                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Étudiant</option>
                    <option value="owner"   {{ old('role') == 'owner'   ? 'selected' : '' }}>Propriétaire</option>
                    <option value="admin"   {{ old('role') == 'admin'   ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-success">
                    <i class="fas fa-save"></i> Créer
                </button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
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
body.dark-mode .form-control{background:var(--bg3);border-color:var(--border);color:var(--text)}
body.dark-mode select.form-control option{background:var(--bg3);color:var(--text)}
body.dark-mode h1,body.dark-mode strong,body.dark-mode label{color:var(--text)}
body.dark-mode .text-muted{color:var(--text3)!important}
body.dark-mode .invalid-feedback{color:#f87171}
</style>
@stop

@section('js')
<script>
function toggleTheme(){const d=document.body.classList.toggle('dark-mode');document.getElementById('theme-icon').className=d?'fas fa-moon':'fas fa-sun';document.getElementById('theme-label').textContent=d?'Dark':'Light';localStorage.setItem('adminTheme',d?'dark':'light')}
if(localStorage.getItem('adminTheme')==='dark'){document.body.classList.add('dark-mode');document.addEventListener('DOMContentLoaded',function(){var i=document.getElementById('theme-icon'),l=document.getElementById('theme-label');if(i)i.className='fas fa-moon';if(l)l.textContent='Dark';})}
</script>
@stop