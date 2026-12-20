<?php

namespace Tests\Feature;

use App\Mail\ApplicationReceivedMail;
use App\Mail\EventAssignedMail;
use App\Mail\VolunteerApprovedMail;
use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerCertification;
use App\Models\VolunteerHour;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OperationsModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_export_print_badge_and_ajax_live_search(): void
    {
        $admin = User::factory()->create();

        $austin = Volunteer::factory()->create([
            'full_name' => 'Zara Nova',
            'city' => 'Austin',
            'status' => 'Active',
        ]);
        Volunteer::factory()->create([
            'full_name' => 'Other Person',
            'city' => 'Seattle',
            'status' => 'Inactive',
        ]);

        // Live AJAX search
        $ajax = $this->actingAs($admin)
            ->getJson(route('volunteers.index', ['search' => 'Zara', 'partial' => 1]));

        $ajax->assertStatus(200)
            ->assertJsonPath('total', 1);
        $this->assertStringContainsString('Zara Nova', $ajax->json('html'));

        // Filtered CSV Export
        $csv = $this->actingAs($admin)->get(route('volunteers.export', ['city' => 'Austin']));
        $csv->assertStatus(200);
        $content = $csv->streamedContent();
        $this->assertStringContainsString('Zara Nova', $content);
        $this->assertStringNotContainsString('Other Person', $content);

        // Printable Roster & Digital QR ID Badge
        $this->actingAs($admin)->get(route('volunteers.print', ['city' => 'Austin']))
            ->assertStatus(200)
            ->assertSee('Zara Nova');

        $this->actingAs($admin)->get(route('volunteers.badge', $austin))
            ->assertStatus(200)
            ->assertSee($austin->volunteer_code)
            ->assertSee('data-qr-text');
    }

    public function test_bulk_actions_and_approval_email_notifications(): void
    {
        Mail::fake();
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);

        $pending = Volunteer::factory()->create(['status' => 'Pending', 'email' => 'pending1@example.org']);
        $inactive = Volunteer::factory()->create(['status' => 'Inactive', 'email' => 'inactive1@example.org']);

        $this->actingAs($superAdmin)
            ->post(route('volunteers.bulk'), [
                'action' => 'activate',
                'volunteer_ids' => [$pending->id, $inactive->id],
            ])
            ->assertRedirect(route('volunteers.index'));

        $this->assertDatabaseHas('volunteers', ['id' => $pending->id, 'status' => 'Active']);
        $this->assertDatabaseHas('volunteers', ['id' => $inactive->id, 'status' => 'Active']);

        Mail::assertSent(VolunteerApprovedMail::class, fn ($mail) => $mail->volunteer->id === $pending->id);
        Mail::assertNotSent(VolunteerApprovedMail::class, fn ($mail) => $mail->volunteer->id === $inactive->id);

        $this->assertDatabaseHas('activity_logs', ['action' => 'bulk_action']);
    }

    public function test_public_apply_portal_creates_pending_volunteer_and_sends_email(): void
    {
        Mail::fake();

        $this->get(route('apply.create'))->assertStatus(200);

        $response = $this->post(route('apply.store'), [
            'full_name' => 'Public Applicant',
            'email' => 'applicant@example.org',
            'phone' => '+1 (512) 555-0190',
            'gender' => 'Female',
            'date_of_birth' => '1995-04-10',
            'address' => '123 Civic Way',
            'city' => 'Austin',
            'state' => 'TX',
            'postal_code' => '78701',
            'skills' => 'First Aid, Teaching & Tutoring',
            'availability' => 'Weekends',
            'notes' => 'Happy to assist on Saturdays.',
        ]);

        $response->assertRedirect(route('apply.success'));
        $this->assertDatabaseHas('volunteers', [
            'email' => 'applicant@example.org',
            'status' => 'Pending',
        ]);

        Mail::assertSent(ApplicationReceivedMail::class);
        $this->assertDatabaseHas('activity_logs', ['action' => 'applied']);
    }

    public function test_events_scheduling_smart_matching_and_conflict_guard(): void
    {
        Mail::fake();
        $admin = User::factory()->create();

        $medic = Volunteer::factory()->create([
            'full_name' => 'Medic Match',
            'city' => 'Austin',
            'skills' => 'First Aid, Medical Support',
            'status' => 'Active',
        ]);

        $this->actingAs($admin)->post(route('events.store'), [
            'title' => 'Austin Triage Clinic',
            'category' => 'Health & Medical',
            'location' => 'Main Plaza',
            'city' => 'Austin',
            'event_date' => '2026-12-28',
            'start_time' => '09:00',
            'end_time' => '13:00',
            'required_skills' => 'First Aid, Medical Support',
            'capacity' => 5,
            'status' => 'Upcoming',
        ])->assertRedirect();

        $event1 = Event::query()->where('title', 'Austin Triage Clinic')->firstOrFail();

        $suggestions = $event1->suggestMatchingVolunteers();
        $this->assertSame($medic->id, $suggestions->first()['volunteer']->id);

        $this->actingAs($admin)->post(route('events.assign', $event1), [
            'volunteer_id' => $medic->id,
            'role' => 'Medical Responder',
        ])->assertSessionHas('success');

        Mail::assertSent(EventAssignedMail::class);

        // Overlapping event conflict detection
        $event2 = Event::query()->create([
            'title' => 'Overlapping Shift',
            'category' => 'Community Outreach',
            'location' => 'North Hall',
            'city' => 'Austin',
            'event_date' => '2026-12-28',
            'start_time' => '11:00:00',
            'end_time' => '15:00:00',
            'capacity' => 10,
            'status' => 'Upcoming',
        ]);

        $this->actingAs($admin)->post(route('events.assign', $event2), [
            'volunteer_id' => $medic->id,
            'role' => 'General Volunteer',
        ])->assertSessionHas('error');

        $this->assertDatabaseMissing('event_assignments', [
            'event_id' => $event2->id,
            'volunteer_id' => $medic->id,
        ]);
    }

    public function test_hours_certifications_and_audit_log(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $volunteer = Volunteer::factory()->create();

        // Log service hours
        $this->actingAs($admin)->post(route('hours.store'), [
            'volunteer_id' => $volunteer->id,
            'log_date' => now()->format('Y-m-d'),
            'hours' => 4.5,
            'activity' => 'Food Box Packing',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('volunteer_hours', [
            'volunteer_id' => $volunteer->id,
            'activity' => 'Food Box Packing',
        ]);

        // Upload certification
        $pdf = UploadedFile::fake()->create('cert.pdf', 120, 'application/pdf');
        $this->actingAs($admin)->post(route('certifications.store'), [
            'volunteer_id' => $volunteer->id,
            'title' => 'First Aid Level 2',
            'issuer' => 'Red Cross',
            'expiry_date' => now()->addDays(15)->format('Y-m-d'),
            'document' => $pdf,
        ])->assertSessionHas('success');

        $cert = VolunteerCertification::query()->where('volunteer_id', $volunteer->id)->firstOrFail();
        $this->assertSame('Expiring Soon', $cert->compliance_status);
        Storage::disk('public')->assertExists($cert->document_path);

        // Delete certification removes file
        $path = $cert->document_path;
        $this->actingAs($admin)->delete(route('certifications.destroy', $cert));
        Storage::disk('public')->assertMissing($path);

        // Audit timeline renders
        $this->actingAs($admin)->get(route('activities.index'))
            ->assertStatus(200)
            ->assertSee('Food Box Packing');
    }

    public function test_role_permissions_for_super_admin_and_coordinator(): void
    {
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN]);
        $coordinator = User::factory()->create(['role' => User::ROLE_COORDINATOR]);
        $volunteer = Volunteer::factory()->create();

        // Coordinator cannot access admin-users or delete volunteers
        $this->actingAs($coordinator)->get(route('admin-users.index'))->assertStatus(403);
        $this->actingAs($coordinator)->delete(route('volunteers.destroy', $volunteer))->assertStatus(403);
        $this->actingAs($coordinator)->post(route('volunteers.bulk'), [
            'action' => 'delete',
            'volunteer_ids' => [$volunteer->id],
        ])->assertStatus(403);

        // Super Admin can manage admin users
        $this->actingAs($superAdmin)->get(route('admin-users.index'))->assertStatus(200);
        $this->actingAs($superAdmin)->post(route('admin-users.store'), [
            'name' => 'Second Coordinator',
            'email' => 'coord2@example.org',
            'role' => User::ROLE_COORDINATOR,
            'password' => 'Password@123',
            'password_confirmation' => 'Password@123',
        ])->assertRedirect(route('admin-users.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'coord2@example.org',
            'role' => User::ROLE_COORDINATOR,
        ]);

        $coord2 = User::query()->where('email', 'coord2@example.org')->firstOrFail();

        // Super Admin can visit show (redirects to edit), edit, update without password, and delete Coordinator
        $this->actingAs($superAdmin)->get(route('admin-users.show', $coord2))
            ->assertRedirect(route('admin-users.edit', $coord2));

        $this->actingAs($superAdmin)->get(route('admin-users.edit', $coord2))
            ->assertStatus(200);

        $this->actingAs($superAdmin)->put(route('admin-users.update', $coord2), [
            'name' => 'Updated Coordinator',
            'email' => 'coord2@example.org',
            'role' => User::ROLE_COORDINATOR,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin-users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $coord2->id,
            'name' => 'Updated Coordinator',
        ]);

        $this->actingAs($superAdmin)->delete(route('admin-users.destroy', $coord2))
            ->assertRedirect(route('admin-users.index'));

        $this->assertDatabaseMissing('users', ['id' => $coord2->id]);
    }

    public function test_full_seeder_populates_operations_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'khushibhalodiya01@gmail.com', 'role' => User::ROLE_SUPER_ADMIN]);
        $this->assertDatabaseHas('users', ['email' => 'coordinator@volunteerkeepup.com', 'role' => User::ROLE_COORDINATOR]);
        $this->assertDatabaseHas('volunteers', ['full_name' => 'Aarav Patel', 'city' => 'Ahmedabad', 'state' => 'Gujarat', 'postal_code' => '380009']);
        $this->assertDatabaseHas('events', ['title' => 'Ahmedabad Sabarmati Health & Blood Camp', 'city' => 'Ahmedabad']);
        $this->assertSame(5, Event::query()->count());
        $this->assertGreaterThan(0, VolunteerHour::query()->count());
        $this->assertGreaterThan(0, VolunteerCertification::query()->count());
        $this->assertGreaterThan(0, ActivityLog::query()->count());
    }
}
