<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Image;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //Activate protection against mass assignment
        Model::reguard();
        try {
            // Seeders, en ordre de dependències
            $this->call([
                RoleSeeder::class,
                UserSeeder::class,
                GeographySeeder::class,
                ClubSeeder::class,
                RefereeSeeder::class,
                EventSeeder::class,
            ]);

            // Factories
            User::factory(10)->create();
            Comment::factory(100)->create();
            Image::factory(100)->create();
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
