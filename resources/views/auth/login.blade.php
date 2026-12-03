<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — PanitiaKu Attendance OS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Source+Code+Pro:wght@400;500;600&family=Wix+Madefor+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface text-on-surface font-body antialiased min-h-screen flex flex-col items-center justify-center p-4">

    <main class="w-full max-w-md flex flex-col gap-6">

        <!-- Brand Header -->
        <div class="flex flex-col items-center gap-2 text-center">
            <div class="w-11 h-11 rounded bg-primary flex items-center justify-center text-on-primary shadow-sm">
                <span class="material-symbols-outlined text-[24px]" aria-hidden="true">event_available</span>
            </div>
            <div class="flex flex-col">
                <h1 class="font-headline text-headline-lg text-on-surface">PanitiaKu</h1>
                <p class="font-body text-body-md text-on-surface-variant">Attendance OS &bull; Masuk ke akun Anda</p>
            </div>
        </div>

        <!-- Login Card -->
        <section class="w-full bg-surface-container-lowest border border-outline-variant rounded-md shadow-sm p-6 flex flex-col gap-5">
            @if ($errors->any())
                <div class="flex items-start gap-2.5 px-4 py-3 rounded bg-rose-container border border-rose/20 text-on-rose-container" role="alert">
                    <span class="material-symbols-outlined text-[20px] text-rose shrink-0 mt-0.5" aria-hidden="true">error</span>
                    <span class="font-label text-label-md">{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="flex flex-col gap-4">
                @csrf

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">NRP / Username</span>
                    <input
                        type="text"
                        name="nrp"
                        value="{{ old('nrp') }}"
                        required
                        autofocus
                        placeholder="Masukkan NRP (atau 'admin')"
                        class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-mono text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Password</span>
                    <input
                        type="password"
                        name="password"
                        required
                        placeholder="Masukkan password"
                        class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3.5 py-2.5 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary"
                    >
                </label>

                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-outline text-primary focus:ring-primary">
                    <span class="font-body text-body-sm text-on-surface-variant">Ingat sesi login saya</span>
                </label>

                <button type="submit" class="mt-1 w-full inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                    <span class="font-label text-label-lg">Masuk</span>
                </button>
            </form>
        </section>

        <p class="text-center font-body text-body-sm text-on-surface-variant">
            Default password panitia adalah <span class="font-mono text-on-surface">NRP</span> masing-masing.
        </p>

    </main>

</body>
</html>
