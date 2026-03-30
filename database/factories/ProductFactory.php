<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $products = [
            'Laptop', 'Smartphone', 'Headphones', 'Keyboard', 'Mouse',
            'Monitor', 'Tablet', 'Camera', 'Speaker', 'Watch',
            'Shoes', 'T-Shirt', 'Jeans', 'Jacket', 'Hat',
            'Book', 'Notebook', 'Pen', 'Backpack', 'Water Bottle'
        ];

        return [
            'name' => $this->faker->randomElement($products) . ' ' . $this->faker->randomNumber(2),
            'description' => $this->faker->paragraph(),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'stock' => $this->faker->numberBetween(0, 100),
        ];
    }
}
