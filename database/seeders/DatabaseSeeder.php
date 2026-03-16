<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => bcrypt('password'),
            ]
        );

        Post::factory(10)
            ->state(new Sequence(
                fn($sequence) => [
                    'image' => 'https://picsum.photos/seed/' . fake()->uuid() . '/1170/800'
                ]
            ))
            ->create([
                'user_id' => $user->id,
            ]);
    }
}
