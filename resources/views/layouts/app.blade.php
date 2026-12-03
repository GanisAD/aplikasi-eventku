<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PanitiaKu — Attendance OS')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;500;600&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased" x-data="{ mobileNavOpen: false }">

    <div class="min-h-screen flex bg-surface">

        <!-- Mobile Sidebar Backdrop -->
        <div
            x-show="mobileNavOpen"
            x-cloak
            x-transition.opacity
            @click="mobileNavOpen = false"
            class="fixed inset-0 z-40 bg-on-surface/40 lg:hidden"
            aria-hidden="true"
        ></div>

        <!-- Mobile Slide-Over Sidebar -->
        <aside
            x-show="mobileNavOpen"
            x-cloak
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="-translate-x-full"
            x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-x-0"
            x-transition:leave-end="-translate-x-full"
            class="fixed inset-y-0 left-0 z-50 w-60 flex flex-col bg-surface-container-lowest border-r border-outline-variant lg:hidden"
        >
            <div class="flex items-center justify-between px-6 h-16 border-b border-outline-variant">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded bg-primary flex items-center justify-center text-on-primary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_available</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-headline text-title-lg text-on-surface leading-tight">PanitiaKu</span>
                        <span class="font-label text-label-sm text-on-surface-variant">Attendance OS</span>
                    </div>
                </div>
                <button type="button" @click="mobileNavOpen = false" aria-label="Close navigation" class="inline-flex items-center justify-center w-8 h-8 rounded text-outline hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <nav aria-label="Mobile navigation" class="flex-1 px-3 py-5 flex flex-col gap-1">
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('dashboard') }}"
                       @if(request()->routeIs('dashboard*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded transition-colors duration-state-change {{ request()->routeIs('dashboard*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" @if(request()->routeIs('dashboard*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">dashboard</span>
                        <span class="{{ request()->routeIs('dashboard*') ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Dashboard</span>
                    </a>
                    <a href="{{ route('events.index') }}"
                       @if(request()->routeIs('events.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded transition-colors duration-state-change {{ request()->routeIs('events.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" @if(request()->routeIs('events.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">calendar_month</span>
                        <span class="{{ request()->routeIs('events.*') ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Events</span>
                    </a>
                    <a href="{{ route('committees.index') }}"
                       @if(request()->routeIs('committees.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded transition-colors duration-state-change {{ request()->routeIs('committees.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" @if(request()->routeIs('committees.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">groups</span>
                        <span class="{{ request()->routeIs('committees.*') ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Committees</span>
                    </a>
                @else
                    <a href="{{ route('panitia.dashboard') }}"
                       @if(request()->routeIs('panitia.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded transition-colors duration-state-change {{ request()->routeIs('panitia.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" @if(request()->routeIs('panitia.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">how_to_reg</span>
                        <span class="{{ request()->routeIs('panitia.*') ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Presensi Saya</span>
                    </a>
                @endif
            </nav>

            @php
                $authUser = auth()->user();
                $userName = $authUser?->name ?? 'User';
                $nameParts = preg_split('/\s+/', trim($userName));
                $userInitials = count($nameParts) >= 2
                    ? strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1))
                    : strtoupper(substr($userName, 0, 2));
                $userRoleLabel = $authUser?->isAdmin() ? 'Admin / Sekretaris' : 'Panitia (' . ($authUser?->nrp ?? '') . ')';
            @endphp

            <div class="p-4 border-t border-outline-variant">
                <div class="flex items-center justify-between gap-2 px-2 py-1.5 rounded bg-surface-container-low">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0">
                            <span class="font-label text-label-md">{{ $userInitials }}</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-title text-title-md text-on-surface truncate">{{ $userName }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant truncate">{{ $userRoleLabel }}</span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" title="Logout" aria-label="Logout" class="inline-flex items-center justify-center w-8 h-8 rounded text-outline hover:text-rose hover:bg-rose-container transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Fixed Left Sidebar (Desktop) -->
        <aside class="hidden lg:flex lg:flex-col lg:w-60 lg:fixed lg:inset-y-0 lg:left-0 bg-surface-container-lowest border-r border-outline-variant z-30 min-h-screen">
            <div class="flex items-center gap-3 px-6 h-16 border-b border-outline-variant">
                <div class="w-8 h-8 rounded bg-primary flex items-center justify-center text-on-primary">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_available</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline text-title-lg text-on-surface leading-tight">PanitiaKu</span>
                    <span class="font-label text-label-sm text-on-surface-variant">Attendance OS</span>
                </div>
            </div>

            <nav aria-label="Main navigation" class="flex-1 px-3 py-5 flex flex-col gap-1">
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('dashboard') }}"
                       @if(request()->routeIs('dashboard*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded transition-colors duration-state-change {{ request()->routeIs('dashboard*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" @if(request()->routeIs('dashboard*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">dashboard</span>
                        <span class="{{ request()->routeIs('dashboard*') ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Dashboard</span>
                    </a>
                    <a href="{{ route('events.index') }}"
                       @if(request()->routeIs('events.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded transition-colors duration-state-change {{ request()->routeIs('events.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" @if(request()->routeIs('events.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">calendar_month</span>
                        <span class="{{ request()->routeIs('events.*') ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Events</span>
                    </a>
                    <a href="{{ route('committees.index') }}"
                       @if(request()->routeIs('committees.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded transition-colors duration-state-change {{ request()->routeIs('committees.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" @if(request()->routeIs('committees.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">groups</span>
                        <span class="{{ request()->routeIs('committees.*') ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Committees</span>
                    </a>
                @else
                    <a href="{{ route('panitia.dashboard') }}"
                       @if(request()->routeIs('panitia.*')) aria-current="page" @endif
                       class="flex items-center gap-3 px-3 py-2.5 rounded transition-colors duration-state-change {{ request()->routeIs('panitia.*') ? 'bg-primary-container text-primary' : 'text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" @if(request()->routeIs('panitia.*')) style="font-variation-settings: 'FILL' 1;" @endif aria-hidden="true">how_to_reg</span>
                        <span class="{{ request()->routeIs('panitia.*') ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Presensi Saya</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-outline-variant">
                <div class="flex items-center justify-between gap-2 px-2 py-1.5 rounded bg-surface-container-low">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-primary text-on-primary flex items-center justify-center shrink-0">
                            <span class="font-label text-label-md">{{ $userInitials }}</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="font-title text-title-md text-on-surface truncate">{{ $userName }}</span>
                            <span class="font-body text-body-sm text-on-surface-variant truncate">{{ $userRoleLabel }}</span>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" title="Logout" aria-label="Logout" class="inline-flex items-center justify-center w-8 h-8 rounded text-outline hover:text-rose hover:bg-rose-container transition-colors duration-state-change">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content Shell -->
        <div class="flex-1 flex flex-col min-h-screen lg:pl-60 min-w-0" @hasSection('shell-x-data') x-data="@yield('shell-x-data')" @endif>

            @yield('sticky-header')

            <!-- Main Area -->
            <main class="flex-1 px-6 py-8 max-w-7xl w-full mx-auto flex flex-col gap-6 @yield('main-class')">

                <!-- Dismissible Toast / Banner Notifications -->
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between gap-3 px-4 py-3 rounded-md bg-emerald-container border border-emerald/20 text-on-emerald-container shadow-sm" role="status">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] text-emerald shrink-0" aria-hidden="true">check_circle</span>
                            <span class="font-label text-label-lg">{{ session('success') }}</span>
                        </div>
                        <button type="button" @click="show = false" aria-label="Tutup notifikasi" class="inline-flex items-center justify-center w-7 h-7 rounded text-on-emerald-container/70 hover:text-on-emerald-container hover:bg-emerald/10">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif

                @if (session('checkin_error'))
                    <div x-data="{ show: true }" x-show="show" x-transition class="flex items-center justify-between gap-3 px-4 py-3 rounded-md bg-rose-container border border-rose/20 text-on-rose-container shadow-sm" role="alert">
                        <div class="flex items-center gap-2.5">
                            <span class="material-symbols-outlined text-[20px] text-rose shrink-0" aria-hidden="true">error</span>
                            <span class="font-label text-label-lg">{{ session('checkin_error') }}</span>
                        </div>
                        <button type="button" @click="show = false" aria-label="Tutup peringatan" class="inline-flex items-center justify-center w-7 h-7 rounded text-on-rose-container/70 hover:text-on-rose-container hover:bg-rose/10">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div x-data="{ show: true }" x-show="show" x-transition class="flex items-start justify-between gap-3 px-4 py-3 rounded-md bg-rose-container border border-rose/20 text-on-rose-container shadow-sm" role="alert">
                        <div class="flex items-start gap-2.5">
                            <span class="material-symbols-outlined text-[20px] text-rose shrink-0 mt-0.5" aria-hidden="true">error</span>
                            <div class="flex flex-col gap-1">
                                <span class="font-title text-title-md">Terjadi kesalahan validasi:</span>
                                <ul class="list-disc list-inside font-body text-body-sm space-y-0.5">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <button type="button" @click="show = false" aria-label="Tutup peringatan" class="inline-flex items-center justify-center w-7 h-7 rounded text-on-rose-container/70 hover:text-on-rose-container hover:bg-rose/10 shrink-0">
                            <span class="material-symbols-outlined text-[18px]">close</span>
                        </button>
                    </div>
                @endif

                @yield('content')
            </main>

            @yield('sticky-footer')

            @yield('modals')

        </div>
    </div>

    @stack('scripts')

</body>
</html>
