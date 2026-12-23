@props(['title' => null, 'ogType' => 'website', 'description' => 'Cek status gizi balita 0–60 bulan sesuai standar Permenkes No. 2 Tahun 2020 dan dapatkan edukasi gizi yang sesuai kondisi anak.'])
@php
    $fullTitle = $title ? $title.' · GiziTumbuh' : 'Cek Status Gizi Balita Online · GiziTumbuh';
    // Hanya halaman publik yang boleh diindeks. Hasil cek, akun, data anak, dan admin tidak.
    $indexable = request()->routeIs('home', 'check.create', 'articles.index', 'articles.show', 'about');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    @if ($indexable)
        <link rel="canonical" href="{{ url()->current() }}">
        <meta property="og:url" content="{{ url()->current() }}">
    @else
        <meta name="robots" content="noindex">
    @endif
    <meta property="og:site_name" content="GiziTumbuh">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ asset('images/og-image.jpg') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Logo GiziTumbuh">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="icon" sizes="48x48" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon-180.png') }}">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ $head ?? '' }}
</head>
<body class="flex min-h-screen flex-col">
    <a href="#konten" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-md focus:bg-surface focus:px-4 focus:py-2">Lewati ke konten</a>

    <header class="border-b border-border bg-background" x-data="{ open: false }" @keydown.escape.window="open = false">
        <div class="container-page flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center">
                <img src="{{ asset('images/logo-full.png') }}" alt="GiziTumbuh" class="h-9 w-auto" width="82" height="36">
            </a>

            <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                <a href="{{ route('check.create') }}" @class(['nav-link', 'nav-link-active' => request()->routeIs('check.*')])>Cek Gizi</a>
                <a href="{{ route('articles.index') }}" @class(['nav-link', 'nav-link-active' => request()->routeIs('articles.*')])>Edukasi</a>
                <a href="{{ route('about') }}" @class(['nav-link', 'nav-link-active' => request()->routeIs('about')])>Tentang</a>
                @auth
                    <a href="{{ route('dashboard') }}" @class(['nav-link', 'nav-link-active' => request()->routeIs('dashboard', 'children.*')])>Dasbor</a>
                @endauth
            </nav>

            <div class="hidden items-center gap-2 md:flex">
                @auth
                    <div class="relative" x-data="{ menu: false }" @click.outside="menu = false">
                        <button type="button" class="btn btn-secondary" @click="menu = !menu" :aria-expanded="menu" aria-haspopup="true">
                            <x-icon name="user" size="18" />
                            <span class="max-w-36 truncate">{{ auth()->user()->name }}</span>
                            <x-icon name="chevron-down" size="16" />
                        </button>
                        <div x-show="menu" x-cloak class="absolute right-0 z-30 mt-2 w-56 rounded-md border border-border bg-surface p-1 shadow-card">
                            @can('admin')
                                <a href="{{ route('admin.articles.index') }}" class="nav-link flex items-center gap-2">
                                    <x-icon name="settings" size="18" /> Panel admin
                                </a>
                            @endcan
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nav-link flex w-full cursor-pointer items-center gap-2 text-left">
                                    <x-icon name="log-out" size="18" /> Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                    <a href="{{ route('check.create') }}" class="btn btn-primary">Cek sekarang</a>
                @endauth
            </div>

            <button type="button" class="btn btn-secondary px-3 md:hidden" @click="open = !open" :aria-expanded="open" aria-controls="menu-mobile">
                <x-icon name="menu" x-show="!open" />
                <x-icon name="x" x-show="open" x-cloak />
                <span class="sr-only">Buka menu</span>
            </button>
        </div>

        <nav id="menu-mobile" x-show="open" x-cloak class="border-t border-border md:hidden" aria-label="Navigasi seluler"
            x-effect="if (open) $nextTick(() => $el.querySelector('a')?.focus())">
            <div class="container-page flex flex-col gap-1 py-3">
                <a href="{{ route('check.create') }}" class="nav-link py-3">Cek Gizi</a>
                <a href="{{ route('articles.index') }}" class="nav-link py-3">Edukasi</a>
                <a href="{{ route('about') }}" class="nav-link py-3">Tentang</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="nav-link py-3">Dasbor</a>
                    @can('admin')
                        <a href="{{ route('admin.articles.index') }}" class="nav-link py-3">Panel admin</a>
                    @endcan
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="btn btn-secondary w-full">Keluar</button>
                    </form>
                @else
                    <div class="mt-2 grid grid-cols-2 gap-2">
                        <a href="{{ route('login') }}" class="btn btn-secondary">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                    </div>
                @endauth
            </div>
        </nav>
    </header>

    @if (session('status') || session('error'))
        <div class="container-page mt-4">
            @if (session('status'))
                <div class="alert border-status-normal-border bg-status-normal-bg text-status-normal-fg" role="status"
                    x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)">
                    <x-icon name="circle-check" class="mt-0.5" />
                    <p class="flex-1">{{ session('status') }}</p>
                    <button type="button" class="cursor-pointer" @click="show = false"><x-icon name="x" size="18" /><span class="sr-only">Tutup</span></button>
                </div>
            @endif
            @if (session('error'))
                <div class="alert border-status-referral-border bg-status-referral-bg text-status-referral-fg" role="alert" x-data="{ show: true }" x-show="show">
                    <x-icon name="octagon-alert" class="mt-0.5" />
                    <p class="flex-1">{{ session('error') }}</p>
                    <button type="button" class="cursor-pointer" @click="show = false"><x-icon name="x" size="18" /><span class="sr-only">Tutup</span></button>
                </div>
            @endif
        </div>
    @endif

    <main id="konten" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-16 border-t border-border bg-surface">
        <div class="container-page grid gap-8 py-10 text-sm text-muted-foreground md:grid-cols-3">
            <div>
                <img src="{{ asset('images/logo-full.png') }}" alt="GiziTumbuh" class="mb-3 h-9 w-auto" width="82" height="36" loading="lazy">
                <p>Nutrisi Hari Ini, Masa Depan Lebih Baik.</p>
            </div>
            <div>
                <h2 class="mb-2 text-sm font-semibold">Standar yang dipakai</h2>
                <p>Permenkes No. 2 Tahun 2020 tentang Standar Antropometri Anak, yang mengacu pada WHO Child Growth Standards.</p>
                <a href="{{ route('about') }}" class="mt-2 inline-block font-medium">Metodologi perhitungan</a>
            </div>
            <div>
                <h2 class="mb-2 text-sm font-semibold">Penting</h2>
                <p>Hasil GiziTumbuh adalah skrining edukatif, bukan diagnosis. Untuk pemeriksaan, kunjungi posyandu, puskesmas, atau tenaga kesehatan.</p>
            </div>
        </div>
        <div class="border-t border-border">
            <p class="container-page py-4 text-xs text-muted-foreground">&copy; {{ date('Y') }} Tim GiziTumbuh · IT Competition 2026</p>
        </div>
    </footer>
    {{ $scripts ?? '' }}
</body>
</html>
