<?php

namespace Database\Factories;

use App\Models\Auteur;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Auteur> */
class AuteurFactory extends Factory
{
    protected $model = Auteur::class;

    public function definition(): array
    {
        return [
            'prenom' => $this->faker->firstName(),
            'nom' => $this->faker->unique()->lastName(),
            'nationalite' => $this->faker->country(),
            'date_naissance' => $this->faker->date(),
            'biographie' => $this->faker->paragraph(),
        ];
    }
}
