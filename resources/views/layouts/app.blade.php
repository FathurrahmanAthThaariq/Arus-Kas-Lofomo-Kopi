<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Arus Kas Lofomo Kopi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        :root {
            --ink: #1f1812;
            --muted: #6f5f53;
            --paper: #f8f1e7;
            --surface: #fffaf3;
            --accent: #b45309;
            --accent-2: #0f766e;
            --ring: rgba(180, 83, 9, 0.18);
        }
        body {
            font-family: "Manrope", system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(1100px 500px at 20% -10%, rgba(180, 83, 9, 0.18), transparent 60%),
                radial-gradient(900px 500px at 90% 0%, rgba(15, 118, 110, 0.14), transparent 55%),
                linear-gradient(180deg, #faf4ec 0%, #f3e9dd 55%, #efe2d2 100%);
        }
        .font-display {
            font-family: "Fraunces", "Times New Roman", serif;
        }
        .card {
            background: var(--surface);
            border: 1px solid rgba(232, 218, 200, 0.9);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(45, 30, 15, 0.08);
        }
        .card-plain {
            background: rgba(255, 250, 243, 0.72);
            border: 1px solid rgba(232, 218, 200, 0.6);
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(45, 30, 15, 0.05);
        }
        .input,
        .select,
        .textarea {
            width: 100%;
            border: 1px solid #e3d3bf;
            border-radius: 14px;
            background: #fff;
            padding: 0.6rem 0.8rem;
            font-size: 0.95rem;
            transition: border 0.2s ease, box-shadow 0.2s ease;
        }
        .input:focus,
        .select:focus,
        .textarea:focus {
            outline: none;
            border-color: #d2b190;
            box-shadow: 0 0 0 4px var(--ring);
        }
        .btn {
            border-radius: 999px;
            padding: 0.55rem 1rem;
            font-weight: 600;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn:active {
            transform: translateY(1px);
        }
        .btn-primary {
            background: var(--accent);
            color: #fff6ec;
            box-shadow: 0 10px 20px rgba(180, 83, 9, 0.25);
        }
        .btn-secondary {
            background: var(--accent-2);
            color: #ecfdfb;
            box-shadow: 0 10px 20px rgba(15, 118, 110, 0.25);
        }
        .btn-outline {
            border: 1px solid #dcc8b0;
            color: var(--ink);
            background: #fffaf3;
        }
        .pill {
            border-radius: 999px;
            padding: 0.2rem 0.6rem;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .table-head {
            background: linear-gradient(90deg, rgba(180, 83, 9, 0.08), rgba(15, 118, 110, 0.08));
        }
        #loading-overlay {
            position: fixed;
            z-index: 9999;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(248, 241, 231, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.3s;
        }
        #loading-spinner {
            border: 4px solid #eadfce;
            border-top: 4px solid var(--accent);
            border-radius: 50%;
            width: 48px;
            height: 48px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="min-h-screen text-slate-900">
    <!-- Loading overlay -->
    <div id="loading-overlay">
        <div id="loading-spinner"></div>
    </div>

@php
    $appName = 'Arus Kas Lofomo Kopi';
    $navLink = 'inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold text-slate-700 hover:text-slate-900 hover:bg-white/70 transition';
    $navLinkActive = 'inline-flex items-center rounded-full px-4 py-2 text-sm font-semibold text-white bg-slate-900/90 shadow-sm transition';
@endphp

@auth
    {{-- Header --}}
    <header class="sticky top-0 z-40 border-b border-slate-200/70 bg-[rgba(255,250,243,0.9)] backdrop-blur">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            {{-- nav pakai relative agar nav-menu bisa absolute di tengah --}}
            <nav class="relative flex flex-wrap items-center justify-between gap-3 py-3">

                {{-- Logo (kiri) --}}
                <a class="flex items-center gap-2 text-sm font-semibold tracking-tight text-slate-900 shrink-0" href="{{ route('dashboard') }}">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-2xl bg-slate-900 text-white font-display">LK</span>
                    <span class="font-display text-lg">Lofomo Kopi</span>
                </a>

                {{-- Toggle mobile --}}
                <button id="navToggle" type="button" class="sm:hidden inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-3 py-2 text-slate-900 hover:bg-slate-50 transition" aria-controls="navMenu" aria-expanded="false">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="h-5 w-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                {{-- Nav links (tengah di desktop, dropdown di mobile) --}}
                <div id="navMenu" class="flex w-full basis-full flex-col gap-3 rounded-2xl border border-slate-200 bg-white/90 p-3 shadow-lg
                    sm:absolute sm:left-1/2 sm:-translate-x-1/2 sm:basis-auto sm:w-auto sm:flex-row sm:items-center sm:gap-1
                    sm:rounded-none sm:border-0 sm:bg-transparent sm:p-0 sm:shadow-none">
                    <a class="{{ request()->routeIs('dashboard') ? $navLinkActive : $navLink }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="{{ request()->routeIs('transactions.*') ? $navLinkActive : $navLink }}" href="{{ route('transactions.index') }}">Transaksi</a>
                    <a class="{{ request()->routeIs('reports.*') ? $navLinkActive : $navLink }}" href="{{ route('reports.cashflow') }}">Laporan</a>
                    @if(auth()->user()->isOwner())
                        <a class="{{ request()->routeIs('users.*') ? $navLinkActive : $navLink }}" href="{{ route('users.index') }}">User</a>
                    @endif
                    @if(auth()->user()->isOwner())
                        <a class="{{ request()->routeIs('categories.*') ? $navLinkActive : $navLink }}" href="{{ route('categories.index') }}">Kategori</a>
                    @endif
                </div>

                {{-- User dropdown (kanan) --}}
                <div class="hidden sm:flex sm:items-center sm:shrink-0">
                    <details class="group relative" data-dropdown>
                        <summary class="list-none cursor-pointer rounded-2xl border border-slate-200 bg-white/80 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-white">
                            <span class="inline-flex items-center gap-2">
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-amber-100 text-amber-800">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                                        <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-4.418 0-8 2.015-8 4.5V20h16v-1.5c0-2.485-3.582-4.5-8-4.5z" />
                                    </svg>
                                </span>
                                <span>{{ auth()->user()->name }} <span class="text-slate-500">({{ auth()->user()->role }})</span></span>
                            </span>
                        </summary>
                        <div class="absolute right-0 mt-2 w-48 rounded-2xl border border-slate-200 bg-white p-2 text-sm shadow-lg">
                            <div class="px-2 py-1 text-xs text-slate-500">Profil</div>
                            <div class="px-2 py-1 text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</div>
                            <div class="px-2 pb-2 text-xs text-slate-500">Role: {{ auth()->user()->role }}</div>
                            @if(auth()->user()->isOwner())
                                <a class="block rounded-xl px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('users.index') }}">Kelola User</a>
                            @endif
                            <form method="post" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm text-rose-700 hover:bg-rose-50">Logout</button>
                            </form>
                        </div>
                    </details>
                </div>

                {{-- User dropdown di mobile (bagian dari navMenu) --}}
                <div id="navMenuUser" class="flex w-full flex-col gap-2 sm:hidden">
                    <div class="rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-xs font-semibold text-slate-700">
                        <div class="text-xs text-slate-500">Profil</div>
                        <div class="mt-0.5 text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</div>
                        <div class="text-xs text-slate-500">Role: {{ auth()->user()->role }}</div>
                    </div>
                    @if(auth()->user()->isOwner())
                        <a class="rounded-xl border border-slate-200 bg-white/80 px-3 py-2 text-sm text-slate-700 hover:bg-slate-50" href="{{ route('users.index') }}">Kelola User</a>
                    @endif
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-rose-100 bg-rose-50 px-3 py-2 text-left text-sm text-rose-700 hover:bg-rose-100">Logout</button>
                    </form>
                </div>

            </nav>
        </div>
    </header>
@endauth

{{-- Main --}}
@guest
<main class="mx-auto flex min-h-screen max-w-6xl items-center px-4 py-10 sm:px-6">
@else
<main class="mx-auto max-w-6xl px-4 py-6 sm:px-6">
@endguest
    {{-- Warna untuk Chart.js --}}
    <span id="tw-income-color" class="hidden text-emerald-600"></span>
    <span id="tw-expense-color" class="hidden text-rose-600"></span>

    {{-- Flash messages --}}
    @if(session('success'))
        <div class="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-950">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-950">{{ session('error') }}</div>
    @endif

    @yield('content')
</main>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('navToggle');
    const menu = document.getElementById('navMenu');
    const menuUser = document.getElementById('navMenuUser');
    if (!toggle || !menu) return;

    const setExpanded = (show) => {
        toggle.setAttribute('aria-expanded', show);
        menu.classList.toggle('hidden', !show);
        menu.classList.toggle('flex', show);
        if (menuUser) {
            menuUser.classList.toggle('hidden', !show);
            menuUser.classList.toggle('flex', show);
        }
    };

    toggle.addEventListener('click', () => setExpanded(toggle.getAttribute('aria-expanded') !== 'true'));

    const sync = () => {
        const isDesktop = window.matchMedia('(min-width: 640px)').matches;
        if (isDesktop) {
            // Di desktop: selalu tampilkan navMenu (nav links), sembunyikan navMenuUser
            menu.classList.remove('hidden');
            menu.classList.add('flex');
            if (menuUser) {
                menuUser.classList.add('hidden');
                menuUser.classList.remove('flex');
            }
        } else {
            // Di mobile: ikuti state toggle
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            setExpanded(expanded);
        }
    };
    window.addEventListener('resize', sync);
    sync();
});
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dropdowns = document.querySelectorAll('details[data-dropdown]');
    if (!dropdowns.length) return;

    const closeAll = (except) => {
        dropdowns.forEach((dd) => {
            if (dd !== except) dd.removeAttribute('open');
        });
    };

    dropdowns.forEach((dd) => {
        const summary = dd.querySelector('summary');
        if (!summary) return;
        summary.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const isOpen = dd.hasAttribute('open');
            closeAll(dd);
            if (!isOpen) {
                dd.setAttribute('open', 'open');
            }
        });
    });

    document.addEventListener('click', () => closeAll());
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeAll();
    });
});
</script>
<script>
// Loading overlay logic
window.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('loading-overlay');
    if (!overlay) return;

    const minTime = 300;
    const shownAt = window.__loadingOverlayShownAt || Date.now();
    const hide = () => {
        overlay.style.opacity = 0;
        setTimeout(() => overlay.style.display = 'none', 400);
    };
    const elapsed = Date.now() - shownAt;
    if (elapsed < minTime) {
        setTimeout(hide, minTime - elapsed);
    } else {
        hide();
    }
});

document.querySelectorAll('a[href]:not([target]):not([href^="#"])').forEach(link => {
    link.addEventListener('click', function(e) {
        if (e.ctrlKey || e.metaKey || e.altKey || e.shiftKey) return;
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.style.display = 'flex';
            overlay.style.opacity = 1;
            window.__loadingOverlayShownAt = Date.now();
        }
    });
});
</script>
@yield('scripts')
</body>
</html>