<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $john = User::factory()->create([
            'name' => 'John',
            'email' => 'john@example.com',
            'password' => 'password',
        ]);

        for ($i = 1; $i <= 25; $i++) {
            Task::create([
                'user_id' => $john->id,
                'title' => "Task $i",
                'description' => "Description for task $i",
                'status' => $i % 2 === 0 ? 'completed' : 'pending',
            ]);
        }
    }
}