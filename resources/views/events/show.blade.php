@extends('layouts.app')

@section('title', $event->title . ' — PanitiaKu')

@section('main-class', 'py-5 pb-12')

@php
    $initialStatuses = $assignedCommittees->mapWithKeys(fn ($c) => [$c->id => $c->pivot->status ?? 'alpa'])->toArray();
    $unassignedByDivision = $unassignedCommittees->groupBy('division')->map(fn ($items) => $items->pluck('id')->values())->toArray();
    $allUnassignedIds = $unassignedCommittees->pluck('id')->values()->toArray();
@endphp

@section('shell-x-data')
{
    search: '',
    divisionFilter: 'all',
    assignModalOpen: false,
    qrCardOpen: @js((bool) $event->is_checkin_open),
    copiedLink: false,
    statuses: @js($initialStatuses),
    selectedAssignIds: [],
    allUnassignedIds: @js($allUnassignedIds),
    unassignedByDivision: @js($unassignedByDivision),
    matchesFilter(name, nrp, division) {
        const q = this.search.trim().toLowerCase();
        const matchesQuery = !q || name.includes(q) || nrp.includes(q);
        const matchesDiv = this.divisionFilter === 'all' || division === this.divisionFilter;
        return matchesQuery && matchesDiv;
    },
    get visibleRowsCount() {
        let count = 0;
        @foreach ($assignedCommittees as $c)
            if (this.matchesFilter(@js(strtolower($c->name)), @js(strtolower($c->nrp)), @js($c->division))) count++;
        @endforeach
        return count;
    },
    get totalCount() {
        return Object.keys(this.statuses).length;
    },
    countStatus(target) {
        return Object.values(this.statuses).filter(s => s === target).length;
    },
    toggleSelectAll() {
        if (this.selectedAssignIds.length === this.allUnassignedIds.length) {
            this.selectedAssignIds = [];
        } else {
            this.selectedAssignIds = [...this.allUnassignedIds];
        }
    },
    selectDivision(division) {
        const ids = this.unassignedByDivision[division] || [];
        const allSelected = ids.length > 0 && ids.every(id => this.selectedAssignIds.includes(id));
        if (allSelected) {
            this.selectedAssignIds = this.selectedAssignIds.filter(id => !ids.includes(id));
        } else {
            const merged = new Set([...this.selectedAssignIds, ...ids]);
            this.selectedAssignIds = Array.from(merged);
        }
    },
    isDivisionSelected(division) {
        const ids = this.unassignedByDivision[division] || [];
        return ids.length > 0 && ids.every(id => this.selectedAssignIds.includes(id));
    }
}
@endsection

@section('sticky-header')
    <!-- Top Header -->
    <header class="sticky top-0 z-20 h-16 bg-surface-container-lowest border-b border-outline-variant px-6 flex items-center justify-between gap-4">
        <div class="flex items-center gap-3 min-w-0">
            <button type="button" @click="mobileNavOpen = true" aria-label="Open navigation" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant text-on-surface-variant hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ route('events.index') }}" class="hidden sm:inline font-body text-body-md text-on-surface-variant hover:text-primary transition-colors">Events</a>
                <span class="hidden sm:inline font-body text-body-md text-on-surface-variant" aria-hidden="true">/</span>
                <h1 class="font-headline text-headline-md text-on-surface truncate">{{ $event->title }}</h1>
            </div>
        </div>

        <div class="flex items-center gap-3 shrink-0">
            @php
                $headerBadgeClass = match ($event->status) {
                    'ongoing' => 'bg-emerald-container text-on-emerald-container',
                    'upcoming' => 'bg-sky-container text-on-sky-container',
                    default => 'bg-secondary-container text-on-secondary-container',
                };
                $headerDotClass = match ($event->status) {
                    'ongoing' => 'bg-emerald',
                    'upcoming' => 'bg-sky',
                    default => 'bg-secondary',
                };
                $headerStatusLabel = match ($event->status) {
                    'ongoing' => 'Live Session',
                    'upcoming' => 'Upcoming',
                    default => 'Completed',
                };
            @endphp
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full {{ $headerBadgeClass }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $headerDotClass }}" aria-hidden="true"></span>
                <span class="font-label text-label-md">{{ $headerStatusLabel }}</span>
            </span>
        </div>
    </header>
@endsection

@section('content')
    <!-- Event Summary Header Card -->
    <article class="w-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex flex-col gap-2.5">
            <div class="flex flex-wrap items-center gap-2.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container">
                    <span class="font-label text-label-md">{{ ucfirst($event->status) }}</span>
                </span>
                @if ($event->is_checkin_open)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-container text-on-emerald-container">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald" aria-hidden="true"></span>
                        <span class="font-label text-label-md">Check-In Open</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="w-1.5 h-1.5 rounded-full bg-outline" aria-hidden="true"></span>
                        <span class="font-label text-label-md">Check-In Closed</span>
                    </span>
                @endif
                <h2 class="font-headline text-headline-lg text-on-surface text-balance">{{ $event->title }}</h2>
                @if ($event->attendance_code)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full {{ $event->is_active ? 'bg-emerald-container text-on-emerald-container' : 'bg-rose-container text-on-rose-container' }}">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">key</span>
                        <span class="font-mono text-mono-sm tracking-widest">{{ $event->attendance_code }}</span>
                        <span class="font-label text-label-sm">&bull; {{ $event->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </span>
                @endif
            </div>

            @if ($event->description)
                <p class="font-body text-body-md text-on-surface-variant">{{ $event->description }}</p>
            @endif

            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-on-surface-variant">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">calendar_today</span>
                    <span class="font-body text-body-md tabular-nums">{{ $event->event_date->format('l, j M Y') }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">schedule</span>
                    <span class="font-body text-body-md tabular-nums">{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} WIB</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">location_on</span>
                    <span class="font-body text-body-md">{{ $event->location }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <form action="{{ route('events.toggle-checkin', $event) }}" method="POST">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded border transition-colors duration-state-change {{ $event->is_checkin_open ? 'border-emerald/40 bg-emerald-container text-on-emerald-container hover:opacity-90' : 'border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">qr_code_2</span>
                    <span class="font-label text-label-lg">{{ $event->is_checkin_open ? 'Close Check-In' : 'Self Check-In QR' }}</span>
                </button>
            </form>

            @if ($event->is_checkin_open && $event->attendance_code)
                <button type="button" @click="qrCardOpen = !qrCardOpen" class="inline-flex items-center justify-center gap-1.5 px-3 py-2.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low transition-colors duration-state-change" :aria-expanded="qrCardOpen.toString()">
                    <span class="material-symbols-outlined text-[18px]" x-text="qrCardOpen ? 'expand_less' : 'expand_more'" aria-hidden="true">expand_less</span>
                    <span class="font-label text-label-md">QR</span>
                </button>
            @endif

            <button type="button" @click="assignModalOpen = true" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change">
                <span class="font-label text-label-lg">+ Assign Committee</span>
            </button>
        </div>
    </article>

    @if ($event->is_checkin_open && $event->attendance_code)
        @php
            $checkinUrl = route('checkin.form', $event->attendance_code);
        @endphp
        <!-- Collapsible Self Check-In QR Card -->
        <section x-show="qrCardOpen" x-transition class="w-full bg-surface-container-lowest border border-primary/30 rounded-md p-5 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex flex-col gap-3 flex-1 min-w-0 w-full">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container">
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">qr_code_scanner</span>
                        <span class="font-label text-label-md">Self Check-In Aktif</span>
                    </span>
                    <span class="font-body text-body-sm text-on-surface-variant">Panitia dapat scan QR atau buka tautan untuk presensi mandiri.</span>
                </div>

                <div class="flex flex-wrap items-center gap-4">
                    <div class="flex flex-col gap-0.5">
                        <span class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Kode Check-In</span>
                        <span class="font-mono text-headline-lg text-primary tracking-widest select-all">{{ $event->attendance_code }}</span>
                    </div>

                    <div class="flex-1 min-w-[220px] flex flex-col gap-1">
                        <span class="font-label text-label-sm text-on-surface-variant uppercase tracking-wider">Check-In URL</span>
                        <div class="flex items-center gap-2">
                            <input type="text" readonly value="{{ $checkinUrl }}" class="w-full rounded border border-outline-variant bg-surface-container-low px-3 py-1.5 font-mono text-mono-sm text-on-surface focus:outline-none">
                            <button type="button"
                                    @click="navigator.clipboard.writeText(@js($checkinUrl)); copiedLink = true; setTimeout(() => copiedLink = false, 2000)"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-primary-container hover:text-primary hover:border-primary/40 shrink-0 transition-colors">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true" x-text="copiedLink ? 'check' : 'content_copy'">content_copy</span>
                                <span class="font-label text-label-md" x-text="copiedLink ? 'Copied!' : 'Copy'">Copy</span>
                            </button>
                            <a href="{{ $checkinUrl }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 px-3 py-1.5 rounded bg-primary-container text-primary hover:opacity-90 shrink-0 transition-opacity">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">open_in_new</span>
                                <span class="font-label text-label-md">Buka</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-col items-center gap-1.5 p-3 rounded-md bg-white border border-outline-variant shrink-0">
                <div id="event-checkin-qr" class="w-[120px] h-[120px] flex items-center justify-center"></div>
                <span class="font-mono text-label-sm text-on-surface-variant">Scan to Check-In</span>
            </div>
        </section>
    @endif

    <!-- Full-Width Attendance Sheet Card -->
    <section aria-labelledby="attendance-sheet-title" class="w-full bg-surface-container-lowest border border-outline-variant rounded-md shadow-sm flex flex-col overflow-hidden">
        <!-- Attendance Sheet Toolbar -->
        <div class="p-4 border-b border-outline-variant flex flex-col gap-3.5">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <h3 id="attendance-sheet-title" class="font-title text-title-lg text-on-surface">Attendance Sheet</h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="font-label text-label-md tabular-nums" x-text="totalCount + (totalCount === 1 ? ' Member' : ' Members')">{{ $assignedCommittees->count() }} Members</span>
                    </span>
                </div>

                <!-- Quick Stat Badges -->
                <div class="flex flex-wrap items-center gap-2" role="status" aria-live="polite">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-container text-on-emerald-container">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald" aria-hidden="true"></span>
                        <span class="font-label text-label-md tabular-nums" x-text="countStatus('hadir') + ' Hadir'">0 Hadir</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-amber-container text-on-amber-container">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber" aria-hidden="true"></span>
                        <span class="font-label text-label-md tabular-nums" x-text="countStatus('izin') + ' Izin'">0 Izin</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-container text-on-sky-container">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky" aria-hidden="true"></span>
                        <span class="font-label text-label-md tabular-nums" x-text="countStatus('sakit') + ' Sakit'">0 Sakit</span>
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-rose-container text-on-rose-container">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose" aria-hidden="true"></span>
                        <span class="font-label text-label-md tabular-nums" x-text="countStatus('alpa') + ' Alpa'">0 Alpa</span>
                    </span>
                </div>
            </div>

            <!-- Search & Division Filter Row -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <label class="relative flex-1 max-w-md flex items-center">
                    <span class="sr-only font-label text-label-md">Search committee member</span>
                    <span class="material-symbols-outlined text-[18px] text-outline absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input type="search" x-model="search" placeholder="Search name or student ID (NRP)..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-9 pr-3 py-2 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary transition-colors duration-state-change">
                </label>

                <div class="flex items-center gap-2">
                    <label for="division-filter" class="sr-only font-label text-label-md">Filter by division</label>
                    <select id="division-filter" x-model="divisionFilter" class="rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 pr-8 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary transition-colors duration-state-change">
                        <option value="all">All Divisions</option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division }}">{{ $division }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <!-- Bulk Update Form -->
        <form id="bulk-attendance-form" action="{{ route('events.attendances.bulk-update', $event) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="w-full overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[880px]">
                    <thead class="bg-surface-container-low border-b border-outline-variant">
                        <tr>
                            <th scope="col" class="px-5 py-2.5 text-left w-[24%]">
                                <span class="font-label text-label-md text-on-surface-variant">Committee Member</span>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-left w-[14%]">
                                <span class="font-label text-label-md text-on-surface-variant">Division</span>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-left w-[30%]">
                                <span class="font-label text-label-md text-on-surface-variant">Attendance Status</span>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-left w-[26%]">
                                <span class="font-label text-label-md text-on-surface-variant">Absence Notes</span>
                            </th>
                            <th scope="col" class="px-4 py-2.5 text-right w-[6%]">
                                <span class="sr-only font-label text-label-md">Remove</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant">
                        @foreach ($assignedCommittees as $committee)
                            @php
                                $divClass = match ($committee->division) {
                                    'Acara' => 'bg-violet-container text-on-violet-container',
                                    'Perlengkapan' => 'bg-teal-container text-on-teal-container',
                                    'PDD' => 'bg-orange-container text-on-orange-container',
                                    'Humas' => 'bg-sky-container text-on-sky-container',
                                    default => 'bg-secondary-container text-on-secondary-container',
                                };
                                $statusOptions = [
                                    'hadir' => ['label' => 'Hadir', 'activeClass' => 'bg-emerald text-on-emerald shadow-sm'],
                                    'izin' => ['label' => 'Izin', 'activeClass' => 'bg-amber text-on-amber shadow-sm'],
                                    'sakit' => ['label' => 'Sakit', 'activeClass' => 'bg-sky text-on-sky shadow-sm'],
                                    'alpa' => ['label' => 'Alpa', 'activeClass' => 'bg-rose text-on-rose shadow-sm'],
                                ];
                            @endphp
                            <tr x-show="matchesFilter(@js(strtolower($committee->name)), @js(strtolower($committee->nrp)), @js($committee->division))"
                                class="hover:bg-surface-container-low transition-colors duration-state-change">
                                <td class="px-5 py-3">
                                    <div class="flex flex-col">
                                        <span class="font-title text-title-md text-on-surface">{{ $committee->name }}</span>
                                        <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $committee->nrp }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full {{ $divClass }}">
                                        <span class="font-label text-label-md">{{ $committee->division }}</span>
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div role="radiogroup" aria-label="Attendance status for {{ $committee->name }}" class="inline-flex items-center gap-1 p-1 rounded-full bg-surface-container-low border border-outline-variant">
                                        @foreach ($statusOptions as $key => $opt)
                                            <label class="cursor-pointer inline-flex items-center justify-center px-2.5 py-1 rounded-full transition-colors duration-state-change"
                                                   :class="statuses[{{ $committee->id }}] === '{{ $key }}' ? '{{ $opt['activeClass'] }}' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container'">
                                                <input type="radio"
                                                       name="attendances[{{ $committee->id }}][status]"
                                                       value="{{ $key }}"
                                                       x-model="statuses[{{ $committee->id }}]"
                                                       class="sr-only">
                                                <span class="font-label text-label-md">{{ $opt['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <input type="text"
                                           name="attendances[{{ $committee->id }}][notes]"
                                           value="{{ old("attendances.{$committee->id}.notes", $committee->pivot->notes) }}"
                                           placeholder="Add absence note..."
                                           aria-label="Absence note for {{ $committee->name }}"
                                           class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-1.5 font-body text-body-sm text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary transition-colors duration-state-change">
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <button type="submit"
                                            form="detach-form-{{ $committee->id }}"
                                            onclick="return confirm('Hapus {{ addslashes($committee->name) }} dari daftar presensi event ini?')"
                                            aria-label="Remove {{ $committee->name }}"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded text-outline hover:text-rose hover:bg-rose-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($assignedCommittees->isEmpty())
                    <div class="py-12 px-6 text-center flex flex-col items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[32px] text-outline" aria-hidden="true">group_add</span>
                        <p class="font-title text-title-md text-on-surface">Belum ada panitia yang ditugaskan</p>
                        <p class="font-body text-body-sm text-on-surface-variant">Klik tombol "+ Assign Committee" untuk menambahkan anggota panitia ke event ini.</p>
                    </div>
                @else
                    <div x-show="visibleRowsCount === 0" x-cloak class="py-12 px-6 text-center flex flex-col items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[32px] text-outline" aria-hidden="true">person_search</span>
                        <p class="font-title text-title-md text-on-surface">No matching committee members</p>
                        <p class="font-body text-body-sm text-on-surface-variant">Try clearing the search query or switching the division filter.</p>
                    </div>
                @endif
            </div>
        </form>

        <!-- Detached DELETE Forms (outside bulk-attendance-form) -->
        @foreach ($assignedCommittees as $committee)
            <form id="detach-form-{{ $committee->id }}" action="{{ route('events.attendances.destroy', [$event, $committee]) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>
        @endforeach
    </section>
@endsection

@section('sticky-footer')
    <!-- Sticky Bottom Action Bar -->
    <footer class="sticky bottom-0 z-20 bg-surface-container-lowest border-t border-outline-variant px-6 py-3.5 shadow-sm">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                <span class="font-label text-label-md text-on-surface-variant">Live Summary:</span>
                <div class="flex flex-wrap items-center gap-3">
                    <span class="font-mono text-mono-sm text-on-surface tabular-nums" x-text="totalCount + ' Total'">{{ $assignedCommittees->count() }} Total</span>
                    <span class="text-outline-variant" aria-hidden="true">&bull;</span>
                    <span class="font-mono text-mono-sm text-emerald tabular-nums" x-text="countStatus('hadir') + ' Hadir'">0 Hadir</span>
                    <span class="font-mono text-mono-sm text-amber tabular-nums" x-text="countStatus('izin') + ' Izin'">0 Izin</span>
                    <span class="font-mono text-mono-sm text-sky tabular-nums" x-text="countStatus('sakit') + ' Sakit'">0 Sakit</span>
                    <span class="font-mono text-mono-sm text-rose tabular-nums" x-text="countStatus('alpa') + ' Alpa'">0 Alpa</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <button type="submit" form="bulk-attendance-form" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 active:scale-[0.99] transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
                    <span class="font-label text-label-lg">Save Attendance</span>
                </button>
            </div>
        </div>
    </footer>
@endsection

@section('modals')
    <!-- Assign Committee Modal -->
    <div x-show="assignModalOpen" x-cloak @keydown.escape.window="assignModalOpen = false" class="fixed inset-0 z-50 bg-on-surface/40 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="assign-modal-title">
        <div @click.outside="assignModalOpen = false" class="w-full max-w-lg bg-surface-container-lowest border border-outline-variant rounded-md shadow-lg p-6 flex flex-col gap-5 max-h-[85vh]">
            <div class="flex items-center justify-between">
                <div>
                    <h3 id="assign-modal-title" class="font-headline text-headline-md text-on-surface">Assign Committee Members</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">Pilih anggota panitia yang akan ditugaskan pada event ini.</p>
                </div>
                <button type="button" @click="assignModalOpen = false" aria-label="Close modal" class="inline-flex items-center justify-center w-8 h-8 rounded text-outline hover:bg-surface-container-low hover:text-on-surface">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            @if ($unassignedCommittees->isEmpty())
                <div class="py-8 text-center flex flex-col items-center gap-2">
                    <span class="material-symbols-outlined text-[32px] text-emerald" aria-hidden="true">task_alt</span>
                    <p class="font-title text-title-md text-on-surface">Semua anggota panitia sudah ditugaskan</p>
                    <p class="font-body text-body-sm text-on-surface-variant">Tidak ada anggota panitia yang tersisa untuk ditambahkan.</p>
                </div>
                <div class="flex justify-end">
                    <button type="button" @click="assignModalOpen = false" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low">
                        <span class="font-label text-label-lg">Tutup</span>
                    </button>
                </div>
            @else
                <form action="{{ route('events.attendances.assign', $event) }}" method="POST" class="flex flex-col gap-4 overflow-hidden">
                    @csrf

                    <!-- Quick Check Helpers: Select All & Select by Division -->
                    <div class="flex flex-wrap items-center gap-2 pb-2 border-b border-outline-variant">
                        <button type="button" @click="toggleSelectAll()"
                                class="px-2.5 py-1 rounded-full border text-label-md font-label transition-colors"
                                :class="selectedAssignIds.length === allUnassignedIds.length ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-low text-on-surface border-outline-variant hover:bg-surface-container'">
                            <span x-text="selectedAssignIds.length === allUnassignedIds.length ? 'Unselect All' : 'Select All'">Select All</span>
                        </button>

                        @foreach ($divisions as $division)
                            @if (!empty($unassignedByDivision[$division]))
                                <button type="button" @click="selectDivision('{{ $division }}')"
                                        class="px-2.5 py-1 rounded-full border text-label-md font-label transition-colors"
                                        :class="isDivisionSelected('{{ $division }}') ? 'bg-primary-container text-primary border-primary/40' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container-low'">
                                    + {{ $division }}
                                </button>
                            @endif
                        @endforeach
                    </div>

                    <!-- Scrollable Checkbox List -->
                    <div class="overflow-y-auto max-h-72 divide-y divide-outline-variant border border-outline-variant rounded">
                        @foreach ($unassignedCommittees as $committee)
                            @php
                                $divClass = match ($committee->division) {
                                    'Acara' => 'bg-violet-container text-on-violet-container',
                                    'Perlengkapan' => 'bg-teal-container text-on-teal-container',
                                    'PDD' => 'bg-orange-container text-on-orange-container',
                                    'Humas' => 'bg-sky-container text-on-sky-container',
                                    default => 'bg-secondary-container text-on-secondary-container',
                                };
                            @endphp
                            <label class="flex items-center justify-between gap-3 px-3.5 py-2.5 cursor-pointer hover:bg-surface-container-low transition-colors">
                                <div class="flex items-center gap-3 min-w-0">
                                    <input type="checkbox"
                                           name="committee_ids[]"
                                           value="{{ $committee->id }}"
                                           x-model.number="selectedAssignIds"
                                           class="rounded border-outline text-primary focus:ring-primary">
                                    <div class="flex flex-col min-w-0">
                                        <span class="font-title text-title-md text-on-surface truncate">{{ $committee->name }}</span>
                                        <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $committee->nrp }}</span>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full shrink-0 {{ $divClass }}">
                                    <span class="font-label text-label-sm">{{ $committee->division }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>

                    <div class="flex items-center justify-between gap-2 pt-2">
                        <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums" x-text="selectedAssignIds.length + ' selected'">0 selected</span>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="assignModalOpen = false" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low">
                                <span class="font-label text-label-lg">Cancel</span>
                            </button>
                            <button type="submit" :disabled="selectedAssignIds.length === 0" class="px-4 py-2 rounded bg-primary text-on-primary hover:opacity-95 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span class="font-label text-label-lg">Assign Selected</span>
                            </button>
                        </div>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection

@if ($event->is_checkin_open && $event->attendance_code)
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const container = document.getElementById('event-checkin-qr');
                if (container && typeof QRCode !== 'undefined') {
                    new QRCode(container, {
                        text: @js(route('checkin.form', $event->attendance_code)),
                        width: 120,
                        height: 120,
                        colorDark: '#0F172A',
                        colorLight: '#FFFFFF',
                        correctLevel: QRCode.CorrectLevel.M
                    });
                }
            });
        </script>
    @endpush
@endif
