<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Check-In: {{ $event->title }} — PanitiaKu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;500;600&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col items-center justify-center p-4">

    <main class="w-full max-w-md flex flex-col gap-5">

        <!-- Brand Header -->
        <div class="flex items-center justify-center gap-3">
            <div class="w-9 h-9 rounded bg-primary flex items-center justify-center text-on-primary shadow-sm">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event_available</span>
            </div>
            <div class="flex flex-col">
                <span class="font-headline text-title-lg text-on-surface leading-tight">PanitiaKu</span>
                <span class="font-label text-label-sm text-on-surface-variant">Self Check-In Portal</span>
            </div>
        </div>

        <!-- Main Card -->
        <section class="w-full bg-surface-container-lowest border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <!-- Event Info Header -->
            <div class="p-6 border-b border-outline-variant flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    @if ($event->is_checkin_open)
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-container text-on-emerald-container">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald" aria-hidden="true"></span>
                            <span class="font-label text-label-md">Presensi Dibuka</span>
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-rose-container text-on-rose-container">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose" aria-hidden="true"></span>
                            <span class="font-label text-label-md">Presensi Ditutup</span>
                        </span>
                    @endif

                    <span class="font-mono text-mono-sm text-on-surface-variant bg-surface-container-low px-2.5 py-0.5 rounded">
                        {{ $event->checkin_token }}
                    </span>
                </div>

                <h1 class="font-headline text-headline-md text-on-surface leading-snug">{{ $event->title }}</h1>

                <div class="flex flex-col gap-1.5 text-on-surface-variant">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[17px] text-primary shrink-0" aria-hidden="true">calendar_today</span>
                        <span class="font-body text-body-md tabular-nums">{{ $event->event_date->format('l, j M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[17px] text-primary shrink-0" aria-hidden="true">schedule</span>
                        <span class="font-body text-body-md tabular-nums">{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} WIB</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[17px] text-primary shrink-0" aria-hidden="true">location_on</span>
                        <span class="font-body text-body-md">{{ $event->location }}</span>
                    </div>
                </div>
            </div>

            <!-- Form / Closed State Body -->
            <div class="p-6 flex flex-col gap-4">
                @if (session('checkin_success'))
                    <div class="flex items-start gap-2.5 px-4 py-3 rounded bg-emerald-container border border-emerald/20 text-on-emerald-container" role="status">
                        <span class="material-symbols-outlined text-[20px] text-emerald shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
                        <span class="font-label text-label-lg">{{ session('checkin_success') }}</span>
                    </div>
                @endif

                @if (session('checkin_error'))
                    <div class="flex items-start gap-2.5 px-4 py-3 rounded bg-rose-container border border-rose/20 text-on-rose-container" role="alert">
                        <span class="material-symbols-outlined text-[20px] text-rose shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span class="font-label text-label-lg">{{ session('checkin_error') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flex items-start gap-2.5 px-4 py-3 rounded bg-rose-container border border-rose/20 text-on-rose-container" role="alert">
                        <span class="material-symbols-outlined text-[20px] text-rose shrink-0 mt-0.5" aria-hidden="true">error</span>
                        <span class="font-label text-label-lg">{{ $errors->first() }}</span>
                    </div>
                @endif

                @if ($event->is_checkin_open)
                    <form action="{{ route('checkin.submit', $event->checkin_token) }}" method="POST" class="flex flex-col gap-4">
                        @csrf
                        <label class="flex flex-col gap-1.5">
                            <span class="font-label text-label-md text-on-surface">Nomor Induk / NRP Panitia</span>
                            <input
                                type="text"
                                name="nrp"
                                value="{{ old('nrp') }}"
                                required
                                autofocus
                                inputmode="numeric"
                                placeholder="Contoh: 5025211001"
                                class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-mono text-body-lg text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary"
                            >
                        </label>

                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 active:scale-[0.99] transition-all duration-state-change">
                            <span class="material-symbols-outlined text-[19px]" aria-hidden="true">how_to_reg</span>
                            <span class="font-label text-label-lg">Catat Kehadiran (Hadir)</span>
                        </button>
                    </form>
                @else
                    <div class="py-4 text-center flex flex-col items-center gap-2">
                        <div class="w-12 h-12 rounded-full bg-surface-container-low text-outline flex items-center justify-center">
                            <span class="material-symbols-outlined text-[24px]" aria-hidden="true">lock</span>
                        </div>
                        <p class="font-title text-title-md text-on-surface">Sesi Self Check-In Ditutup</p>
                        <p class="font-body text-body-sm text-on-surface-variant">Silakan hubungi sekretaris atau koordinator acara untuk pencatatan presensi manual.</p>
                    </div>
                @endif
            </div>
        </section>

        <p class="text-center font-body text-body-sm text-on-surface-variant">
            &copy; {{ date('Y') }} PanitiaKu Attendance OS
        </p>
    </main>

</body>
</html>
