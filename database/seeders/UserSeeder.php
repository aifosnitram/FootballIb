<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            // Usuari d'inici
            $adminRole = Role::where('name', 'admin')->value('id');
            User::firstOrCreate(
                ['email' => 'admin@balearfootball.com'],
                [
                    'name' => 'admin',
                    'lastname' => 'admin',
                    'dni' => fake()->unique()->regexify('[0-9]{8}[A-Z]'),
                    'phone' => fake()->unique()->regexify('[0-9]{9}'),
                    'password' => Hash::make('12345678'),
                    'role_id' => $adminRole,
                    'email_verified_at' => now(),
                ]
            );

            // Des d'un arxiu JSON
            $jsonData = file_get_contents(base_path('JSON/users.json'));
            $usuaris = json_decode($jsonData, true);

            $visitantRole = Role::where('name', 'visitant')->value('id');
            foreach ($usuaris['usuaris']['usuari'] as $usuari) {
                User::firstOrCreate(
                    ['email' => $usuari['email']],
                    [
                        'name' => $usuari['nom'],
                        'lastname' => $usuari['llinatges'],
                        'dni' => $usuari['dni'],
                        'phone' => $usuari['telefon'],
                        'password' => Hash::make($usuari['password']),
                        'role_id' => $visitantRole,
                        'email_verified_at' => now(),
                    ]
                );
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
