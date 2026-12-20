<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'khushibhalodiya01@gmail.com'],
            [
                'name' => 'Khushi Bhalodiya',
                'role' => User::ROLE_SUPER_ADMIN,
                'password' => Hash::make('khushi@1234'),
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            VolunteerSeeder::class,
            OperationsSeeder::class,
        ]);
    }
}
