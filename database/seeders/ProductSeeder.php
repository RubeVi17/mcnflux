<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 50 productos con sus variantes
        Product::factory(10)
            ->has(ProductVariant::factory()->count(rand(1, 3)), 'variants')
            ->create();

        // Crear algunos servicios específicos
        $servicesProduct = Product::factory()->create([
            'name' => 'Servicios de Taller',
            'sat_name' => 'Servicios',
        ]);

        ProductVariant::factory()->service()->count(10)->create([
            'product_id' => $servicesProduct->id,
        ]);

        $this->command->info('✅ Productos y variantes creados exitosamente');
    }
}