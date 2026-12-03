<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Committee;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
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
