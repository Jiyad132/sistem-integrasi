<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::query()->inRandomOrder()->value('id') ?? Category::factory(),
            'supplier_id' => Supplier::query()->inRandomOrder()->value('id') ?? Supplier::factory(),
            'code' => strtoupper($this->faker->unique()->bothify('PRD-####')),
            'name' => $this->faker->words(3, true),
            'stock' => $this->faker->numberBetween(3, 80),
            'minimum_stock' => $this->faker->numberBetween(2, 10),
            'unit' => $this->faker->randomElement(['pcs', 'box', 'unit']),
            'price' => $this->faker->numberBetween(10000, 5000000),
            'description' => $this->faker->sentence(),
        ];
    }
}
