<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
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
            'post_id' => Post::factory(),
            'user_id' => User::factory(),
            'parent_id' => null,
            'body' => fake()->sentence(),
            'is_deleted' => false,
            'removed_at' => null,
        ];
    }

    /**
     * Resposta a outro comentário (no mesmo post).
     */
    public function replyTo(Comment $parent): static
    {
        return $this->state(fn (array $attributes) => [
            'post_id' => $parent->post_id,
            'parent_id' => $parent->id,
        ]);
    }

    /**
     * Comentário marcado como removido (soft delete manual).
     */
    public function removed(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_deleted' => true,
            'body' => '',
            'removed_at' => now(),
        ]);
    }
}
