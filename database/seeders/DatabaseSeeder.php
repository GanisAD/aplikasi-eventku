<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Committee;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Aulia Rahman',
            'nrp' => 'admin',
            'email' => 'admin@panitiaku.test',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        $committeesData = [
            // Acara (4)
            ['nrp' => '5025211001', 'name' => 'Nadia Putri Pratama', 'division' => 'Acara', 'contact' => '+62 812-3456-7890'],
            ['nrp' => '5025211009', 'name' => 'Dimas Arya Kusu  ma', 'division' => 'Acara', 'contact' => '+62 821-7740-3321'],
            ['nrp' => '5025211014', 'name' => 'Clarissa Maharani', 'division' => 'Acara', 'contact' => '+62 813-4421-8890'],
            ['nrp' => '5025211022', 'name' => 'Bagas Prakoso', 'division' => 'Acara', 'contact' => '+62 856-9102-3344'],

            // Perlengkapan (4)
            ['nrp' => '5025211018', 'name' => 'Rizky Aditya Mahendra', 'division' => 'Perlengkapan', 'contact' => '+62 813-9821-4410'],
            ['nrp' => '5025211054', 'name' => 'Hafiz Ramadhan', 'division' => 'Perlengkapan', 'contact' => '+62 852-1190-5432'],
            ['nrp' => '5025211033', 'name' => 'Farhan Nugroho', 'division' => 'Perlengkapan', 'contact' => '+62 812-6671-2201'],
            ['nrp' => '5025211041', 'name' => 'Yoga Pratama Putra', 'division' => 'Perlengkapan', 'contact' => '+62 858-3310-7745'],

            // PDD (4)
            ['nrp' => '5025211075', 'name' => 'Salsabila Nur Azizah', 'division' => 'PDD', 'contact' => '+62 857-2209-1184'],
            ['nrp' => '5025211063', 'name' => 'Fathiya Zahra', 'division' => 'PDD', 'contact' => '+62 819-4502-6678'],
            ['nrp' => '5025211068', 'name' => 'Reza Mahesa', 'division' => 'PDD', 'contact' => '+62 812-9012-4567'],
            ['nrp' => '5025211079', 'name' => 'Alya Khairunnisa', 'division' => 'PDD', 'contact' => '+62 815-7723-9801'],

            // Humas (4)
            ['nrp' => '5025211088', 'name' => 'Keisha Amanda Wijaya', 'division' => 'Humas', 'contact' => '+62 811-6034-9902'],
            ['nrp' => '5025211027', 'name' => 'Tiara Kusumawati', 'division' => 'Humas', 'contact' => '+62 812-8834-1209'],
            ['nrp' => '5025211092', 'name' => 'Ilham Saputra', 'division' => 'Humas', 'contact' => '+62 822-4156-7789'],
            ['nrp' => '5025211095', 'name' => 'Naufal Hakim', 'division' => 'Humas', 'contact' => '+62 813-7001-6523'],
        ];

        $committees = collect($committeesData)->map(function (array $data) {
            $user = User::create([
                'name' => $data['name'],
                'nrp' => $data['nrp'],
                'role' => 'panitia',
                'password' => Hash::make($data['nrp']),
            ]);

            return Committee::create([
                ...$data,
                'user_id' => $user->id,
            ]);
        });

        $event1 = Event::create([
            'title' => 'First Gathering Panitia Inti',
            'description' => 'Perkenalan antar divisi dan pemaparan timeline besar kepanitiaan periode 2026.',
            'location' => 'Aula Fakultas Teknik',
            'event_date' => now()->subDays(25)->toDateString(),
            'start_time' => '10:00:00',
            'status' => 'completed',
        ]);

        $event2 = Event::create([
            'title' => 'Rapat Pleno 1 - Finalisasi Konsep',
            'description' => 'Pembahasan finalisasi konsep acara, anggaran, serta kebutuhan logistik dan publikasi.',
            'location' => 'Auditorium Lt. 3, Gedung Rektorat',
            'event_date' => now()->subDays(10)->toDateString(),
            'start_time' => '14:00:00',
            'status' => 'completed',
        ]);

        $event3 = Event::create([
            'title' => 'Rapat Pleno 2 - Persiapan Acara',
            'description' => 'Evaluasi progres tiap divisi menjelang hari-H dan simulasi alur registrasi.',
            'location' => 'Auditorium Lt. 3, Gedung Rektorat',
            'event_date' => now()->addDays(3)->toDateString(),
            'start_time' => '14:00:00',
            'status' => 'upcoming',
        ]);

        $event4 = Event::create([
            'title' => 'Technical Meeting Peserta',
            'description' => 'Briefing teknis perlombaan dan tata tertib peserta bersama seluruh koordinator.',
            'location' => 'Hall Utama Student Center',
            'event_date' => now()->addDays(9)->toDateString(),
            'start_time' => '15:30:00',
            'status' => 'upcoming',
        ]);

        // Completed Event 1: All 16 committees
        $event1Statuses = [
            0 => ['hadir', null],
            1 => ['hadir', null],
            2 => ['hadir', null],
            3 => ['hadir', null],
            4 => ['hadir', null],
            5 => ['izin', 'Bentrok jadwal praktikum'],
            6 => ['hadir', null],
            7 => ['hadir', null],
            8 => ['hadir', null],
            9 => ['hadir', null],
            10 => ['hadir', null],
            11 => ['hadir', null],
            12 => ['hadir', null],
            13 => ['hadir', null],
            14 => ['sakit', 'Demam, surat keterangan menyusul'],
            15 => ['hadir', null],
        ];

        foreach ($committees as $index => $committee) {
            [$status, $notes] = $event1Statuses[$index];
            Attendance::create([
                'event_id' => $event1->id,
                'committee_id' => $committee->id,
                'status' => $status,
                'notes' => $notes,
                'checked_in_at' => $status === 'hadir' ? $event1->event_date->copy()->setTime(10, 5) : null,
            ]);
        }

        // Completed Event 2: All 16 committees
        $event2Statuses = [
            0 => ['hadir', null],
            1 => ['hadir', null],
            2 => ['hadir', null],
            3 => ['izin', 'Ada kuis mata kuliah wajib'],
            4 => ['hadir', null],
            5 => ['alpa', 'Belum ada konfirmasi'],
            6 => ['hadir', null],
            7 => ['hadir', null],
            8 => ['izin', 'Bentrok jadwal asistensi'],
            9 => ['sakit', 'Surat dokter terlampir'],
            10 => ['hadir', null],
            11 => ['hadir', null],
            12 => ['hadir', null],
            13 => ['hadir', null],
            14 => ['hadir', null],
            15 => ['hadir', null],
        ];

        foreach ($committees as $index => $committee) {
            [$status, $notes] = $event2Statuses[$index];
            Attendance::create([
                'event_id' => $event2->id,
                'committee_id' => $committee->id,
                'status' => $status,
                'notes' => $notes,
                'checked_in_at' => $status === 'hadir' ? $event2->event_date->copy()->setTime(14, 3) : null,
            ]);
        }

        // Upcoming Event 3: Assign 10 committees (leaving 6 unassigned for modal testing)
        $event3Statuses = [
            0 => ['hadir', null],
            1 => ['hadir', null],
            4 => ['hadir', null],
            5 => ['alpa', 'Belum konfirmasi kehadiran'],
            8 => ['izin', 'Izin datang terlambat 15 menit'],
            9 => ['sakit', 'Sedang kurang sehat'],
            10 => ['hadir', null],
            12 => ['hadir', null],
            13 => ['alpa', null],
            14 => ['alpa', null],
        ];

        foreach ($event3Statuses as $index => [$status, $notes]) {
            Attendance::create([
                'event_id' => $event3->id,
                'committee_id' => $committees[$index]->id,
                'status' => $status,
                'notes' => $notes,
                'checked_in_at' => $status === 'hadir' ? now() : null,
            ]);
        }

        // Upcoming Event 4: Assign 6 committees
        foreach ([0, 1, 2, 4, 8, 12] as $index) {
            Attendance::create([
                'event_id' => $event4->id,
                'committee_id' => $committees[$index]->id,
                'status' => 'alpa',
                'notes' => null,
                'checked_in_at' => null,
            ]);
        }
    }
}
