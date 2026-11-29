<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;
use App\Models\Person;
use App\Models\Player;
use App\Models\Stadium;
use App\Models\Team;

class ClubSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * players.json porta tres nivells dins del mateix fitxer:
     * stadiums → teams → players.
     */
    public function run(): void
    {
        $path = base_path('JSON/players.json');
        $jsonData = file_get_contents($path);

        if ($jsonData === false) {
            throw new \RuntimeException("No s'ha pogut llegir {$path}");
        }

        $data = json_decode($jsonData, true);

        if (!is_array($data) || !isset($data['stadiums'])) {
            throw new \RuntimeException('JSON/players.json no té la clau stadiums');
        }

        foreach ($data['stadiums'] as $stadiumData) {
            $location = Location::where('name', $stadiumData['location'])->first();

            if (!$location) {
                throw new \RuntimeException(
                    "Cap localitat anomenada {$stadiumData['location']} per a l'estadi {$stadiumData['name']}"
                );
            }

            $stadium = Stadium::firstOrCreate(
                ['location_id' => $location->id, 'name' => $stadiumData['name']],
                ['address' => $stadiumData['address']]
            );

            foreach ($stadiumData['teams'] as $teamData) {
                $team = Team::firstOrCreate(
                    ['team_name' => $teamData['name']],
                    ['stadium_id' => $stadium->id]
                );

                foreach ($teamData['players'] as $playerData) {
                    $person = Person::firstOrCreate([
                        'first_name' => $playerData['first_name'],
                        'last_name' => $playerData['last_name'],
                    ]);

                    // Un jugador per persona: person_id és únic a players.
                    Player::firstOrCreate(
                        ['person_id' => $person->id],
                        [
                            'nickname' => $playerData['nickname'],
                            'shirt_number' => $playerData['shirt_number'],
                            'team_id' => $team->id,
                        ]
                    );
                }
            }
        }
    }
}
