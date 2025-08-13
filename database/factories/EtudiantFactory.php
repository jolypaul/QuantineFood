<?php

namespace Database\Factories;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EtudiantFactory extends Factory
{
    protected $model = Etudiant::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'matricule' => strtoupper($this->faker->unique()->bothify('ETU###??')),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
