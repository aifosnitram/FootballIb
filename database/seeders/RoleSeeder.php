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
            foreach (['admin', 'gestor', 'visitant'] as $name) {
                Role::firstOrCreate(['name' => $name]);
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
