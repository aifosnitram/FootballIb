<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Image;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Image>
 */
class ImageFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'url' => 'images/comments/' . fake()->unique()->uuid() . '.jpg',
            'comment_id' => Comment::inRandomOrder()->value('id'),
        ];
    }
}
