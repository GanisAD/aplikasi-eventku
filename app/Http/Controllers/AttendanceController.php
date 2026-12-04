<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Committee;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function showForm(): View
    {
        return view('attendance.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10'],
        ], [
            'code.required' => 'Masukkan kode attendance terlebih dahulu.',
            'code.max' => 'Kode attendance tidak boleh lebih dari 10 karakter.',
        ]);

        $code = strtoupper(trim($validated['code']));

        $event = Event::where('attendance_code', $code)
            ->where('is_active', true)
            ->first();

        if (! $event) {
            return back()
                ->withInput($request->only('code'))
                ->with('error', 'Kode attendance tidak valid atau event sedang tidak aktif.');
        }

        $alreadyAttended = Attendance::where('event_id', $event->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($alreadyAttended) {
            return back()
                ->withInput($request->only('code'))
                ->with('error', "Anda sudah tercatat hadir pada event \"{$event->title}\".");
        }

        Attendance::create([
            'event_id' => $event->id,
            'user_id' => $request->user()->id,
            'status' => 'hadir',
            'checked_in_at' => now(),
        ]);

        return back()->with('success', "Kehadiran Anda berhasil dicatat untuk event \"{$event->title}\"!");
    }

    public function assign(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'committee_ids' => ['required', 'array', 'min:1'],
            'committee_ids.*' => ['integer', 'exists:committees,id'],
        ]);

        $syncData = [];
        foreach ($validated['committee_ids'] as $committeeId) {
            $syncData[$committeeId] = ['status' => 'alpa'];
        }

        $event->committees()->syncWithoutDetaching($syncData);

        return redirect()
            ->route('events.show', $event)
            ->with('success', count($validated['committee_ids']).' anggota panitia berhasil ditugaskan ke event.');
    }

    public function bulkUpdate(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'attendances' => ['nullable', 'array'],
            'attendances.*.status' => ['required', 'in:hadir,izin,sakit,alpa'],
            'attendances.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        $entries = $validated['attendances'] ?? [];

        DB::transaction(function () use ($event, $entries) {
            $now = now();

            foreach ($entries as $committeeId => $data) {
                $status = $data['status'];
                $notes = isset($data['notes']) && trim((string) $data['notes']) !== ''
                    ? trim((string) $data['notes'])
                    : null;

                Attendance::where('event_id', $event->id)
                    ->where('committee_id', (int) $committeeId)
                    ->update([
                        'status' => $status,
                        'notes' => $notes,
                        'checked_in_at' => $status === 'hadir' ? $now : null,
                    ]);
            }
        });

        return redirect()
            ->route('events.show', $event)
            ->with('success', 'Presensi panitia berhasil disimpan.');
    }

    public function destroy(Event $event, Committee $committee): RedirectResponse
    {
        $event->committees()->detach($committee->id);

        return redirect()
            ->route('events.show', $event)
            ->with('success', $committee->name.' berhasil dihapus dari daftar presensi event.');
    }
}
