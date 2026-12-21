<?php

namespace Database\Factories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class DoctorFactory extends Factory
{
    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);

        return [
            'department_id'    => Department::factory(),
            'full_name'        => fake()->unique()->lastName($gender) . ' '
                                  . fake()->firstName($gender) . ' ' . fake()->middleName($gender),
            'description'      => fake()->optional()->realText(120),
            'specialty'        => fake()->randomElement([
                'Терапевт', 'Хирург', 'Педиатр', 'Невролог', 'Кардиолог',
                'Офтальмолог', 'Стоматолог', 'Травматолог', 'Врач УЗИ',
            ]),
            'experience_years' => fake()->numberBetween(1, 40),
            'cabinet'          => fake()->numerify('###'),
            'accepts_online'   => fake()->boolean(40),
        ];
    }
}
