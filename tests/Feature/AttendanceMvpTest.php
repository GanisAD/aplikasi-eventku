<?php

namespace Tests\Feature;

use App\Models\Committee;
use App\Models\Event;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AttendanceMvpTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::create([
            'name' => 'Admin Test',
            'nrp' => 'admin',
            'email' => 'admin@test.local',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);
    }

    public function test_login_redirects_by_role_and_panitia_cannot_access_admin_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Guest redirected to login
        $this->get('/')->assertRedirect('/login');
        $this->get('/my-attendance')->assertRedirect('/login');

        // Panitia login
        $this->post('/login', [
            'nrp' => '5025211001',
            'password' => '5025211001',
        ])->assertRedirect(route('panitia.dashboard'));

        $this->get('/my-attendance')->assertOk()->assertSee('Nadia Putri Pratama');
        $this->get('/dashboard')->assertForbidden();
        $this->get('/events')->assertForbidden();
        $this->get('/committees')->assertForbidden();

        // Logout
        $this->post('/logout')->assertRedirect(route('login'));

        // Admin login
        $this->post('/login', [
            'nrp' => 'admin',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get('/')->assertOk()->assertSee('Executive Overview');
        $this->get('/dashboard')->assertOk()->assertSee('Executive Overview');
        $this->get('/events')->assertOk()->assertSee('Daftar Event');
        $this->get('/committees')->assertOk()->assertSee('Committee Members');
        $this->get('/committees?search=Nadia&division=Acara')->assertOk()->assertSee('Nadia Putri Pratama');
    }

    public function test_event_crud_and_attendance_workflow(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $committeeA = Committee::create([
            'nrp' => '5025219001',
            'name' => 'Andi Wijaya',
            'division' => 'Acara',
            'contact' => '+62 812-1111-2222',
        ]);

        $committeeB = Committee::create([
            'nrp' => '5025219002',
            'name' => 'Budi Santoso',
            'division' => 'PDD',
            'contact' => '+62 812-3333-4444',
        ]);

        // Create event
        $this->post('/events', [
            'title' => 'Rapat Koordinasi Test',
            'description' => 'Deskripsi rapat',
            'location' => 'Ruang Sidang 1',
            'event_date' => '2026-12-15',
            'start_time' => '15:00',
        ])->assertRedirect(route('events.index'));

        $event = Event::where('title', 'Rapat Koordinasi Test')->firstOrFail();

        // Update event
        $this->put("/events/{$event->id}", [
            'title' => 'Rapat Koordinasi Updated',
            'description' => 'Updated',
            'location' => 'Ruang Sidang 2',
            'event_date' => '2026-12-16',
            'start_time' => '16:00',
            'status' => 'ongoing',
        ])->assertRedirect();

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Rapat Koordinasi Updated',
            'status' => 'ongoing',
        ]);

        // Show event page
        $this->get("/events/{$event->id}")->assertOk()->assertSee('Rapat Koordinasi Updated');

        // Assign committees
        $this->post("/events/{$event->id}/attendances/assign", [
            'committee_ids' => [$committeeA->id, $committeeB->id],
        ])->assertRedirect(route('events.show', $event));

        $this->assertDatabaseHas('attendances', [
            'event_id' => $event->id,
            'committee_id' => $committeeA->id,
            'status' => 'alpa',
        ]);

        // Bulk update attendance
        $this->put("/events/{$event->id}/attendances/bulk-update", [
            'attendances' => [
                $committeeA->id => ['status' => 'hadir', 'notes' => 'Tepat waktu'],
                $committeeB->id => ['status' => 'izin', 'notes' => 'Praktikum'],
            ],
        ])->assertRedirect(route('events.show', $event));

        $pivotA = $event->committees()->where('committees.id', $committeeA->id)->first()->pivot;
        $pivotB = $event->committees()->where('committees.id', $committeeB->id)->first()->pivot;

        $this->assertSame('hadir', $pivotA->status);
        $this->assertNotNull($pivotA->checked_in_at);
        $this->assertSame('izin', $pivotB->status);
        $this->assertNull($pivotB->checked_in_at);

        // Detach committee
        $this->delete("/events/{$event->id}/attendances/{$committeeB->id}")
            ->assertRedirect(route('events.show', $event));

        $this->assertDatabaseMissing('attendances', [
            'event_id' => $event->id,
            'committee_id' => $committeeB->id,
        ]);

        // Delete event
        $this->delete("/events/{$event->id}")->assertRedirect(route('events.index'));
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    public function test_committee_crud_auto_creates_user_and_soft_deletes(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $this->post('/committees', [
            'nrp' => '5025218888',
            'name' => 'Citra Lestari',
            'division' => 'Humas',
            'contact' => '+62 813-5555-6666',
        ])->assertRedirect(route('committees.index'));

        $committee = Committee::where('nrp', '5025218888')->firstOrFail();
        $this->assertNotNull($committee->user_id);

        $user = User::findOrFail($committee->user_id);
        $this->assertSame('5025218888', $user->nrp);
        $this->assertSame('panitia', $user->role);
        $this->assertTrue(Hash::check('5025218888', $user->password));

        $this->put("/committees/{$committee->id}", [
            'nrp' => '5025218888',
            'name' => 'Citra Lestari Putri',
            'division' => 'Acara',
            'contact' => '+62 813-5555-7777',
        ])->assertRedirect(route('committees.index'));

        $this->assertDatabaseHas('committees', [
            'id' => $committee->id,
            'name' => 'Citra Lestari Putri',
            'division' => 'Acara',
        ]);

        $this->delete("/committees/{$committee->id}")->assertRedirect(route('committees.index'));
        $this->assertSoftDeleted('committees', ['id' => $committee->id]);
    }

    public function test_authenticated_self_checkin_by_qr_and_manual_token(): void
    {
        $admin = $this->createAdmin();

        $userAssigned = User::create([
            'name' => 'Dina Marlina',
            'nrp' => '5025217001',
            'role' => 'panitia',
            'password' => Hash::make('5025217001'),
        ]);
        $assigned = Committee::create([
            'user_id' => $userAssigned->id,
            'nrp' => '5025217001',
            'name' => 'Dina Marlina',
            'division' => 'Acara',
            'contact' => '+62 812-0000-0001',
        ]);

        $userUnassigned = User::create([
            'name' => 'Eko Prasetyo',
            'nrp' => '5025217002',
            'role' => 'panitia',
            'password' => Hash::make('5025217002'),
        ]);
        Committee::create([
            'user_id' => $userUnassigned->id,
            'nrp' => '5025217002',
            'name' => 'Eko Prasetyo',
            'division' => 'Humas',
            'contact' => '+62 812-0000-0002',
        ]);

        $event = Event::create([
            'title' => 'Rapat Evaluasi QR',
            'location' => 'Aula Utama',
            'event_date' => '2026-12-20',
            'start_time' => '13:00:00',
            'status' => 'upcoming',
        ]);

        $event->committees()->attach($assigned->id, ['status' => 'alpa']);

        // Admin toggles check-in open
        $this->actingAs($admin)
            ->post("/events/{$event->id}/toggle-checkin")
            ->assertRedirect(route('events.show', $event));

        $event->refresh();
        $this->assertTrue($event->is_checkin_open);
        $this->assertSame(6, strlen($event->checkin_token));

        // Guest scanning QR is redirected to login
        auth()->logout();
        $this->get("/checkin/{$event->checkin_token}")->assertRedirect('/login');

        // Unassigned panitia cannot check in
        $this->actingAs($userUnassigned)
            ->get("/checkin/{$event->checkin_token}")
            ->assertRedirect(route('panitia.dashboard'))
            ->assertSessionHas('checkin_error');

        // Assigned panitia scans QR -> marked hadir
        $this->actingAs($userAssigned)
            ->get("/checkin/{$event->checkin_token}")
            ->assertRedirect(route('panitia.dashboard'))
            ->assertSessionHas('success');

        $pivot = $event->committees()->where('committees.id', $assigned->id)->first()->pivot;
        $this->assertSame('hadir', $pivot->status);
        $this->assertNotNull($pivot->checked_in_at);

        // Admin closes check-in -> manual token check-in blocked
        $this->actingAs($admin)
            ->post("/events/{$event->id}/toggle-checkin")
            ->assertRedirect(route('events.show', $event));

        $this->actingAs($userAssigned)
            ->post('/my-attendance/checkin', ['token' => $event->checkin_token])
            ->assertRedirect(route('panitia.dashboard'))
            ->assertSessionHas('checkin_error');
    }
}
