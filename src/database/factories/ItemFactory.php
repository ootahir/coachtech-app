<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemFactory extends Factory
{
    protected $model = Item::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' => 1,
            'condition_id' => 1,
            'name' => $this->faker->words(2, true),
            'brand_name' => $this->faker->optional()->company(),
            'description' => $this->faker->realText(120),
            'price' => $this->faker->numberBetween(500, 30000),
            'image' => 'items/dummy-item.jpg',
        ];
    }
}
