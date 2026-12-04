<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckinController extends Controller
{
    public function checkinByQr(Request $request, string $token): RedirectResponse
    {
        return $this->processCheckin($request, $token);
    }

    public function checkinManual(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string', 'max:10'],
        ], [
            'token.required' => 'Masukkan kode check-in terlebih dahulu.',
            'token.max' => 'Kode check-in tidak boleh lebih dari 10 karakter.',
        ]);

        return $this->processCheckin($request, $validated['token']);
    }

    private function processCheckin(Request $request, string $token): RedirectResponse
    {
        $code = Str::upper(trim($token));

        $event = Event::where('attendance_code', $code)->first()
            ?? Event::where('checkin_token', $code)->first();

        if (! $event) {
            return redirect()
                ->route('panitia.dashboard')
                ->with('checkin_error', 'Kode check-in tidak valid atau event tidak ditemukan.');
        }

        if (! $event->is_checkin_open) {
            return redirect()
                ->route('panitia.dashboard')
                ->with('checkin_error', "Sesi check-in mandiri untuk event \"{$event->title}\" sedang ditutup.");
        }

        $committee = $request->user()->committee;

        if (! $committee) {
            return redirect()
                ->route('panitia.dashboard')
                ->with('checkin_error', 'Akun Anda tidak terhubung dengan data panitia.');
        }

        $attendance = Attendance::where('event_id', $event->id)
            ->where('committee_id', $committee->id)
            ->first();

        if (! $attendance) {
            return redirect()
                ->route('panitia.dashboard')
                ->with('checkin_error', "Anda tidak terdaftar sebagai panitia pada event \"{$event->title}\".");
        }

        if ($attendance->status === 'hadir') {
            return redirect()
                ->route('panitia.dashboard')
                ->with('success', "Presensi Anda untuk event \"{$event->title}\" sudah tercatat sebelumnya.");
        }

        $attendance->update([
            'status' => 'hadir',
            'checked_in_at' => now(),
        ]);

        return redirect()
            ->route('panitia.dashboard')
            ->with('success', "Presensi berhasil dicatat untuk event \"{$event->title}\"!");
    }
}
