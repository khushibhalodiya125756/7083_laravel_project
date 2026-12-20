<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Volunteer;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VolunteerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_protected_routes_require_authentication(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('volunteers.index'))->assertRedirect(route('login'));
        $this->get(route('volunteers.create'))->assertRedirect(route('login'));
        $this->post(route('volunteers.store'), [])->assertRedirect(route('login'));
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@test.org',
            'password' => 'Secret@123',
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'admin@test.org',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'admin@test.org',
            'password' => 'Secret@123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($admin);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_dashboard_displays_volunteer_counts_and_recent_records(): void
    {
        $admin = User::factory()->create();

        Volunteer::factory()->count(3)->create(['status' => 'Active']);
        Volunteer::factory()->count(2)->create(['status' => 'Inactive']);
        $latest = Volunteer::factory()->create([
            'full_name' => 'Elena Showcase',
            'status' => 'Pending',
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Elena Showcase');
        $response->assertSee($latest->volunteer_code);
        $response->assertViewHas('totalVolunteers', 6);
        $response->assertViewHas('activeVolunteers', 3);
        $response->assertViewHas('inactiveVolunteers', 2);
        $response->assertViewHas('pendingVolunteers', 1);
    }

    public function test_admin_can_create_volunteer_with_auto_generated_code_and_photo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $photo = UploadedFile::fake()->image('avatar.jpg', 300, 300);

        $payload = [
            'full_name' => 'Clara Nightingale',
            'email' => 'CLARA.NIGHT@example.org',
            'phone' => '+1 (512) 555-0199',
            'gender' => 'Female',
            'date_of_birth' => '1992-05-12',
            'address' => '100 Main Street',
            'city' => 'Austin',
            'state' => 'TX',
            'postal_code' => '78701',
            'skills' => 'First Aid, Medical Support, First Aid',
            'availability' => 'Weekends',
            'joining_date' => now()->format('Y-m-d'),
            'status' => 'Active',
            'profile_photo' => $photo,
            'notes' => 'Available for weekend triage.',
        ];

        $response = $this->actingAs($admin)->post(route('volunteers.store'), $payload);

        $response->assertRedirect(route('volunteers.index'));
        $response->assertSessionHas('success');

        $volunteer = Volunteer::query()->where('email', 'clara.night@example.org')->first();
        $this->assertNotNull($volunteer);
        $this->assertMatchesRegularExpression('/^VOL-\d{4}-\d{4}$/', $volunteer->volunteer_code);
        $this->assertSame($admin->id, $volunteer->user_id);
        $this->assertSame('First Aid, Medical Support', $volunteer->skills);
        $this->assertNotNull($volunteer->profile_photo);
        Storage::disk('public')->assertExists($volunteer->profile_photo);
    }

    public function test_volunteer_validation_rejects_duplicate_email_and_invalid_inputs(): void
    {
        $admin = User::factory()->create();
        Volunteer::factory()->create(['email' => 'taken@example.org']);

        $response = $this->actingAs($admin)->post(route('volunteers.store'), [
            'full_name' => 'A',
            'email' => 'taken@example.org',
            'phone' => 'invalid-phone',
            'gender' => 'InvalidGender',
            'date_of_birth' => now()->addDay()->format('Y-m-d'),
            'address' => '',
            'city' => '',
            'state' => '',
            'postal_code' => '!!',
            'skills' => '',
            'availability' => 'Never',
            'joining_date' => '',
            'status' => 'Unknown',
            'profile_photo' => UploadedFile::fake()->create('document.pdf', 100, 'application/pdf'),
        ]);

        $response->assertSessionHasErrors([
            'full_name',
            'email',
            'phone',
            'gender',
            'date_of_birth',
            'address',
            'city',
            'state',
            'postal_code',
            'skills',
            'availability',
            'joining_date',
            'status',
            'profile_photo',
        ]);
    }

    public function test_search_and_filters_narrow_volunteer_directory(): void
    {
        $admin = User::factory()->create();

        Volunteer::factory()->create([
            'full_name' => 'Austin Active Medic',
            'email' => 'medic@austin.org',
            'phone' => '5125551111',
            'city' => 'Austin',
            'gender' => 'Female',
            'skills' => 'First Aid, Counseling',
            'status' => 'Active',
        ]);

        Volunteer::factory()->create([
            'full_name' => 'Seattle Inactive Driver',
            'email' => 'driver@seattle.org',
            'phone' => '2065552222',
            'city' => 'Seattle',
            'gender' => 'Male',
            'skills' => 'Logistics',
            'status' => 'Inactive',
        ]);

        $this->actingAs($admin)
            ->get(route('volunteers.index', ['search' => '5125551111']))
            ->assertSee('Austin Active Medic')
            ->assertDontSee('Seattle Inactive Driver');

        $this->actingAs($admin)
            ->get(route('volunteers.index', [
                'city' => 'Seattle',
                'gender' => 'Male',
                'skills' => 'Logistics',
                'status' => 'Inactive',
            ]))
            ->assertSee('Seattle Inactive Driver')
            ->assertDontSee('Austin Active Medic');
    }

    public function test_admin_can_view_update_and_delete_volunteer_with_photo_cleanup(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();

        $oldPhoto = UploadedFile::fake()->image('old.png', 200, 200)->store('volunteers', 'public');

        $volunteer = Volunteer::factory()->create([
            'full_name' => 'Initial Name',
            'email' => 'initial@example.org',
            'status' => 'Pending',
            'profile_photo' => $oldPhoto,
        ]);

        $this->actingAs($admin)
            ->get(route('volunteers.show', $volunteer))
            ->assertStatus(200)
            ->assertSee('Initial Name')
            ->assertSee($volunteer->volunteer_code);

        $this->actingAs($admin)
            ->get(route('volunteers.edit', $volunteer))
            ->assertStatus(200)
            ->assertSee('Initial Name');

        $newPhoto = UploadedFile::fake()->image('new.jpg', 200, 200);

        $updateResponse = $this->actingAs($admin)->put(route('volunteers.update', $volunteer), [
            'full_name' => 'Updated Name',
            'email' => 'initial@example.org',
            'phone' => '+1 (303) 555-8899',
            'gender' => 'Male',
            'date_of_birth' => '1990-01-15',
            'address' => '500 Blake St',
            'city' => 'Denver',
            'state' => 'CO',
            'postal_code' => '80202',
            'skills' => 'Logistics, Event Coordination',
            'availability' => 'Full-Time',
            'joining_date' => now()->format('Y-m-d'),
            'status' => 'Active',
            'profile_photo' => $newPhoto,
            'notes' => 'Promoted to active roster.',
        ]);

        $updateResponse->assertRedirect(route('volunteers.show', $volunteer));
        $volunteer->refresh();

        $this->assertSame('Updated Name', $volunteer->full_name);
        $this->assertSame('Active', $volunteer->status);
        $this->assertNotSame($oldPhoto, $volunteer->profile_photo);
        Storage::disk('public')->assertMissing($oldPhoto);
        Storage::disk('public')->assertExists($volunteer->profile_photo);

        $currentPhoto = $volunteer->profile_photo;

        $this->actingAs($admin)
            ->delete(route('volunteers.destroy', $volunteer))
            ->assertRedirect(route('volunteers.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('volunteers', ['id' => $volunteer->id]);
        Storage::disk('public')->assertMissing($currentPhoto);
    }

    public function test_database_seeder_populates_admin_and_sample_volunteers_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'khushibhalodiya01@gmail.com']);
        $this->assertSame(16, Volunteer::query()->count());
    }
}
