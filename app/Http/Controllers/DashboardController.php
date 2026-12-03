<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Committee;
use App\Models\Event;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalCommittees = Committee::count();
        $totalDivisions = Committee::distinct('division')->count('division');
        $completedEventsCount = Event::where('status', 'completed')->count();
        $upcomingEventsCount = Event::where('status', 'upcoming')->count();

        $totalAttendanceRecords = Attendance::count();
        $totalHadirRecords = Attendance::where('status', 'hadir')->count();
        $averageAttendanceRate = $totalAttendanceRecords > 0
            ? (int) round(($totalHadirRecords / $totalAttendanceRecords) * 100)
            : 0;

        $nextUpcomingEvent = Event::whereIn('status', ['upcoming', 'ongoing'])
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->first();

        $recentEvents = Event::withCount([
            'committees as total_assigned',
            'committees as hadir_count' => fn ($query) => $query->where('attendances.status', 'hadir'),
        ])
            ->orderByDesc('event_date')
            ->orderByDesc('start_time')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalCommittees',
            'totalDivisions',
            'completedEventsCount',
            'upcomingEventsCount',
            'averageAttendanceRate',
            'nextUpcomingEvent',
            'recentEvents'
        ));
    }
}
