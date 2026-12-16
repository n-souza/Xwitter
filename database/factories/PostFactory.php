<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'body' => fake()->sentence(),
            'image_data' => null,
            'image_mime' => null,
        ];
    }

    /**
     * Post com uma imagem PNG (1x1) guardada no banco.
     */
    public function withImage(): static
    {
        return $this->state(fn (array $attributes) => [
            'image_data' => 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNkYAAAAAYAAjCB0C8AAAAASUVORK5CYII=',
            'image_mime' => 'image/png',
        ]);
    }
}
