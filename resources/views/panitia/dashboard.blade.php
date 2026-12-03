@extends('layouts.app')

@section('title', 'Presensi Saya — PanitiaKu')

@section('content')
    <!-- Page Header -->
    <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <button type="button" @click="mobileNavOpen = true" aria-label="Open navigation" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
            <div class="flex flex-col gap-1">
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-headline text-headline-lg text-on-surface">{{ $committee?->name ?? auth()->user()->name }}</h1>
                    @if ($committee)
                        @php
                            $divClass = match ($committee->division) {
                                'Acara' => 'bg-violet-container text-on-violet-container',
                                'Perlengkapan' => 'bg-teal-container text-on-teal-container',
                                'PDD' => 'bg-orange-container text-on-orange-container',
                                'Humas' => 'bg-sky-container text-on-sky-container',
                                default => 'bg-secondary-container text-on-secondary-container',
                            };
                        @endphp
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $divClass }}">
                            <span class="font-label text-label-md">Divisi {{ $committee->division }}</span>
                        </span>
                    @endif
                </div>
                <p class="font-body text-body-md text-on-surface-variant">
                    NRP: <span class="font-mono text-on-surface">{{ $committee?->nrp ?? auth()->user()->nrp }}</span> &bull; Portal Presensi Mandiri Panitia
                </p>
            </div>
        </div>
    </header>

    <!-- Summary KPI Cards -->
    <section aria-label="Ringkasan kehadiran" class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-on-surface-variant">Total Event Ditugaskan</span>
                <div class="w-9 h-9 rounded bg-primary-container text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">calendar_month</span>
                </div>
            </div>
            <span class="font-display text-display-md text-on-surface tabular-nums">{{ $totalEvents }}</span>
        </article>

        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-on-surface-variant">Total Hadir</span>
                <div class="w-9 h-9 rounded bg-emerald-container text-on-emerald-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">how_to_reg</span>
                </div>
            </div>
            <div class="flex items-baseline justify-between gap-2">
                <span class="font-display text-display-md text-on-surface tabular-nums">{{ $hadirCount }}</span>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-amber-container text-on-amber-container">
                    <span class="font-label text-label-md">{{ $izinSakitCount }} Izin/Sakit</span>
                </span>
            </div>
        </article>

        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col justify-between gap-3">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-on-surface-variant">Persentase Kehadiran</span>
                <div class="w-9 h-9 rounded bg-emerald-container text-on-emerald-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">trending_up</span>
                </div>
            </div>
            <span class="font-display text-display-md text-on-surface tabular-nums">{{ $attendanceRate }}%</span>
        </article>
    </section>

    <!-- Self Check-In Card (Kode Token & Kamera QR) -->
    <section x-data="qrScannerComponent()" class="w-full bg-surface-container-lowest border border-primary/30 rounded-md p-6 shadow-sm flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-col gap-1.5">
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container w-fit">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">qr_code_scanner</span>
                    <span class="font-label text-label-md">Self Check-In (Anti Titip Absen)</span>
                </div>
                <h2 class="font-headline text-headline-md text-on-surface">Catat Kehadiran</h2>
                <p class="font-body text-body-md text-on-surface-variant">Pilih masukkan kode token 6-digit atau scan QR Code menggunakan kamera.</p>
            </div>

            <!-- Mode Switcher -->
            <div class="inline-flex items-center gap-1 p-1 rounded bg-surface-container-low border border-outline-variant shrink-0 self-start">
                <button type="button" @click="switchMode('code')"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded transition-colors duration-state-change"
                        :class="mode === 'code' ? 'bg-surface-container-lowest text-on-surface shadow-sm font-title text-title-md' : 'text-on-surface-variant hover:text-on-surface font-label text-label-lg'">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">pin</span>
                    <span>Kode Token</span>
                </button>
                <button type="button" @click="switchMode('camera')"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded transition-colors duration-state-change"
                        :class="mode === 'camera' ? 'bg-surface-container-lowest text-on-surface shadow-sm font-title text-title-md' : 'text-on-surface-variant hover:text-on-surface font-label text-label-lg'">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">photo_camera</span>
                    <span>Kamera QR</span>
                </button>
            </div>
        </div>

        <!-- Mode 1: Kode Token 6-Digit -->
        <form x-show="mode === 'code'" action="{{ route('panitia.checkin.manual') }}" method="POST" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
            @csrf
            <input
                type="text"
                name="token"
                maxlength="6"
                required
                placeholder="KODE6X"
                class="w-full sm:w-48 rounded border border-outline-variant bg-surface-container-lowest px-4 py-2.5 font-mono text-title-lg text-center uppercase tracking-widest text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary"
            >
            <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">check_circle</span>
                <span class="font-label text-label-lg">Check-In</span>
            </button>
        </form>

        <!-- Mode 2: Kamera QR Scanner -->
        <div x-show="mode === 'camera'" x-cloak class="flex flex-col items-center gap-3 p-4 rounded-md bg-surface-container-low border border-outline-variant">
            <div id="qr-reader" class="w-full max-w-sm overflow-hidden rounded bg-black"></div>
            <p x-show="cameraError" x-text="cameraError" class="font-body text-body-sm text-rose text-center"></p>
            <p class="font-body text-body-sm text-on-surface-variant text-center">Arahkan kamera ke QR Code event yang ditampilkan oleh panitia.</p>
        </div>
    </section>

    <!-- Attendance History Table -->
    <section aria-labelledby="history-title" class="w-full bg-surface-container-lowest border border-outline-variant rounded-md shadow-sm flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between gap-4">
            <h2 id="history-title" class="font-title text-title-lg text-on-surface">Riwayat Kehadiran Event</h2>
            <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $events->count() }} Event</span>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[680px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left">
                            <span class="font-label text-label-md text-on-surface-variant">Event</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left">
                            <span class="font-label text-label-md text-on-surface-variant">Tanggal &amp; Lokasi</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left">
                            <span class="font-label text-label-md text-on-surface-variant">Status</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left">
                            <span class="font-label text-label-md text-on-surface-variant">Waktu Check-In</span>
                        </th>
                        <th scope="col" class="px-5 py-3 text-left">
                            <span class="font-label text-label-md text-on-surface-variant">Catatan</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($events as $event)
                        @php
                            $status = $event->pivot->status ?? 'alpa';
                            $statusBadge = match ($status) {
                                'hadir' => 'bg-emerald-container text-on-emerald-container',
                                'izin' => 'bg-amber-container text-on-amber-container',
                                'sakit' => 'bg-sky-container text-on-sky-container',
                                default => 'bg-rose-container text-on-rose-container',
                            };
                        @endphp
                        <tr class="hover:bg-surface-container-low transition-colors duration-state-change">
                            <td class="px-5 py-3.5">
                                <span class="font-title text-title-md text-on-surface">{{ $event->title }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex flex-col">
                                    <span class="font-body text-body-md text-on-surface tabular-nums">{{ $event->event_date->format('D, j M Y') }} &bull; {{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} WIB</span>
                                    <span class="font-body text-body-sm text-on-surface-variant">{{ $event->location }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full {{ $statusBadge }}">
                                    <span class="font-label text-label-md">{{ ucfirst($status) }}</span>
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
                                    {{ $event->pivot->checked_in_at ? \Carbon\Carbon::parse($event->pivot->checked_in_at)->format('H:i') . ' WIB' : '—' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="font-body text-body-sm text-on-surface-variant">{{ $event->pivot->notes ?: '—' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center font-body text-body-md text-on-surface-variant">
                                Belum ada event yang ditugaskan untuk Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        function qrScannerComponent() {
            return {
                mode: 'code',
                scanner: null,
                cameraError: '',
                async switchMode(newMode) {
                    if (this.mode === newMode) return;
                    this.mode = newMode;
                    this.cameraError = '';

                    if (newMode === 'camera') {
                        await this.$nextTick();
                        this.startScanner();
                    } else {
                        this.stopScanner();
                    }
                },
                startScanner() {
                    if (typeof Html5Qrcode === 'undefined') {
                        this.cameraError = 'Library kamera QR gagal dimuat. Periksa koneksi internet Anda.';
                        return;
                    }
                    this.scanner = new Html5Qrcode('qr-reader');
                    this.scanner.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        (decodedText) => {
                            this.stopScanner();
                            const match = decodedText.match(/\/checkin\/([A-Za-z0-9]{6})/);
                            const token = match ? match[1] : decodedText.trim();
                            window.location.href = '/checkin/' + encodeURIComponent(token);
                        },
                        () => {}
                    ).catch(() => {
                        this.cameraError = 'Tidak dapat mengakses kamera. Pastikan izin kamera telah diberikan atau gunakan mode Kode Token.';
                    });
                },
                stopScanner() {
                    if (this.scanner) {
                        this.scanner.stop().then(() => {
                            this.scanner.clear();
                            this.scanner = null;
                        }).catch(() => {});
                    }
                }
            };
        }
    </script>
@endpush
