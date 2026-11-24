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
        return [
            'commentDate' => fake()->dateTimeBetween('-3 months')->format('Y-m-d'),
            'comment' => fake()->sentence(),
            'score' => fake()->numberBetween(0, 10),
            // Nous comentaris entren aprovats: si no, no sumarien al total del partit.
            'status' => 'y',
            'event_id' => Event::inRandomOrder()->value('id'),
            'user_id' => User::inRandomOrder()->value('id'),
        ];
    }
}
