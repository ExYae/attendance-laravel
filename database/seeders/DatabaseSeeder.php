<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Call your AttendanceSeeder
        $this->call(AttendanceSeeder::class);
    }
}

