<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $departments = Department::factory()->count(3)->create();

        $doctors = Doctor::factory()
            ->count(15)
            ->recycle($departments)
            ->create();

        $services = collect(['Первичный приём', 'Повторный приём', 'ЭКГ', 'УЗИ', 'Вакцинация', 'Выезд на дом'])
            ->map(fn ($name) => Service::create(['name' => $name]));

        foreach ($doctors as $doctor) {
            $doctor->services()->sync($services->random(rand(1, 3))->pluck('id'));
        }
    }
}
