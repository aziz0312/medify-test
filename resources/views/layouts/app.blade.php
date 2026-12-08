<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SIMRS Medify') }}</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.bunny.net/css?family=Nunito" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>

<body>
    <div id="app">
        @auth
            @php
                $user = Auth::user();
                $pelayananOpen = request()->is('pasiens*') || request()->is('kunjungans*');
                $farmasiOpen = request()->is('master-items*') || request()->is('kategori-items*');
                $kasirOpen = request()->is('billings*');
                $masterOpen = request()->is('polis*') || request()->is('dokters*');
            @endphp
            <div class="simrs-shell">
                <div class="simrs-backdrop" id="simrsBackdrop"></div>

                <aside class="simrs-sidebar" id="simrsSidebar" aria-label="Menu Utama SIMRS">
                    <a class="simrs-brand" href="{{ route('simrs.dashboard') }}">
                        <span>SIMRS Medify</span>
                        <span class="badge bg-info text-dark text-uppercase" style="font-size: 0.7rem;">{{ $user->role }}</span>
                    </a>

                    <nav class="simrs-nav">
                        <a href="{{ route('simrs.dashboard') }}"
                           class="simrs-nav-link {{ request()->is('simrs') ? 'active' : '' }}"
                           @if(request()->is('simrs')) aria-current="page" @endif>
                            <span>Dashboard SIMRS</span>
                        </a>

                        @if($user->hasRole('admin', 'pendaftaran', 'dokter', 'farmasi', 'kasir'))
                            <button class="simrs-tree-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#treePelayanan"
                                    aria-expanded="{{ $pelayananOpen ? 'true' : 'false' }}" aria-controls="treePelayanan">
                                <span>Pelayanan</span>
                                <span class="simrs-chevron" aria-hidden="true">&#9654;</span>
                            </button>
                            <ul class="collapse simrs-tree-children {{ $pelayananOpen ? 'show' : '' }}" id="treePelayanan">
                                @if($user->hasRole('admin', 'pendaftaran', 'dokter', 'kasir'))
                                    <li>
                                        <a href="{{ route('pasiens.index') }}"
                                           class="simrs-nav-link {{ request()->is('pasiens*') ? 'active' : '' }}"
                                           @if(request()->is('pasiens*')) aria-current="page" @endif>Data Pasien</a>
                                    </li>
                                @endif
                                @if($user->hasRole('admin', 'pendaftaran', 'dokter', 'farmasi'))
                                    <li>
                                        <a href="{{ route('kunjungans.index') }}"
                                           class="simrs-nav-link {{ request()->is('kunjungans*') ? 'active' : '' }}"
                                           @if(request()->is('kunjungans*')) aria-current="page" @endif>Kunjungan &amp; RM</a>
                                    </li>
                                @endif
                            </ul>
                        @endif

                        @if($user->hasRole('admin', 'farmasi', 'dokter'))
                            <button class="simrs-tree-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#treeFarmasi"
                                    aria-expanded="{{ $farmasiOpen ? 'true' : 'false' }}" aria-controls="treeFarmasi">
                                <span>Farmasi &amp; Logistik</span>
                                <span class="simrs-chevron" aria-hidden="true">&#9654;</span>
                            </button>
                            <ul class="collapse simrs-tree-children {{ $farmasiOpen ? 'show' : '' }}" id="treeFarmasi">
                                <li>
                                    <a href="{{ url('/master-items') }}"
                                       class="simrs-nav-link {{ request()->is('master-items*') ? 'active' : '' }}"
                                       @if(request()->is('master-items*')) aria-current="page" @endif>Master Items</a>
                                </li>
                                @if($user->hasRole('admin', 'farmasi'))
                                    <li>
                                        <a href="{{ url('/kategori-items') }}"
                                           class="simrs-nav-link {{ request()->is('kategori-items*') ? 'active' : '' }}"
                                           @if(request()->is('kategori-items*')) aria-current="page" @endif>Kategori Items</a>
                                    </li>
                                @endif
                            </ul>
                        @endif

                        @if($user->hasRole('admin', 'kasir'))
                            <button class="simrs-tree-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#treeKasir"
                                    aria-expanded="{{ $kasirOpen ? 'true' : 'false' }}" aria-controls="treeKasir">
                                <span>Kasir &amp; Keuangan</span>
                                <span class="simrs-chevron" aria-hidden="true">&#9654;</span>
                            </button>
                            <ul class="collapse simrs-tree-children {{ $kasirOpen ? 'show' : '' }}" id="treeKasir">
                                <li>
                                    <a href="{{ route('billings.index') }}"
                                       class="simrs-nav-link {{ request()->is('billings*') ? 'active' : '' }}"
                                       @if(request()->is('billings*')) aria-current="page" @endif>Billing / Tagihan</a>
                                </li>
                            </ul>
                        @endif

                        @if($user->hasRole('admin'))
                            <button class="simrs-tree-toggle" type="button"
                                    data-bs-toggle="collapse" data-bs-target="#treeMaster"
                                    aria-expanded="{{ $masterOpen ? 'true' : 'false' }}" aria-controls="treeMaster">
                                <span>Master Rumah Sakit</span>
                                <span class="simrs-chevron" aria-hidden="true">&#9654;</span>
                            </button>
                            <ul class="collapse simrs-tree-children {{ $masterOpen ? 'show' : '' }}" id="treeMaster">
                                <li>
                                    <a href="{{ route('polis.index') }}"
                                       class="simrs-nav-link {{ request()->is('polis*') ? 'active' : '' }}"
                                       @if(request()->is('polis*')) aria-current="page" @endif>Data Poli</a>
                                </li>
                                <li>
                                    <a href="{{ route('dokters.index') }}"
                                       class="simrs-nav-link {{ request()->is('dokters*') ? 'active' : '' }}"
                                       @if(request()->is('dokters*')) aria-current="page" @endif>Data Dokter</a>
                                </li>
                            </ul>
                        @endif
                    </nav>

                    <div class="simrs-sidebar-footer">
                        <div class="small text-white fw-semibold">{{ $user->name }}</div>
                        <div class="small text-secondary mb-2">{{ $user->email }}</div>
                        <a href="{{ route('logout') }}" class="btn btn-sm btn-outline-light w-100"
                           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            {{ __('Logout') }}
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </div>
                </aside>

                <div class="simrs-main">
                    <header class="simrs-topbar">
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button"
                                    id="sidebarToggle" aria-label="Toggle sidebar" aria-controls="simrsSidebar" aria-expanded="false">
                                &#9776; Menu
                            </button>
                            <span class="fw-semibold text-dark">Sistem Informasi Manajemen Rumah Sakit</span>
                        </div>
                        <div class="small text-muted d-none d-sm-block">
                            Login sebagai: <strong>{{ $user->name }}</strong> ({{ strtoupper($user->role) }})
                        </div>
                    </header>

                    <main class="py-4">
                        @yield('content')
                    </main>
                </div>
            </div>

            <script>
                (function () {
                    var sidebar = document.getElementById('simrsSidebar');
                    var backdrop = document.getElementById('simrsBackdrop');
                    var toggle = document.getElementById('sidebarToggle');
                    if (!sidebar || !backdrop || !toggle) return;

                    function setOpen(open) {
                        sidebar.classList.toggle('show', open);
                        backdrop.classList.toggle('show', open);
                        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                    }

                    toggle.addEventListener('click', function () {
                        setOpen(!sidebar.classList.contains('show'));
                    });
                    backdrop.addEventListener('click', function () { setOpen(false); });
                    document.addEventListener('keydown', function (e) {
                        if (e.key === 'Escape') setOpen(false);
                    });
                })();
            </script>
        @else
            <nav class="navbar navbar-expand-md navbar-light bg-white shadow-sm">
                <div class="container">
                    <a class="navbar-brand fw-bold" href="{{ url('/') }}">SIMRS Medify</a>
                    <div class="ms-auto d-flex gap-2">
                        @if (Route::has('login'))
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">{{ __('Login') }}</a>
                        @endif
                        @if (Route::has('register'))
                            <a class="btn btn-primary btn-sm" href="{{ route('register') }}">{{ __('Register') }}</a>
                        @endif
                    </div>
                </div>
            </nav>

            <main class="py-5">
                @yield('content')
            </main>
        @endauth
    </div>
    @yield('js')
</body>

</html>
