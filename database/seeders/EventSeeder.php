<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Matchday;
use App\Models\Team;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Cada event porta day_of_reference (la jornada), day i hour, els gols dels dos
     * equips i els noms dels equips. totalScore i countScore arrenquen a 0: els
     * omplen els triggers dels comentaris.
     */
    public function run(): void
    {
        try {
            $jsonData = file_get_contents(base_path('JSON/events.json'));
            $events = json_decode($jsonData, true);

            foreach ($events as $eventData) {
                $matchday = Matchday::firstOrCreate([
                    'dateOfReference' => $eventData['day_of_reference'],
                ]);

                $home = Team::where('teamName', $eventData['team_name_home'])->first();
                $away = Team::where('teamName', $eventData['team_name_away'])->first();

                if (!$home || !$away) {
                    echo "Sense equips per a l'event del " . $eventData['day'] . "\n";
                    continue;
                }

                Event::firstOrCreate(
                    [
                        'matchday_id' => $matchday->id,
                        'local_team_id' => $home->id,
                        'visitor_team_id' => $away->id,
                    ],
                    [
                        'dayOfMatch' => $eventData['day'],
                        'matchHour' => $eventData['hour'],
                        'local_team_goals' => $eventData['goals_home'],
                        'visitor_team_goals' => $eventData['goals_away'],
                        'totalScore' => 0,
                        'countScore' => 0,
                    ]
                );
            }
        } catch (\Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    }
}
