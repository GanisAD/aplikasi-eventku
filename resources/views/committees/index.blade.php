@extends('layouts.app')

@section('title', 'Committee Members — PanitiaKu')

@section('content')
<div x-data="{
    modalOpen: false,
    isEdit: false,
    formAction: '{{ route('committees.store') }}',
    formNrp: '',
    formName: '',
    formDivision: 'Acara',
    formContact: '',
    openCreate() {
        this.isEdit = false;
        this.formAction = '{{ route('committees.store') }}';
        this.formNrp = '';
        this.formName = '';
        this.formDivision = 'Acara';
        this.formContact = '';
        this.modalOpen = true;
    },
    openEdit(member) {
        this.isEdit = true;
        this.formAction = member.updateUrl;
        this.formNrp = member.nrp;
        this.formName = member.name;
        this.formDivision = member.division;
        this.formContact = member.contact || '';
        this.modalOpen = true;
    },
    closeModal() {
        this.modalOpen = false;
    }
}">
    <!-- Page Title -->
    <header class="flex items-center justify-between gap-4 mb-6">
        <div class="flex items-center gap-3">
            <button type="button" @click="mobileNavOpen = true" aria-label="Open navigation" class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded border border-outline-variant bg-surface-container-lowest text-on-surface-variant hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-[20px]">menu</span>
            </button>
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-3">
                    <h1 class="font-headline text-headline-lg text-on-surface">Committee Members</h1>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-secondary-container text-on-secondary-container">
                        <span class="font-label text-label-md tabular-nums">{{ $committees->count() }} {{ $committees->count() === 1 ? 'Member' : 'Members' }}</span>
                    </span>
                </div>
                <p class="font-body text-body-md text-on-surface-variant">Central roster of active student committee members across all divisions.</p>
            </div>
        </div>
    </header>

    <!-- Main White Card -->
    <section aria-label="Committee Members Directory" class="w-full bg-surface-container-lowest border border-outline-variant rounded-md shadow-sm flex flex-col overflow-hidden">
        <!-- Top Action Bar -->
        <div class="p-4 border-b border-outline-variant flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <form action="{{ route('committees.index') }}" method="GET" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                <label class="relative flex-1 max-w-sm flex items-center">
                    <span class="sr-only font-label text-label-md">Search name or NRP</span>
                    <span class="material-symbols-outlined text-[18px] text-outline absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                    <input name="search" type="search" value="{{ $search }}" placeholder="Search name or NRP..." class="w-full rounded border border-outline-variant bg-surface-container-lowest pl-9 pr-3 py-2 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary transition-colors duration-state-change">
                </label>

                <div class="flex items-center gap-2">
                    <label for="division-filter" class="sr-only font-label text-label-md">Filter by division</label>
                    <select id="division-filter" name="division" onchange="this.form.submit()" class="rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 pr-8 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary transition-colors duration-state-change">
                        <option value="all" @selected($divisionFilter === 'all')>All Divisions</option>
                        @foreach ($divisions as $division)
                            <option value="{{ $division }}" @selected($divisionFilter === $division)>{{ $division }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <div class="flex items-center shrink-0">
                <button type="button" @click="openCreate()" class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded bg-primary text-on-primary shadow-sm hover:opacity-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 transition-colors duration-state-change ease-state-change">
                    <span class="font-label text-label-lg">+ Add Member</span>
                </button>
            </div>
        </div>

        <!-- Directory Table -->
        <div class="w-full overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[840px]">
                <thead class="bg-surface-container-low border-b border-outline-variant">
                    <tr>
                        <th scope="col" class="px-5 py-3 text-left w-[15%]">
                            <span class="font-label text-label-md text-on-surface-variant">Student ID (NRP)</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left w-[27%]">
                            <span class="font-label text-label-md text-on-surface-variant">Full Name</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left w-[15%]">
                            <span class="font-label text-label-md text-on-surface-variant">Division</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left w-[19%]">
                            <span class="font-label text-label-md text-on-surface-variant">Contact (WhatsApp)</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-left w-[14%]">
                            <span class="font-label text-label-md text-on-surface-variant">Attendance Rate</span>
                        </th>
                        <th scope="col" class="px-4 py-3 text-right w-[10%]">
                            <span class="sr-only font-label text-label-md">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($committees as $committee)
                        @php
                            $divClass = match ($committee->division) {
                                'Acara' => 'bg-violet-container text-on-violet-container',
                                'PDD' => 'bg-orange-container text-on-orange-container',
                                'Perlengkapan' => 'bg-teal-container text-on-teal-container',
                                'Humas' => 'bg-sky-container text-on-sky-container',
                                default => 'bg-secondary-container text-on-secondary-container',
                            };
                            $rate = $committee->attendance_rate;
                            $rateClass = $rate >= 85
                                ? 'bg-emerald-container text-on-emerald-container'
                                : ($rate >= 75 ? 'bg-amber-container text-on-amber-container' : 'bg-rose-container text-on-rose-container');

                            $words = preg_split('/\s+/', trim($committee->name));
                            $initials = count($words) >= 2
                                ? strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1))
                                : strtoupper(substr($committee->name, 0, 2));

                            $editPayload = [
                                'updateUrl' => route('committees.update', $committee),
                                'nrp' => $committee->nrp,
                                'name' => $committee->name,
                                'division' => $committee->division,
                                'contact' => $committee->contact,
                            ];
                        @endphp
                        <tr class="hover:bg-surface-container-low transition-colors duration-state-change">
                            <td class="px-5 py-3.5">
                                <span class="font-mono text-mono-sm text-on-surface tabular-nums">{{ $committee->nrp }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 {{ $divClass }}">
                                        <span class="font-label text-label-md">{{ $initials }}</span>
                                    </div>
                                    <span class="font-title text-title-md text-on-surface">{{ $committee->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full {{ $divClass }}">
                                    <span class="font-label text-label-md">{{ $committee->division }}</span>
                                </span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="font-body text-body-md text-on-surface-variant tabular-nums">{{ $committee->contact ?: '—' }}</span>
                            </td>
                            <td class="px-4 py-3.5">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full {{ $rateClass }}">
                                    <span class="font-label text-label-md tabular-nums">{{ $rate }}%</span>
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-right">
                                <div class="inline-flex items-center justify-end gap-1">
                                    <button type="button"
                                            @click='openEdit(@json($editPayload))'
                                            aria-label="Edit {{ $committee->name }}"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded text-outline hover:text-primary hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change">
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">edit</span>
                                    </button>
                                    <form action="{{ route('committees.destroy', $committee) }}" method="POST" onsubmit="return confirm('Hapus anggota panitia {{ addslashes($committee->name) }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                aria-label="Delete {{ $committee->name }}"
                                                class="inline-flex items-center justify-center w-8 h-8 rounded text-outline hover:text-rose hover:bg-rose-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary transition-colors duration-state-change">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <span class="material-symbols-outlined text-[32px] text-outline" aria-hidden="true">person_search</span>
                                    <p class="font-title text-title-md text-on-surface">No committee members found</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">Try adjusting your search or division filter.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <!-- Add / Edit Member Modal -->
    <div x-show="modalOpen" x-cloak @keydown.escape.window="closeModal()" class="fixed inset-0 z-50 bg-on-surface/40 flex items-center justify-center p-4" role="dialog" aria-modal="true" aria-labelledby="member-modal-title">
        <div @click.outside="closeModal()" class="w-full max-w-md bg-surface-container-lowest border border-outline-variant rounded-md shadow-lg p-6 flex flex-col gap-5">
            <div class="flex items-center justify-between">
                <h2 id="member-modal-title" class="font-headline text-headline-md text-on-surface" x-text="isEdit ? 'Edit Committee Member' : 'Add Committee Member'">Add Committee Member</h2>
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
                    <span class="font-label text-label-md text-on-surface">Student ID (NRP)</span>
                    <input name="nrp" type="text" required x-model="formNrp" placeholder="e.g., 5025211099" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-mono text-mono-sm text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                </label>

                <label class="flex flex-col gap-1.5">
                    <span class="font-label text-label-md text-on-surface">Full Name</span>
                    <input name="name" type="text" required x-model="formName" placeholder="e.g., Clarissa Maharani" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                </label>

                <div class="grid grid-cols-2 gap-3">
                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">Division</span>
                        <select name="division" x-model="formDivision" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-1 focus:ring-primary">
                            @foreach ($divisions as $division)
                                <option value="{{ $division }}">{{ $division }}</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="flex flex-col gap-1.5">
                        <span class="font-label text-label-md text-on-surface">WhatsApp</span>
                        <input name="contact" type="text" x-model="formContact" placeholder="+62 812-0000-0000" class="w-full rounded border border-outline-variant bg-surface-container-lowest px-3 py-2 font-body text-body-md text-on-surface placeholder:text-outline focus:border-primary focus:ring-1 focus:ring-primary">
                    </label>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="closeModal()" class="px-4 py-2 rounded border border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low">
                        <span class="font-label text-label-lg">Cancel</span>
                    </button>
                    <button type="submit" class="px-4 py-2 rounded bg-primary text-on-primary hover:opacity-95">
                        <span class="font-label text-label-lg" x-text="isEdit ? 'Save Changes' : 'Save Member'">Save Member</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
