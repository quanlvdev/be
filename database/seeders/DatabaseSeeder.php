<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        );

        $user = User::query()->updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Regular User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ],
        );

        Task::query()->updateOrCreate(
            ['title' => 'Prepare sprint board'],
            [
                'description' => 'Create the first task list and priorities for the team.',
                'status' => Task::STATUS_TODO,
                'assigned_to' => $admin->id,
                'due_date' => now()->addDays(3)->toDateString(),
            ],
        );

        Task::query()->updateOrCreate(
            ['title' => 'Implement task list UI'],
            [
                'description' => 'Build the Vue table with filtering, search, and task actions.',
                'status' => Task::STATUS_IN_PROGRESS,
                'assigned_to' => $user->id,
                'due_date' => now()->addWeek()->toDateString(),
            ],
        );
    }
}
