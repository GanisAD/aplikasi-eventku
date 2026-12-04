<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kirim Kehadiran — PanitiaKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;500;600&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col">

    <!-- Simple Header -->
    <header class="w-full border-b border-outline-variant bg-surface-container-lowest">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded bg-primary flex items-center justify-center text-on-primary shadow-sm shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event_available</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline text-title-lg text-on-surface leading-tight truncate">PanitiaKu</span>
                    <span class="font-label text-label-sm text-on-surface-variant">Portal Kehadiran</span>
                </div>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="hidden sm:flex flex-col items-end">
                    <span class="font-label text-label-sm text-on-surface-variant">Masuk sebagai</span>
                    <span class="font-title text-title-md text-on-surface truncate max-w-[180px]">{{ auth()->user()->name }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">logout</span>
                        <span class="font-label text-label-lg">Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Centered Content -->
    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md flex flex-col gap-5">

            <section class="w-full bg-surface-container-lowest border border-outline-variant rounded-md shadow-sm p-6 sm:p-8 flex flex-col gap-5">
                <div class="flex flex-col gap-2 text-center">
                    <div class="mx-auto w-12 h-12 rounded-full bg-primary-container text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[26px]" aria-hidden="true">how_to_reg</span>
                    </div>
                    <h1 class="font-headline text-headline-lg text-on-surface">Kirim Kehadiran</h1>
                    <p class="font-body text-body-md text-on-surface-variant">Masukkan kode attendance yang diberikan oleh admin untuk mencatat kehadiran Anda.</p>
                </div>

                @if (session('success'))
                    <div class="flex items-start gap-2.5 px-4 py-3 rounded bg-emerald-container border border-emerald/20 text-on-emerald-container" role="status">
                        <span class="material-symbols-outlined text-[20px] text-emerald shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <span class="font-label text-label-lg">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="flex items-start gap-2.5 px-4 py-3 rounded bg-rose-container border border-rose/20 text-on-rose-container" role="alert">
                        <span class="material-symbols-outlined text-[20px] text-rose shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span class="font-label text-label-lg">{{ session('error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flex items-start gap-2.5 px-4 py-3 rounded bg-rose-container border border-rose/20 text-on-rose-container" role="alert">
                        <span class="material-symbols-outlined text-[20px] text-rose shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span class="font-label text-label-lg">{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('attendance.submit') }}" method="POST" class="flex flex-col gap-4">
                    @csrf

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Kode Attendance</span>
                        <input
                            type="text"
                            name="code"
                            value="{{ old('code') }}"
                            required
                            autofocus
                            maxlength="10"
                            autocomplete="off"
                            placeholder="Contoh: AB12CD34"
                            class="w-full rounded border border-outline-variant bg-surface-container-lowest px-4 py-3 font-mono text-title-lg text-center uppercase tracking-widest text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary"
                        >
                    </label>

                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 active:scale-[0.99] transition-all duration-state-change">
                        <span class="material-symbols-outlined text-[19px]" aria-hidden="true">send</span>
                        <span class="font-label text-label-lg">Kirim Kehadiran</span>
                    </button>
                </form>
            </section>

            <p class="text-center font-body text-body-sm text-on-surface-variant">
                &copy; {{ date('Y') }} PanitiaKu Attendance OS
            </p>
        </div>
    </main>

</body>
</html>
