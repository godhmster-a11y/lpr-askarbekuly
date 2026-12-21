<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'  => fake()->unique()->randomElement([
                'Терапевтическое', 'Хирургическое', 'Педиатрическое', 'Неврологическое',
                'Кардиологическое', 'Офтальмологическое', 'Стоматологическое', 'Диагностическое',
            ]),
            'floor' => fake()->numberBetween(1, 5),
        ];
    }
}
