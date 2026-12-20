<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Event;
use App\Models\EventAssignment;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerCertification;
use App\Models\VolunteerHour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class OperationsSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = User::query()->where('email', 'khushibhalodiya01@gmail.com')->first()
            ?? User::query()->first();

        User::query()->updateOrCreate(
            ['email' => 'coordinator@volunteerkeepup.com'],
            [
                'name' => 'Rohan Kulkarni (Coordinator)',
                'role' => User::ROLE_COORDINATOR,
                'password' => Hash::make('Coord@12345'),
                'email_verified_at' => now(),
            ]
        );

        $eventsData = [
            [
                'title' => 'Ahmedabad Sabarmati Health & Blood Camp',
                'category' => 'Health & Medical',
                'description' => 'Preventive health check-up, ORS hydration desks, and blood donor registration.',
                'location' => 'Sabarmati Riverfront Event Centre',
                'city' => 'Ahmedabad',
                'event_date' => now()->addDays(5)->format('Y-m-d'),
                'start_time' => '09:00:00',
                'end_time' => '14:00:00',
                'required_skills' => 'First Aid, Medical Support, Community Outreach',
                'capacity' => 15,
                'status' => 'Upcoming',
            ],
            [
                'title' => 'Mumbai Annakshetra Ration Distribution',
                'category' => 'Food & Shelter',
                'description' => 'Sort and dispatch dry ration kits across Dadar and Dharavi community centres.',
                'location' => 'Dadar West Civic Warehouse',
                'city' => 'Mumbai',
                'event_date' => now()->addDays(9)->format('Y-m-d'),
                'start_time' => '08:30:00',
                'end_time' => '13:00:00',
                'required_skills' => 'Logistics, Food Distribution, Disaster Relief',
                'capacity' => 20,
                'status' => 'Upcoming',
            ],
            [
                'title' => 'Bengaluru Youth Digital Saksharta Lab',
                'category' => 'Education & Youth',
                'description' => 'Hands-on weekend digital literacy, UPI safety, and STEM mentoring workshop.',
                'location' => 'Indiranagar Civic Community Hall',
                'city' => 'Bengaluru',
                'event_date' => now()->format('Y-m-d'),
                'start_time' => '10:00:00',
                'end_time' => '15:00:00',
                'required_skills' => 'Teaching & Tutoring, IT & Digital Support, Translation',
                'capacity' => 12,
                'status' => 'Ongoing',
            ],
            [
                'title' => 'Jaipur Heritage Charity & CSR Gala',
                'category' => 'Fundraising',
                'description' => 'Donor hospitality, artisan stall coordination, and multilingual guest support.',
                'location' => 'Birla Auditorium Annex',
                'city' => 'Jaipur',
                'event_date' => now()->addDays(16)->format('Y-m-d'),
                'start_time' => '17:00:00',
                'end_time' => '21:30:00',
                'required_skills' => 'Event Coordination, Fundraising, Community Outreach',
                'capacity' => 18,
                'status' => 'Upcoming',
            ],
            [
                'title' => 'New Delhi Winter Rain Basera Seva',
                'category' => 'Disaster Relief',
                'description' => 'Blanket distribution, warm meal counters, and evening medical triage desk.',
                'location' => 'Connaught Place Relief Desk',
                'city' => 'New Delhi',
                'event_date' => now()->subDays(10)->format('Y-m-d'),
                'start_time' => '08:00:00',
                'end_time' => '14:00:00',
                'required_skills' => 'Disaster Relief, First Aid, Medical Support',
                'capacity' => 16,
                'status' => 'Completed',
            ],
        ];

        $events = collect();
        foreach ($eventsData as $item) {
            $event = Event::query()->firstOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['user_id' => $superAdmin?->id])
            );
            $events->push($event);
        }

        $volunteers = Volunteer::query()->orderBy('id')->get();

        if ($volunteers->isNotEmpty() && EventAssignment::query()->count() === 0) {
            $activeVolunteers = $volunteers->where('status', 'Active')->values();
            foreach ($events as $index => $event) {
                $slice = $activeVolunteers->slice(($index * 2) % max(1, $activeVolunteers->count()), 3);
                foreach ($slice as $slotIndex => $volunteer) {
                    EventAssignment::query()->firstOrCreate(
                        ['event_id' => $event->id, 'volunteer_id' => $volunteer->id],
                        [
                            'user_id' => $superAdmin?->id,
                            'role' => $slotIndex === 0 ? 'Team Lead' : 'General Volunteer',
                            'status' => $event->status === 'Completed' ? 'Completed' : 'Confirmed',
                            'notes' => 'Assigned for Indian civic operations drive.',
                        ]
                    );
                }
            }
        }

        if ($volunteers->isNotEmpty() && VolunteerHour::query()->count() === 0) {
            $completedEvent = $events->firstWhere('status', 'Completed');
            $ongoingEvent = $events->firstWhere('status', 'Ongoing');

            $hourSamples = [
                ['index' => 0, 'event_id' => $ongoingEvent?->id, 'days_ago' => 3, 'hours' => 5.5, 'activity' => 'Sabarmati Health Desk & Registration'],
                ['index' => 1, 'event_id' => $completedEvent?->id, 'days_ago' => 10, 'hours' => 6.0, 'activity' => 'Ration Kit Packing & Dispatch'],
                ['index' => 2, 'event_id' => $ongoingEvent?->id, 'days_ago' => 2, 'hours' => 4.5, 'activity' => 'Digital Saksharta & STEM Lab'],
                ['index' => 3, 'event_id' => $completedEvent?->id, 'days_ago' => 10, 'hours' => 6.5, 'activity' => 'Rain Basera Medical Check-up'],
                ['index' => 4, 'event_id' => null, 'days_ago' => 7, 'hours' => 4.0, 'activity' => 'CSR Donor Outreach Drive'],
                ['index' => 6, 'event_id' => null, 'days_ago' => 1, 'hours' => 3.5, 'activity' => 'UPI Safety & Senior Digital Lab'],
                ['index' => 9, 'event_id' => null, 'days_ago' => 5, 'hours' => 5.0, 'activity' => 'Multilingual Camp Interpretation'],
                ['index' => 12, 'event_id' => null, 'days_ago' => 4, 'hours' => 4.0, 'activity' => 'QR Check-In Desk Setup'],
            ];

            foreach ($hourSamples as $sample) {
                $volunteer = $volunteers->get($sample['index']);
                if (! $volunteer) {
                    continue;
                }

                VolunteerHour::query()->create([
                    'volunteer_id' => $volunteer->id,
                    'event_id' => $sample['event_id'],
                    'user_id' => $superAdmin?->id,
                    'log_date' => now()->subDays($sample['days_ago'])->format('Y-m-d'),
                    'hours' => $sample['hours'],
                    'activity' => $sample['activity'],
                    'verified' => true,
                    'notes' => 'Verified shift contribution.',
                ]);
            }
        }

        if ($volunteers->isNotEmpty() && VolunteerCertification::query()->count() === 0) {
            $certSamples = [
                [
                    'index' => 0,
                    'title' => 'First Aid & CPR Certificate',
                    'issuer' => 'Indian Red Cross Society (IRCS)',
                    'credential_number' => 'IRCS-FA-90412',
                    'issued_date' => now()->subMonths(11)->format('Y-m-d'),
                    'expiry_date' => now()->addDays(12)->format('Y-m-d'),
                    'notes' => 'Renewal scheduled at Ahmedabad branch.',
                ],
                [
                    'index' => 1,
                    'title' => 'Warehouse Safety & Logistics Compliance',
                    'issuer' => 'National Safety Council of India (NSCI)',
                    'credential_number' => 'NSCI-LOG-33219',
                    'issued_date' => now()->subMonths(8)->format('Y-m-d'),
                    'expiry_date' => now()->addMonths(16)->format('Y-m-d'),
                    'notes' => 'Cleared for Mumbai regional relief hub.',
                ],
                [
                    'index' => 3,
                    'title' => 'Medical Registration Certificate',
                    'issuer' => 'National Medical Commission (NMC)',
                    'credential_number' => 'NMC-DL-77401',
                    'issued_date' => now()->subYears(1)->format('Y-m-d'),
                    'expiry_date' => now()->addMonths(9)->format('Y-m-d'),
                    'notes' => 'Valid for community medical camps.',
                ],
                [
                    'index' => 8,
                    'title' => 'Aapda Mitra Community Disaster Badge',
                    'issuer' => 'NDMA / State Disaster Response Force',
                    'credential_number' => 'NDMA-AM-41802',
                    'issued_date' => now()->subYears(2)->format('Y-m-d'),
                    'expiry_date' => now()->subDays(5)->format('Y-m-d'),
                    'notes' => 'Expired; refresher drill pending.',
                ],
            ];

            foreach ($certSamples as $cert) {
                $volunteer = $volunteers->get($cert['index']);
                if (! $volunteer) {
                    continue;
                }

                VolunteerCertification::query()->create([
                    'volunteer_id' => $volunteer->id,
                    'user_id' => $superAdmin?->id,
                    'title' => $cert['title'],
                    'issuer' => $cert['issuer'],
                    'credential_number' => $cert['credential_number'],
                    'issued_date' => $cert['issued_date'],
                    'expiry_date' => $cert['expiry_date'],
                    'notes' => $cert['notes'],
                ]);
            }
        }

        if (ActivityLog::query()->count() === 0) {
            ActivityLog::query()->create([
                'user_id' => $superAdmin?->id,
                'actor_name' => $superAdmin?->name ?? 'System',
                'action' => 'created',
                'subject_type' => 'System',
                'subject_id' => null,
                'subject_label' => 'Volunteer Keepup India',
                'description' => 'Initialized Indian volunteer network, events, hours, certifications, and audit timeline.',
            ]);
        }
    }
}
