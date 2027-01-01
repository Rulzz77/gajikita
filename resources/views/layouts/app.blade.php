<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"><title>@yield('title', 'Dashboard') · GajiKita</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">G</span><span>Gaji<span class="brand-light">Kita</span><small>PAYROLL MANAGEMENT</small></span></a>
        <div class="nav-caption">MENU UTAMA</div>
        <nav class="nav-list">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span>▦</span> Dashboard</a>
            <a class="nav-link {{ request()->routeIs('employees.*') ? 'active' : '' }}" href="{{ route('employees.index') }}"><span>♙</span> Data Karyawan</a>
            <a class="nav-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}" href="{{ route('attendance.index') }}"><span>▤</span> Absensi</a>
            <a class="nav-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}" href="{{ route('payroll.index') }}"><span>◫</span> Penggajian</a>
        </nav>
        <div class="sidebar-bottom"><div class="side-note"><span class="note-dot"></span><div><strong>Mode demonstrasi</strong><small>Data contoh untuk asesmen BNSP</small></div></div><div class="sidebar-foot">GajiKita v1.0 · Laravel 13</div></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><div><span class="eyebrow">SISTEM INFORMASI PENGGAJIAN</span><h1>@yield('page-heading', 'Dashboard')</h1></div><div class="user-menu"><div class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div><div><strong>{{ auth()->user()->name }}</strong><small>Administrator</small></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-btn" type="submit" title="Keluar">↗</button></form></div></header>
        <section class="content-area">
            @if (session('success'))<div class="alert success">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="alert error"><strong>Periksa kembali data:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @yield('content')
        </section>
    </main>
</div>
<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body></html>
