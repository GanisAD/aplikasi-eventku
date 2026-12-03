<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class PanitiaController extends Controller
{
    public function index(Request $request): View
    {
        $committee = $request->user()->committee;

        $events = $committee
            ? $committee->events()
                ->orderByDesc('event_date')
                ->orderByDesc('start_time')
                ->get()
            : collect();

        $totalEvents = $events->count();
        $hadirCount = $events->where('pivot.status', 'hadir')->count();
        $izinSakitCount = $events->whereIn('pivot.status', ['izin', 'sakit'])->count();
        $attendanceRate = $totalEvents > 0
            ? (int) round(($hadirCount / $totalEvents) * 100)
            : 0;

        return view('panitia.dashboard', compact(
            'committee',
            'events',
            'totalEvents',
            'hadirCount',
            'izinSakitCount',
            'attendanceRate'
        ));
    }
}
