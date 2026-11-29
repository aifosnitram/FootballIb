<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // El comentari surt del partit que comenta: primer el partit, despres la data.
        $event = Event::inRandomOrder()->firstOrFail();

        // Del dia del partit fins avui; si el partit encara no s'ha jugat, els ultims tres mesos.
        $from = $event->day_of_match <= now()->toDateString() ? $event->day_of_match : now()->subMonths(3)->toDateString();

        $when = fake()->dateTimeBetween($from, 'now');

        return [
            'comment_date' => $when->format('Y-m-d'),
            'created_at' => $when,
            'updated_at' => now(),
            'comment' => fake()->sentence(),
            'score' => fake()->numberBetween(1, 5),
            // L'enunciat demana que l'estat surti a l'atzar entre aprovat i pendent.
            'status' => fake()->randomElement(['y', 'n']),
            'event_id' => $event->id,
            'user_id' => User::inRandomOrder()->value('id'),
        ];
    }
}
