<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    /**
     * Productos comunes de refaccionaria para taller mecánico
     */
    private array $refaccionariaProducts = [
        // Filtros
        ['name' => 'Filtro de Aceite', 'sku' => 'FO-', 'unity' => 'PZ', 'cost' => [50, 150], 'price' => [80, 250]],
        ['name' => 'Filtro de Aire', 'sku' => 'FA-', 'unity' => 'PZ', 'cost' => [80, 200], 'price' => [120, 300]],
        ['name' => 'Filtro de Combustible', 'sku' => 'FC-', 'unity' => 'PZ', 'cost' => [100, 250], 'price' => [150, 400]],
        ['name' => 'Filtro de Cabina', 'sku' => 'FCB-', 'unity' => 'PZ', 'cost' => [60, 150], 'price' => [100, 250]],
        
        // Aceites y Lubricantes
        ['name' => 'Aceite Sintético 5W-30', 'sku' => 'AC5W30-', 'unity' => 'LT', 'cost' => [120, 200], 'price' => [180, 300]],
        ['name' => 'Aceite Semi-sintético 10W-40', 'sku' => 'AC10W40-', 'unity' => 'LT', 'cost' => [80, 150], 'price' => [120, 220]],
        ['name' => 'Aceite Mineral 20W-50', 'sku' => 'AC20W50-', 'unity' => 'LT', 'cost' => [50, 100], 'price' => [80, 150]],
        ['name' => 'Líquido de Frenos DOT 4', 'sku' => 'LF-DOT4-', 'unity' => 'LT', 'cost' => [60, 120], 'price' => [100, 180]],
        ['name' => 'Anticongelante/Refrigerante', 'sku' => 'ANT-', 'unity' => 'LT', 'cost' => [40, 80], 'price' => [70, 130]],
        ['name' => 'Aceite de Transmisión ATF', 'sku' => 'ATF-', 'unity' => 'LT', 'cost' => [90, 180], 'price' => [140, 270]],
        
        // Frenos
        ['name' => 'Pastillas de Freno Delanteras', 'sku' => 'PFD-', 'unity' => 'JGO', 'cost' => [200, 500], 'price' => [350, 800]],
        ['name' => 'Pastillas de Freno Traseras', 'sku' => 'PFT-', 'unity' => 'JGO', 'cost' => [180, 450], 'price' => [300, 700]],
        ['name' => 'Discos de Freno Delanteros', 'sku' => 'DFD-', 'unity' => 'PAR', 'cost' => [400, 800], 'price' => [650, 1200]],
        ['name' => 'Discos de Freno Traseros', 'sku' => 'DFT-', 'unity' => 'PAR', 'cost' => [350, 700], 'price' => [550, 1000]],
        ['name' => 'Balatas Cerámicas', 'sku' => 'BC-', 'unity' => 'JGO', 'cost' => [250, 600], 'price' => [400, 950]],
        
        // Suspensión
        ['name' => 'Amortiguador Delantero', 'sku' => 'AMD-', 'unity' => 'PZ', 'cost' => [400, 800], 'price' => [650, 1200]],
        ['name' => 'Amortiguador Trasero', 'sku' => 'AMT-', 'unity' => 'PZ', 'cost' => [350, 750], 'price' => [550, 1100]],
        ['name' => 'Muelle/Resorte Delantero', 'sku' => 'MRD-', 'unity' => 'PZ', 'cost' => [300, 600], 'price' => [500, 900]],
        ['name' => 'Brazo de Suspensión', 'sku' => 'BS-', 'unity' => 'PZ', 'cost' => [500, 1000], 'price' => [800, 1500]],
        ['name' => 'Rótula de Suspensión', 'sku' => 'ROT-', 'unity' => 'PZ', 'cost' => [150, 350], 'price' => [250, 550]],
        
        // Motor
        ['name' => 'Bujías de Encendido', 'sku' => 'BUJ-', 'unity' => 'JGO', 'cost' => [80, 200], 'price' => [130, 320]],
        ['name' => 'Cables de Bujías', 'sku' => 'CB-', 'unity' => 'JGO', 'cost' => [150, 350], 'price' => [250, 550]],
        ['name' => 'Bobina de Encendido', 'sku' => 'BOB-', 'unity' => 'PZ', 'cost' => [300, 700], 'price' => [500, 1100]],
        ['name' => 'Termostato', 'sku' => 'TER-', 'unity' => 'PZ', 'cost' => [100, 250], 'price' => [170, 400]],
        ['name' => 'Bomba de Agua', 'sku' => 'BA-', 'unity' => 'PZ', 'cost' => [400, 900], 'price' => [650, 1400]],
        ['name' => 'Kit de Distribución', 'sku' => 'KD-', 'unity' => 'KIT', 'cost' => [800, 1800], 'price' => [1300, 2800]],
        ['name' => 'Sensor de Oxígeno', 'sku' => 'SO-', 'unity' => 'PZ', 'cost' => [250, 600], 'price' => [400, 950]],
        
        // Transmisión
        ['name' => 'Clutch Kit Completo', 'sku' => 'CK-', 'unity' => 'KIT', 'cost' => [1200, 2500], 'price' => [1900, 3800]],
        ['name' => 'Collarín de Clutch', 'sku' => 'COL-', 'unity' => 'PZ', 'cost' => [200, 450], 'price' => [330, 700]],
        ['name' => 'Flecha Cardan', 'sku' => 'FCR-', 'unity' => 'PZ', 'cost' => [800, 1500], 'price' => [1300, 2300]],
        
        // Eléctrico
        ['name' => 'Batería 12V 45Ah', 'sku' => 'BAT45-', 'unity' => 'PZ', 'cost' => [800, 1200], 'price' => [1300, 1900]],
        ['name' => 'Batería 12V 70Ah', 'sku' => 'BAT70-', 'unity' => 'PZ', 'cost' => [1200, 1800], 'price' => [1900, 2800]],
        ['name' => 'Alternador', 'sku' => 'ALT-', 'unity' => 'PZ', 'cost' => [1000, 2000], 'price' => [1600, 3100]],
        ['name' => 'Motor de Arranque', 'sku' => 'MA-', 'unity' => 'PZ', 'cost' => [900, 1800], 'price' => [1450, 2800]],
        ['name' => 'Relay/Relevador', 'sku' => 'REL-', 'unity' => 'PZ', 'cost' => [30, 80], 'price' => [50, 130]],
        
        // Iluminación
        ['name' => 'Faro Delantero', 'sku' => 'FD-', 'unity' => 'PZ', 'cost' => [400, 900], 'price' => [650, 1400]],
        ['name' => 'Faro Trasero', 'sku' => 'FT-', 'unity' => 'PZ', 'cost' => [250, 600], 'price' => [400, 950]],
        ['name' => 'Foco Halógeno H4', 'sku' => 'FH4-', 'unity' => 'PAR', 'cost' => [50, 120], 'price' => [80, 190]],
        ['name' => 'Foco LED H7', 'sku' => 'FL7-', 'unity' => 'PAR', 'cost' => [150, 350], 'price' => [250, 550]],
        
        // Carrocería
        ['name' => 'Espejo Lateral Derecho', 'sku' => 'ELD-', 'unity' => 'PZ', 'cost' => [200, 500], 'price' => [330, 800]],
        ['name' => 'Espejo Lateral Izquierdo', 'sku' => 'ELI-', 'unity' => 'PZ', 'cost' => [200, 500], 'price' => [330, 800]],
        ['name' => 'Parabrisas', 'sku' => 'PB-', 'unity' => 'PZ', 'cost' => [800, 2000], 'price' => [1300, 3100]],
        ['name' => 'Plumillas Limpiaparabrisas', 'sku' => 'PL-', 'unity' => 'PAR', 'cost' => [80, 200], 'price' => [130, 320]],
        
        // Neumáticos
        ['name' => 'Llanta 185/65 R15', 'sku' => 'LL-185-', 'unity' => 'PZ', 'cost' => [600, 1000], 'price' => [950, 1550]],
        ['name' => 'Llanta 195/65 R15', 'sku' => 'LL-195-', 'unity' => 'PZ', 'cost' => [700, 1200], 'price' => [1100, 1850]],
        ['name' => 'Llanta 205/55 R16', 'sku' => 'LL-205-', 'unity' => 'PZ', 'cost' => [900, 1500], 'price' => [1400, 2300]],
        
        // Servicios
        ['name' => 'Servicio de Alineación', 'sku' => 'SRV-ALI', 'unity' => 'SRV', 'cost' => [0, 0], 'price' => [250, 400], 'is_service' => true],
        ['name' => 'Servicio de Balanceo', 'sku' => 'SRV-BAL', 'unity' => 'SRV', 'cost' => [0, 0], 'price' => [150, 250], 'is_service' => true],
        ['name' => 'Cambio de Aceite', 'sku' => 'SRV-ACE', 'unity' => 'SRV', 'cost' => [0, 0], 'price' => [200, 350], 'is_service' => true],
        ['name' => 'Diagnóstico Computarizado', 'sku' => 'SRV-DIA', 'unity' => 'SRV', 'cost' => [0, 0], 'price' => [300, 500], 'is_service' => true],
    ];

    public function definition(): array
    {
        $product = $this->faker->randomElement($this->refaccionariaProducts);
        
        return [
            'product_id' => Product::factory(), // Crea un producto padre
            'sku' => $product['sku'] . strtoupper($this->faker->bothify('??###')),
            'name' => $product['name'],
            'description' => $this->faker->optional(0.3)->sentence(),
            'unity_code' => $product['unity'],
            'unity_name' => $this->getUnityName($product['unity']),
            'cost' => $this->faker->randomFloat(2, $product['cost'][0], $product['cost'][1]),
            'price' => $this->faker->randomFloat(2, $product['price'][0], $product['price'][1]),
            'min_stock' => $this->faker->numberBetween(5, 20),
            'max_stock' => $this->faker->numberBetween(50, 200),
            'barcode' => $this->faker->optional(0.7)->ean13(),
            'status' => 'active',
            'is_service' => $product['is_service'] ?? false,
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Obtener nombre de unidad
     */
    private function getUnityName(string $code): string
    {
        return match($code) {
            'H87' => 'Pieza',
            'JGO' => 'Juego',
            'PAR' => 'Par',
            'LT' => 'Litro',
            'KIT' => 'Kit',
            'SRV' => 'Servicio',
            default => 'Pieza',
        };
    }

    /**
     * Producto específico
     */
    public function forProduct(Product $product): static
    {
        return $this->state(fn (array $attributes) => [
            'product_id' => $product->id,
        ]);
    }

    /**
     * Es un servicio
     */
    public function service(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_service' => true,
            'cost' => 0,
            'price' => $this->faker->randomFloat(2, 150, 800),
            'min_stock' => 0,
            'max_stock' => 0,
            'barcode' => null,
        ]);
    }

    /**
     * Sin stock
     */
    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'min_stock' => 10,
            'max_stock' => 50,
        ]);
    }

    /**
     * Inactivo
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}