<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\Vendeuse;
use Illuminate\Database\Eloquent\Factories\Factory;

class MenuFactory extends Factory
{
    protected $model = Menu::class;

    public function definition(): array
    {
        return [
            'vendeuse_id' => Vendeuse::factory(),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}
// This factory generates a menu with a random vendeuse ID and timestamps.
// You can customize the fields as needed, such as adding 'nom', 'description', 'prix', etc.
// To use this factory, you can call Menu::factory()->create() in your tests or seeders.
// This will create a new Menu instance with a random Vendeuse associated with it.
// If you want to create multiple menus, you can use Menu::factory()->count(5)->create() to generate 5 menus at once.
// Make sure to adjust the fields in the definition method to match your Menu model's attributes.
// If you have additional relationships or fields, you can also define them in the factory.
// For example, if your Menu model has a 'nom' field, you can add it like this:
// 'nom' => $this->faker->word,
// This will generate a random word for the 'nom' field of the Menu.
// You can also use other Faker methods to generate realistic data for your menu items.
// For example, if you have a 'prix' field, you can use:
// 'prix' => $this->faker->randomFloat(2, 5, 100),
// This will generate a random price between 5 and 100 with 2 decimal places.
// Remember to import the necessary classes at the top of your file:
// use App\Models\Menu;
// use App\Models\Vendeuse;
// use Illuminate\Database\Eloquent\Factories\Factory;  