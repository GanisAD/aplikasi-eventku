<?php

namespace App\Http\Controllers;

use App\Models\Committee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CommitteeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $divisionFilter = (string) $request->query('division', 'all');

        $likeOperator = DB::connection()->getDriverName() === 'pgsql' ? 'ilike' : 'like';

        $query = Committee::withCount([
            'attendances as total_attendances',
            'attendances as hadir_attendances' => fn ($q) => $q->where('status', 'hadir'),
        ]);

        if ($search !== '') {
            $query->where(function ($q) use ($search, $likeOperator) {
                $q->where('name', $likeOperator, "%{$search}%")
                    ->orWhere('nrp', $likeOperator, "%{$search}%");
            });
        }

        if ($divisionFilter !== '' && $divisionFilter !== 'all') {
            $query->where('division', $divisionFilter);
        } else {
            $divisionFilter = 'all';
        }

        $committees = $query
            ->orderBy('division')
            ->orderBy('name')
            ->get()
            ->map(function (Committee $committee) {
                $committee->attendance_rate = $committee->total_attendances > 0
                    ? (int) round(($committee->hadir_attendances / $committee->total_attendances) * 100)
                    : 100;

                return $committee;
            });

        $divisions = ['Acara', 'Perlengkapan', 'PDD', 'Humas'];

        return view('committees.index', compact(
            'committees',
            'divisions',
            'search',
            'divisionFilter'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nrp' => ['required', 'string', 'max:50', 'unique:committees,nrp'],
            'name' => ['required', 'string', 'max:255'],
            'division' => ['required', 'string', 'max:100'],
            'contact' => ['nullable', 'string', 'max:100'],
        ]);

        Committee::create($validated);

        return redirect()
            ->route('committees.index')
            ->with('success', 'Anggota panitia berhasil ditambahkan.');
    }

    public function update(Request $request, Committee $committee): RedirectResponse
    {
        $validated = $request->validate([
            'nrp' => ['required', 'string', 'max:50', Rule::unique('committees', 'nrp')->ignore($committee->id)],
            'name' => ['required', 'string', 'max:255'],
            'division' => ['required', 'string', 'max:100'],
            'contact' => ['nullable', 'string', 'max:100'],
        ]);

        $committee->update($validated);

        return redirect()
            ->route('committees.index')
            ->with('success', 'Data anggota panitia berhasil diperbarui.');
    }

    public function destroy(Committee $committee): RedirectResponse
    {
        $committee->delete();

        return redirect()
            ->route('committees.index')
            ->with('success', 'Anggota panitia berhasil dihapus.');
    }
}
