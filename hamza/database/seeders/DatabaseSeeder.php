<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory()
        //     ->count(5)
        //     ->hasPosts(3)
        //     ->create();
        // Note: For Users Only
        // User::factory(5)->create();

        Employee::factory(10)->create();

    }
}
