<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Person;
use App\Models\Referee;

class RefereeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        try {
            $jsonData = file_get_contents(base_path('JSON/referees.json'));
            $referees = json_decode($jsonData, true);

            foreach ($referees as $refereeData) {
                $person = Person::firstOrCreate([
                    'first_name' => $refereeData['first_name'],
                    'last_name' => $refereeData['last_name'],
                ]);

                Referee::firstOrCreate(
                    ['person_id' => $person->id],
                    ['shirt_number' => $refereeData['shirt_number']]
                );
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
