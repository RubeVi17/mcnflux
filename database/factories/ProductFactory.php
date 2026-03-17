<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        // Categorías de productos para refaccionaria
        $categories = [
            'Filtros',
            'Aceites',
            'Frenos',
            'Suspensión',
            'Motor',
            'Transmisión',
            'Eléctrico',
            'Iluminación',
            'Carrocería',
            'Neumáticos',
        ];

        return [
            'name' => $this->faker->randomElement($categories),
            'sat_code' => $this->faker->numerify('########'), // Código SAT de 8 dígitos
            'sat_name' => $this->faker->randomElement($categories),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Estado inactivo
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}