<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Vendeuse;
use Illuminate\Database\Eloquent\Factories\Factory;

class VendeuseFactory extends Factory
{
    protected $model = Vendeuse::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nom' => $this->faker->lastName,
            'prenom' => $this->faker->firstName, // ✅ AJOUT du champ requis
            'photo' => $this->faker->imageUrl(200, 200, 'food', true),
            'localisation' => $this->faker->city,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
