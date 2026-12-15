<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'name' => 'Administrador',
            'email' => 'admin@email.teste',
            'password' => '123456',
            'role' => UserRole::Admin,
            'active' => true,
        ]);

        User::create([
            'name' => 'Usuario',
            'email' => 'user@email.teste',
            'password' => '123456',
            'role' => UserRole::User,
            'active' => true,
        ]);

        if (Post::query()->count() === 0) {
            Post::create([
                'body' => 'Bem-vindo ao Xwitter! Este e o unico post. Comente abaixo',
            ]);
        }
    }
}
