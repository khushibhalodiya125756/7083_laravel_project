<?php

namespace Database\Factories;

use App\Models\Volunteer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Volunteer>
 */
class VolunteerFactory extends Factory
{
    protected $model = Volunteer::class;

    /**
     * Define the model's default state with Indian locale values.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $selectedSkills = fake()->randomElements(
            Volunteer::SUGGESTED_SKILLS,
            fake()->numberBetween(2, 4)
        );

        $cityHubs = [
            ['city' => 'Ahmedabad', 'state' => 'Gujarat', 'pin' => '380009'],
            ['city' => 'Mumbai', 'state' => 'Maharashtra', 'pin' => '400001'],
            ['city' => 'Bengaluru', 'state' => 'Karnataka', 'pin' => '560001'],
            ['city' => 'New Delhi', 'state' => 'Delhi', 'pin' => '110001'],
            ['city' => 'Pune', 'state' => 'Maharashtra', 'pin' => '411004'],
            ['city' => 'Jaipur', 'state' => 'Rajasthan', 'pin' => '302001'],
            ['city' => 'Chennai', 'state' => 'Tamil Nadu', 'pin' => '600001'],
            ['city' => 'Hyderabad', 'state' => 'Telangana', 'pin' => '500034'],
        ];

        $hub = fake()->randomElement($cityHubs);

        return [
            'full_name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('+91 9#### #####'),
            'gender' => fake()->randomElement(Volunteer::GENDERS),
            'date_of_birth' => fake()->dateTimeBetween('-55 years', '-18 years')->format('Y-m-d'),
            'address' => fake()->streetAddress(),
            'city' => $hub['city'],
            'state' => $hub['state'],
            'postal_code' => $hub['pin'],
            'skills' => implode(', ', $selectedSkills),
            'availability' => fake()->randomElement(Volunteer::AVAILABILITIES),
            'joining_date' => fake()->dateTimeBetween('-6 months', 'now')->format('Y-m-d'),
            'status' => fake()->randomElement(['Active', 'Active', 'Active', 'Inactive', 'Pending']),
            'profile_photo' => null,
            'notes' => fake()->optional(0.7)->sentence(12),
        ];
    }
}
