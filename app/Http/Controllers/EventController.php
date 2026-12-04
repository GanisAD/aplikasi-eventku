<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'all');

        $query = Event::withCount([
            'committees as total_assigned',
            'committees as present_count' => fn ($q) => $q->where('attendances.status', 'hadir'),
        ]);

        if (in_array($statusFilter, ['upcoming', 'ongoing', 'completed'], true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = 'all';
        }

        $events = $query
            ->orderByDesc('event_date')
            ->orderByDesc('start_time')
            ->get();

        return view('events.index', compact('events', 'statusFilter'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'string'],
            'status' => ['nullable', 'in:upcoming,ongoing,completed'],
            'attendance_code' => ['nullable', 'string', 'max:10', 'unique:events,attendance_code'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['status'] = $validated['status'] ?? 'upcoming';
        $validated['is_active'] = $request->has('is_active')
            ? $request->boolean('is_active')
            : true;

        Event::create($validated);

        return redirect()
            ->route('events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    public function show(Event $event): View
    {
        $assignedCommittees = $event->committees()
            ->orderBy('committees.division')
            ->orderBy('committees.name')
            ->get();

        $assignedIds = $assignedCommittees->pluck('id');

        $unassignedCommittees = Committee::whereNotIn('id', $assignedIds)
            ->orderBy('division')
            ->orderBy('name')
            ->get();

        $divisions = ['Acara', 'Perlengkapan', 'PDD', 'Humas'];

        return view('events.show', compact(
            'event',
            'assignedCommittees',
            'unassignedCommittees',
            'divisions'
        ));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'start_time' => ['required', 'string'],
            'status' => ['required', 'in:upcoming,ongoing,completed'],
            'attendance_code' => [
                'nullable',
                'string',
                'max:10',
                Rule::unique('events', 'attendance_code')->ignore($event->id),
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        if ($request->has('is_active')) {
            $validated['is_active'] = $request->boolean('is_active');
        }

        $event->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Data event berhasil diperbarui.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

    public function toggleCheckin(Event $event): RedirectResponse
    {
        if (empty($event->checkin_token)) {
            $event->ensureCheckinToken();
        }

        $event->is_checkin_open = ! $event->is_checkin_open;
        $event->save();

        $message = $event->is_checkin_open
            ? 'Self check-in dibuka. Kode check-in: '.$event->attendance_code
            : 'Self check-in berhasil ditutup.';

        return redirect()
            ->route('events.show', $event)
            ->with('success', $message);
    }
}
