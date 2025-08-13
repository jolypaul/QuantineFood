<?php

namespace Database\Factories;

use App\Models\Commande;
use App\Models\Etudiant;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommandeFactory extends Factory
{
    protected $model = Commande::class;

    public function definition(): array
    {
        return [
            'etudiant_id' => Etudiant::factory(), // Génère un étudiant en même temps
            'statut' => 'en_attente',
            'reference' => 'CMD-' . strtoupper($this->faker->unique()->bothify('###??##')),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
