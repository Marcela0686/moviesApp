<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MovieFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title'    => $this->faker->sentence(3),
            'synopsis' => $this->faker->paragraph(),
            'year'     => $this->faker->numberBetween(1980, 2024),
            'cover'    => $this->faker->imageUrl(300, 450, 'movies', true, 'poster'),
        ];
    }
}
