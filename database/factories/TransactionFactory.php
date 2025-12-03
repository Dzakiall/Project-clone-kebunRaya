<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    public function definition(): array
    {
        $locations = ['Bogor', 'Cibodas', 'Bali', 'Purwodadi', 'Eka Karya'];
        $types = ['regular', 'weekend', 'student', 'group', 'vip'];

        return [
            'name' => $this->faker->words(3, true),
            'location' => $this->faker->randomElement($locations),
            'type' => $this->faker->randomElement($types),
            'price' => $this->faker->numberBetween(15000, 100000),
            'description' => $this->faker->paragraph(),
            'quota' => $this->faker->optional()->numberBetween(100, 5000),
            'is_active' => $this->faker->boolean(90),
            'start_date' => $this->faker->optional()->date(),
            'end_date' => $this->faker->optional()->date(),
        ];
    }
}
