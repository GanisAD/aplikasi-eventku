@extends('layouts.app')

@section('title', 'Daftar Event — PanitiaKu')

@section('content')
<div x-data="{
    modalOpen: false,
    isEdit: false,
    formAction: '{{ route('events.store') }}',
    formTitle: '',
    formDate: '',
    formTime: '',
    formLocation: '',
    formStatus: 'upcoming',
    formDescription: '',
    formCode: '',
    formActive: true,
    openCreate() {
        this.isEdit = false;
        this.formAction = '{{ route('events.store') }}';
        this.formTitle = '';
        this.formDate = '';
        this.formTime = '';
        this.formLocation = '';
        this.formStatus = 'upcoming';
        this.formDescription = '';
        this.formCode = '';
        this.formActive = true;
        this.modalOpen = true;
    },
    openEdit(ev) {
        this.isEdit = true;
        this.formAction = ev.updateUrl;
        this.formTitle = ev.title;
        this.formDate = ev.event_date;
        this.formTime = ev.start_time;
        this.formLocation = ev.location;
        this.formStatus = ev.status;
        this.formDescription = ev.description || '';
        this.formCode = ev.attendance_code || '';
        this.formActive = ev.is_active;
        this.modalOpen = true;
    },
    closeModal() {
        this.modalOpen = false;
    }
}">
    <!-- Top Page Header: Title, Filter Tabs, + Create Event -->
    <header class="flex flex-col gap-5 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <button type="button" @click="mobileNavOpen = true" aria-label="Open navigation" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low">
                    <span class="material-symbols-outlined text-[20px]">menu</span>
                </button>
                <div class="flex flex-col gap-1">
                    <h1 class="font-headline text-headline-lg text-on-surface">Daftar Event</h1>
                    <p class="font-body text-body-md text-on-surface-variant">Manage scheduled committee meetings, briefings, and attendance sheets.</p>
                </div>
            </div>

            <div class="flex items-center shrink-0">
                <button type="button" @click="openCreate()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change">
                    <span class="font-label text-label-lg">+ Create Event</span>
                </button>
            </div>
        </div>

        <!-- Filter Tabs -->
        <div class="flex items-center justify-between border-b border-outline-variant pb-3">
            <div role="tablist" aria-label="Filter events by status" class="inline-flex items-center gap-1 p-1 rounded bg-surface-container-low border border-outline-variant">
                <a href="{{ route('events.index') }}" role="tab" aria-selected="{{ $statusFilter === 'all' ? 'true' : 'false' }}"
                   class="px-3.5 py-1.5 rounded transition-colors duration-state-change {{ $statusFilter === 'all' ? 'bg-surface-container-lowest text-on-surface shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                    <span class="{{ $statusFilter === 'all' ? 'font-title text-title-md' : 'font-label text-label-lg' }}">All</span>
                </a>
                <a href="{{ route('events.index', ['status' => 'upcoming']) }}" role="tab" aria-selected="{{ $statusFilter === 'upcoming' ? 'true' : 'false' }}"
                   class="px-3.5 py-1.5 rounded transition-colors duration-state-change {{ $statusFilter === 'upcoming' ? 'bg-surface-container-lowest text-on-surface shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                    <span class="{{ $statusFilter === 'upcoming' ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Upcoming</span>
                </a>
                <a href="{{ route('events.index', ['status' => 'completed']) }}" role="tab" aria-selected="{{ $statusFilter === 'completed' ? 'true' : 'false' }}"
                   class="px-3.5 py-1.5 rounded transition-colors duration-state-change {{ $statusFilter === 'completed' ? 'bg-surface-container-lowest text-on-surface shadow-sm' : 'text-on-surface-variant hover:text-on-surface' }}">
                    <span class="{{ $statusFilter === 'completed' ? 'font-title text-title-md' : 'font-label text-label-lg' }}">Completed</span>
                </a>
            </div>

            <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
                {{ $events->count() }} {{ $events->count() === 1 ? 'Event' : 'Events' }}
            </span>
        </div>
    </header>

    <!-- 3-Column Responsive Event Card Grid -->
    <section aria-label="Event cards" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5 items-stretch">
        @forelse ($events as $event)
            @php
                $badgeClass = match ($event->status) {
                    'upcoming' => 'bg-sky-container text-on-sky-container',
                    'ongoing' => 'bg-emerald-container text-on-emerald-container',
                    default => 'bg-secondary-container text-on-secondary-container',
                };
                $statusLabel = ucfirst($event->status);
                $editPayload = [
                    'updateUrl' => route('events.update', $event),
                    'title' => $event->title,
                    'event_date' => $event->event_date->format('Y-m-d'),
                    'start_time' => \Carbon\Carbon::parse($event->start_time)->format('H:i'),
                    'location' => $event->location,
                    'status' => $event->status,
                    'description' => $event->description,
                    'attendance_code' => $event->attendance_code,
                    'is_active' => (bool) $event->is_active,
                ];
            @endphp
            <article class="h-full bg-surface-container-lowest border border-outline-variant rounded-md p-5 shadow-sm flex flex-col justify-between gap-5 hover:border-primary/40 transition-colors duration-state-change">
                <div class="flex flex-col gap-3.5">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1">
                            <button type="button"
                                    @click='openEdit(@json($editPayload))'
                                    aria-label="Edit {{ $event->title }}"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded text-outline hover:text-primary hover:bg-primary-container transition-colors duration-state-change">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                            </button>
                            <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus event {{ addslashes($event->title) }}? Semua data presensi event ini juga akan terhapus.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        aria-label="Delete {{ $event->title }}"
                                        class="inline-flex items-center justify-center w-7 h-7 rounded text-outline hover:text-rose hover:bg-rose-container transition-colors duration-state-change">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                                </button>
                            </form>
                        </div>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full shrink-0 {{ $badgeClass }}">
                            <span class="font-label text-label-md">{{ $statusLabel }}</span>
                        </span>
                    </div>

                    <h2 class="font-headline text-title-lg text-on-surface leading-snug text-balance">{{ $event->title }}</h2>

                    <div class="flex flex-col gap-2 text-on-surface-variant">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[17px] text-primary shrink-0" aria-hidden="true">calendar_today</span>
                            <span class="font-body text-body-md tabular-nums">{{ $event->event_date->format('D, j M Y') }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[17px] text-primary shrink-0" aria-hidden="true">schedule</span>
                            <span class="font-body text-body-md tabular-nums">{{ \Carbon\Carbon::parse($event->start_time)->format('H:i') }} WIB</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-[17px] text-primary shrink-0" aria-hidden="true">location_on</span>
                            <span class="font-body text-body-md">{{ $event->location }}</span>
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <span class="material-symbols-outlined text-[17px] text-emerald shrink-0" aria-hidden="true">how_to_reg</span>
                            <span class="font-mono text-mono-sm text-on-surface tabular-nums">{{ $event->present_count }} / {{ $event->total_assigned }} Present</span>
                        </div>
                    </div>
                </div>

                <div class="pt-1 border-t border-outline-variant">
                    <a href="{{ route('events.show', $event) }}" class="mt-3 w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-primary-container hover:text-primary hover:border-primary/40 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change">
                        <span class="font-label text-label-lg">Manage Attendance</span>
                    </a>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-surface-container-lowest border border-outline-variant rounded-md py-12 px-6 text-center flex flex-col items-center justify-center gap-2">
                <span class="material-symbols-outlined text-[36px] text-outline" aria-hidden="true">event_busy</span>
                <p class="font-title text-title-md text-on-surface">Belum ada event untuk filter ini</p>
                <p class="font-body text-body-sm text-on-surface-variant">Klik tombol "+ Create Event" untuk menambahkan agenda baru.</p>
            </div>
        @endforelse
    </section>

    <!-- Create / Edit Event Modal -->
    <div x-show="modalOpen" x-cloak @keydown.escape.window="closeModal()" class="fixed inset-0 z-50 bg-on-surface/40 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="create-modal-title">
        <div @click.outside="closeModal()" class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-md shadow-lg p-6 flex flex-col gap-5">
            <div class="flex items-center justify-between">
                <h2 id="create-modal-title" class="font-headline text-headline-md text-on-surface" x-text="isEdit ? 'Edit Event' : 'Create New Event'">Create New Event</h2>
                <button type="button" @click="closeModal()" aria-label="Close modal" class="inline-flex items-center justify-center w-8 h-8 rounded text-outline hover:bg-surface-container-low hover:text-on-surface">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <form :action="formAction" method="POST" class="flex flex-col gap-4">
                @csrf
                <template x-if="isEdit">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Event Title</span>
                    <input name="title" type="text" required x-model="formTitle" placeholder="e.g., Technical Meeting Peserta" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                </label>

                <div class="grid grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Date</span>
                        <input name="event_date" type="date" required x-model="formDate" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Start Time</span>
                        <input name="start_time" type="time" required x-model="formTime" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                    </label>
                </div>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Room Location</span>
                    <input name="location" type="text" required x-model="formLocation" placeholder="e.g., Ruang Sidang 2, Lt. 2" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                </label>

                <div class="grid grid-cols-2 gap-3 items-end">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Attendance Code</span>
                        <input name="attendance_code" type="text" maxlength="10" x-model="formCode" placeholder="Auto-generate" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-mono text-body-md uppercase tracking-widest text-on-surface placeholder:tracking-normal placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                    </label>

                    <label class="flex items-center gap-2 px-3 py-2 rounded border border-outline-variant bg-surface-container-lowest cursor-pointer">
                        <input type="hidden" name="is_active" :value="formActive ? 1 : 0">
                        <input type="checkbox" value="1" x-model="formActive" class="rounded border-outline text-primary focus:ring-primary">
                        <span class="font-label text-label-md text-on-surface">Event Aktif</span>
                    </label>
                </div>
                <p class="-mt-2 font-body text-body-sm text-on-surface-variant">Kosongkan kode untuk membuat kode attendance otomatis.</p>

                <template x-if="isEdit">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Status</span>
                        <select name="status" x-model="formStatus" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                            <option value="upcoming">Upcoming</option>
                            <option value="ongoing">Ongoing</option>
                            <option value="completed">Completed</option>
                        </select>
                    </label>
                </template>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Description (Optional)</span>
                    <textarea name="description" rows="2" x-model="formDescription" placeholder="Catatan singkat mengenai agenda event..." class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary"></textarea>
                </label>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="closeModal()" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low">
                        <span class="font-label text-label-lg">Cancel</span>
                    </button>
                    <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary hover:opacity-95">
                        <span class="font-label text-label-lg" x-text="isEdit ? 'Save Changes' : 'Create Event'">Create Event</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
