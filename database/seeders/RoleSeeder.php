<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            Role::create([
                'name' => 'admin'
            ]);

            Role::firstOrCreate([
                'name' => 'visitant'
            ]);
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
