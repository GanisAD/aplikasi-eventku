@extends('layouts.app')

@section('title', 'Dashboard — PanitiaKu')

@section('content')
    <!-- Page Title -->
    <header class="flex items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            <button type="button" @click="mobileNavOpen = true" aria-label="Open navigation" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
            <div class="flex flex-col gap-1">
                <h1 class="font-headline text-headline-lg text-on-surface">Executive Overview</h1>
                <p class="font-body text-body-md text-on-surface-variant">Committee participation and meeting attendance summary for Periode 2026.</p>
            </div>
        </div>
    </header>

    <!-- Row 1: Three Top KPI Stat Cards -->
    <section aria-label="Key performance metrics" class="grid grid-cols-1 md:grid-cols-3 gap-5 items-stretch">
        <!-- KPI 1: Total Active Members -->
        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-on-surface-variant">Total Active Members</span>
                <div class="w-9 h-9 rounded bg-primary-container text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">groups</span>
                </div>
            </div>
            <div class="flex items-baseline justify-between gap-2">
                <span class="font-display text-display-md text-on-surface tabular-nums">{{ $totalCommittees }}</span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-container text-on-emerald-container">
                    <span class="font-label text-label-md">{{ $totalDivisions }} {{ $totalDivisions === 1 ? 'Division' : 'Divisions' }}</span>
                </span>
            </div>
        </article>

        <!-- KPI 2: Events Completed -->
        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-on-surface-variant">Events Completed</span>
                <div class="w-9 h-9 rounded bg-primary-container text-primary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">event_available</span>
                </div>
            </div>
            <div class="flex items-baseline justify-between gap-2">
                <span class="font-display text-display-md text-on-surface tabular-nums">{{ $completedEventsCount }}</span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container">
                    <span class="font-label text-label-md">{{ $upcomingEventsCount }} Upcoming</span>
                </span>
            </div>
        </article>

        <!-- KPI 3: Average Attendance Rate -->
        <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col justify-between gap-4">
            <div class="flex items-center justify-between gap-3">
                <span class="font-label text-label-lg text-on-surface-variant">Average Attendance Rate</span>
                <div class="w-9 h-9 rounded bg-emerald-container text-on-emerald-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">trending_up</span>
                </div>
            </div>
            <div class="flex items-baseline justify-between gap-2">
                <span class="font-display text-display-md text-on-surface tabular-nums">{{ $averageAttendanceRate }}%</span>
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full {{ $averageAttendanceRate >= 75 ? 'bg-emerald-container text-on-emerald-container' : 'bg-amber-container text-on-amber-container' }}">
                    <span class="font-label text-label-md tabular-nums">Overall Rate</span>
                </span>
            </div>
        </article>
    </section>

    <!-- Row 2: Highlighted Horizontal Banner Card for Next Upcoming Event -->
    @if ($nextUpcomingEvent)
        <article class="w-full bg-surface-container-lowest border border-primary/30 rounded-md p-6 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div class="flex flex-col gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container">
                        <span class="w-1.5 h-1.5 rounded-full bg-primary" aria-hidden="true"></span>
                        <span class="font-label text-label-md">Next Upcoming Event</span>
                    </span>
                </div>

                <h2 class="font-headline text-headline-lg text-on-surface">{{ $nextUpcomingEvent->title }}</h2>

                <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-on-surface-variant">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">calendar_today</span>
                        <span class="font-body text-body-md tabular-nums">{{ $nextUpcomingEvent->event_date->format('D, j M Y') }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">schedule</span>
                        <span class="font-body text-body-md tabular-nums">{{ \Carbon\Carbon::parse($nextUpcomingEvent->start_time)->format('H:i') }} WIB</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-primary" aria-hidden="true">location_on</span>
                        <span class="font-body text-body-md">{{ $nextUpcomingEvent->location }}</span>
                    </div>
                </div>
            </div>

            <div class="flex items-center shrink-0">
                <a href="{{ route('events.show', $nextUpcomingEvent) }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">play_arrow</span>
                    <span class="font-label text-label-lg">Start Attendance</span>
                </a>
            </div>
        </article>
    @else
        <article class="w-full bg-surface-container-lowest border border-outline-variant rounded-md p-6 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-5">
            <div class="flex flex-col gap-2">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container w-fit">
                    <span class="font-label text-label-md">No Upcoming Event</span>
                </span>
                <h2 class="font-headline text-headline-md text-on-surface">Belum ada event mendatang yang dijadwalkan</h2>
                <p class="font-body text-body-md text-on-surface-variant">Buat event baru di halaman Daftar Event untuk mulai mencatat presensi panitia.</p>
            </div>
            <div class="flex items-center shrink-0">
                <a href="{{ route('events.index') }}" class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">calendar_month</span>
                    <span class="font-label text-label-lg">Lihat Daftar Event</span>
                </a>
            </div>
        </article>
    @endif

    <!-- Row 3: Clean Recent Events Table -->
    <section aria-labelledby="recent-events-title" class="w-full bg-surface-container-lowest border border-outline-variant rounded-md shadow-sm flex flex-col overflow-hidden">
        <div class="px-5 py-4 border-b border-outline-variant flex items-center justify-between gap-4">
            <h2 id="recent-events-title" class="font-title text-title-lg text-on-surface">Recent Events</h2>
            <a href="{{ route('events.index') }}" class="font-label text-label-md text-primary hover:underline">
                <span>View all events</span>
            </a>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[640px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left w-[42%]">
                            <span class="font-label text-label-md text-on-surface-variant">Event Name</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left w-[24%]">
                            <span class="font-label text-label-md text-on-surface-variant">Date</span>
                        </th>
                        <th scope="col" class="px-5 py-3 text-left w-[34%]">
                            <span class="font-label text-label-md text-on-surface-variant">Attendance Ratio</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($recentEvents as $recentEvent)
                        @php
                            $total = $recentEvent->total_assigned;
                            $hadir = $recentEvent->hadir_count;
                            $pct = $total > 0 ? (int) round(($hadir / $total) * 100) : 0;
                            $barColor = $pct >= 80 ? 'bg-emerald' : ($pct >= 50 ? 'bg-amber' : 'bg-rose');
                        @endphp
                        <tr class="hover:bg-surface-container-low transition-colors duration-state-change">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('events.show', $recentEvent) }}" class="font-title text-title-md text-on-surface hover:text-primary transition-colors">
                                    {{ $recentEvent->title }}
                                </a>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-body text-body-md text-on-surface-variant tabular-nums">{{ $recentEvent->event_date->format('D, j M Y') }}</span>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="flex-1 h-2 rounded-full bg-surface-container-low overflow-hidden" role="progressbar" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100" aria-label="{{ $pct }}% attendance">
                                        <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="font-mono text-mono-sm text-on-surface tabular-nums shrink-0">{{ $hadir }}/{{ $total }} ({{ $pct }}%)</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-5 py-8 text-center font-body text-body-md text-on-surface-variant">
                                Belum ada data event yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
