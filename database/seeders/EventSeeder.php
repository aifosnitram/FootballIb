<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Matchday;
use App\Models\Player;
use App\Models\Referee;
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
        $path = base_path('JSON/events.json');
        $jsonData = file_get_contents($path);

        if ($jsonData === false) {
            throw new \RuntimeException("No s'ha pogut llegir {$path}");
        }

        $events = json_decode($jsonData, true);

        if (!is_array($events)) {
            throw new \RuntimeException('JSON/events.json no és una llista vàlida');
        }

        foreach ($events as $eventData) {
            $matchday = Matchday::firstOrCreate([
                'date_of_reference' => $eventData['day_of_reference'],
            ]);

            $home = Team::where('team_name', $eventData['team_name_home'])->first();
            $away = Team::where('team_name', $eventData['team_name_away'])->first();

            if (!$home || !$away) {
                throw new \RuntimeException(
                    "Sense equips per a l'event del {$eventData['day']}: "
                    . "{$eventData['team_name_home']} vs {$eventData['team_name_away']}"
                );
            }

            $event = Event::firstOrCreate(
                [
                    'matchday_id' => $matchday->id,
                    'local_team_id' => $home->id,
                    'visitor_team_id' => $away->id,
                ],
                [
                    'day_of_match' => $eventData['day'],
                    'match_hour' => $eventData['hour'],
                    'local_team_goals' => $eventData['goals_home'],
                    'visitor_team_goals' => $eventData['goals_away'],
                    'total_score' => 0,
                    'count_score' => 0,
                ]
            );

            // Cada event porta tots els jugadors dels dos equips i un arbitre a l'atzar.
            // Els gols del pivot reparteixen el resultat del partit: tants gols com
            // diu el marcador, assignats a jugadors del mateix equip.
            $squads = Player::whereIn('team_id', [$home->id, $away->id])->get()->groupBy('team_id');
            $goals = [];

            $scores = [[$home->id, $event->local_team_goals], [$away->id, $event->visitor_team_goals]];

            foreach ($scores as [$teamId, $scored]) {
                $squad = $squads->get($teamId, collect());

                // Si l'equip no té jugadors carregats, es queda sense alineació.
                if ($squad->isNotEmpty()) {
                    // Tots els jugadors entren a l'alineació, encara que no marquin.
                    foreach ($squad as $player) {
                        $goals[$player->id] = ['goals' => 0];
                    }

                    for ($i = 0; $i < (int) $scored; $i++) {
                        $goals[$squad->random()->id]['goals']++;
                    }
                }
            }

            $event->players()->syncWithoutDetaching($goals);

            $referee = Referee::inRandomOrder()->value('id');

            if ($referee) {
                $event->referees()->syncWithoutDetaching([$referee]);
            }
        }
    }
}
