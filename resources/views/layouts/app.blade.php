<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Dashboard') · PALLAWA</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
@php($role = auth()->user()->role ?? 'guest')
<div class="app-shell">
  <aside class="sidebar" id="sidebar">
    <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark"><i class="fa-solid fa-people-group"></i></span><span>PALLAWA<small>WORKFORCE PLATFORM</small></span></a>
    <div class="workspace-label">MENU UTAMA</div>
    <nav class="nav flex-column sidebar-nav">
      @auth
      @if($role === 'worker')
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
        <div class="nav-caption">AKUN SAYA</div>
        <a class="nav-link {{ request()->routeIs('worker.profile') ? 'active' : '' }}" href="{{ route('worker.profile') }}"><i class="fa-regular fa-user"></i><span>Profil Pekerja</span></a>
        <a class="nav-link {{ request()->routeIs('worker.histories.*','worker.skills.*') ? 'active' : '' }}" href="{{ route('worker.histories.index') }}"><i class="fa-solid fa-briefcase"></i><span>Pengalaman & Keahlian</span></a>
        <a class="nav-link {{ request()->routeIs('worker.documents.*') ? 'active' : '' }}" href="{{ route('worker.documents.index') }}"><i class="fa-regular fa-folder-open"></i><span>Dokumen Saya</span></a>
        <a class="nav-link {{ request()->routeIs('worker.cv') ? 'active' : '' }}" href="{{ route('worker.cv') }}"><i class="fa-regular fa-file-lines"></i><span>CV Digital</span></a>
        <div class="nav-caption">KARIER & KEUANGAN</div>
        <a class="nav-link {{ request()->routeIs('worker.jobs*') ? 'active' : '' }}" href="{{ route('worker.jobs') }}"><i class="fa-solid fa-magnifying-glass"></i><span>Cari Lowongan</span></a>
        <a class="nav-link {{ request()->routeIs('worker.savings') ? 'active' : '' }}" href="{{ route('worker.savings') }}"><i class="fa-solid fa-wallet"></i><span>Tabungan</span></a>
        <a class="nav-link {{ request()->routeIs('worker.learning') ? 'active' : '' }}" href="{{ route('worker.learning') }}"><i class="fa-solid fa-graduation-cap"></i><span>Pelatihan & Proteksi</span></a>
        <a class="nav-link {{ request()->routeIs('worker.contracts.*') ? 'active' : '' }}" href="{{ route('worker.contracts.index') }}"><i class="fa-regular fa-calendar-check"></i><span>Pengingat Kontrak</span></a>
      @elseif($role === 'company')
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
        <div class="nav-caption">MANAJEMEN PERUSAHAAN</div>
        <a class="nav-link {{ request()->routeIs('company.profile') ? 'active' : '' }}" href="{{ route('company.profile') }}"><i class="fa-regular fa-building"></i><span>Profil Perusahaan</span></a>
        <a class="nav-link {{ request()->routeIs('company.vacancies.*') ? 'active' : '' }}" href="{{ route('company.vacancies.index') }}"><i class="fa-solid fa-rectangle-list"></i><span>Kelola Lowongan</span></a>
        <a class="nav-link {{ request()->routeIs('company.applications') ? 'active' : '' }}" href="{{ route('company.applications') }}"><i class="fa-solid fa-users"></i><span>Daftar Pelamar</span></a>
        <a class="nav-link {{ request()->routeIs('company.workers') ? 'active' : '' }}" href="{{ route('company.workers') }}"><i class="fa-solid fa-address-book"></i><span>Direktori Pekerja</span></a>
      @else
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
        <div class="nav-caption">PENGELOLAAN SISTEM</div>
        <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="fa-solid fa-users-gear"></i><span>Manajemen Pengguna</span></a>
        <a class="nav-link {{ request()->routeIs('admin.companies') ? 'active' : '' }}" href="{{ route('admin.companies') }}"><i class="fa-solid fa-building-circle-check"></i><span>Verifikasi Perusahaan</span></a>
        <a class="nav-link {{ request()->routeIs('admin.vacancies.*') ? 'active' : '' }}" href="{{ route('admin.vacancies.index') }}"><i class="fa-solid fa-briefcase"></i><span>Lowongan Global</span></a>
        <a class="nav-link {{ request()->routeIs('admin.trainings.*') ? 'active' : '' }}" href="{{ route('admin.trainings.index') }}"><i class="fa-solid fa-chalkboard-user"></i><span>Program Pelatihan</span></a>
        <a class="nav-link {{ request()->routeIs('admin.protections.*') ? 'active' : '' }}" href="{{ route('admin.protections.index') }}"><i class="fa-solid fa-shield-heart"></i><span>Perlindungan Pekerja</span></a>
      @endif
      @endauth
    </nav>
    <div class="sidebar-footer"><div class="help-card"><span class="help-icon"><i class="fa-regular fa-circle-question"></i></span><div><strong>Butuh bantuan?</strong><small>Hubungi administrator</small></div></div>
      @auth<form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-link"><i class="fa-solid fa-arrow-right-from-bracket"></i> Keluar akun</button></form>@endauth
    </div>
  </aside>
  <main class="main-area">
    <header class="topbar"><div class="d-flex align-items-center gap-3"><button class="mobile-menu" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="fa-solid fa-bars"></i></button><div><div class="topbar-eyebrow">{{ $role === 'admin' ? 'ADMINISTRATOR' : ($role === 'company' ? 'PORTAL PERUSAHAAN' : 'PORTAL PEKERJA') }}</div><div class="topbar-title">@yield('topbar','Ruang kerja Anda')</div></div></div>
      @auth<div class="user-menu"><div class="user-avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div><div class="user-meta"><strong>{{ auth()->user()->name }}</strong><small>{{ ucfirst(auth()->user()->role) }}</small></div></div>@endauth
    </header>
    <div class="content-area">
      @if(session('success'))<div class="alert alert-success alert-dismissible fade show app-alert"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
      @if(session('error'))<div class="alert alert-danger alert-dismissible fade show app-alert"><i class="fa-solid fa-circle-exclamation me-2"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
      @if($errors->any())<div class="alert alert-danger alert-dismissible fade show app-alert"><strong>Periksa kembali input Anda.</strong><ul class="mb-0 mt-2">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
      @yield('content')
      <footer class="app-footer">© {{ date('Y') }} PALLAWA <span>Platform Pekerja dan Pengelolaan Keuangan</span></footer>
    </div>
  </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>document.addEventListener('click',e=>{const s=document.getElementById('sidebar');if(s&&s.classList.contains('show')&&!s.contains(e.target)&&!e.target.closest('.mobile-menu'))s.classList.remove('show')});</script>
</body></html>
