<?php

namespace Tests\Feature;

use App\Models\Committee;
use App\Models\Event;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceMvpTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_and_index_pages_render_successfully(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Executive Overview');
        $this->get('/dashboard')->assertOk()->assertSee('Executive Overview');
        $this->get('/events')->assertOk()->assertSee('Daftar Event');
        $this->get('/events?status=upcoming')->assertOk();
        $this->get('/events?status=completed')->assertOk();
        $this->get('/committees')->assertOk()->assertSee('Committee Members');
        $this->get('/committees?search=Nadia&division=Acara')->assertOk()->assertSee('Nadia Putri Pratama');
    }

    public function test_event_crud_and_attendance_workflow(): void
    {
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

    public function test_committee_crud_with_soft_delete(): void
    {
        $this->post('/committees', [
            'nrp' => '5025218888',
            'name' => 'Citra Lestari',
            'division' => 'Humas',
            'contact' => '+62 813-5555-6666',
        ])->assertRedirect(route('committees.index'));

        $committee = Committee::where('nrp', '5025218888')->firstOrFail();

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
}
