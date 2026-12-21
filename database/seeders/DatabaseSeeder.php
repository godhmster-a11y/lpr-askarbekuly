<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Doctor;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $departments = Department::factory()->count(3)->create();

        Doctor::factory()
            ->count(15)
            ->recycle($departments)
            ->create();
    }
}
