<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producto>
 */
class ProductoFactory extends Factory
{
    public function definition(): array
    {
        $precioCompra = fake()->randomFloat(2, 50, 5000);

        return [
            'categoria_id'  => Categoria::inRandomOrder()->value('id'),
            'nombre'        => fake()->words(3, true),
            'codigo'        => fake()->unique()->bothify('PRD-#####'),
            'descripcion'   => fake()->optional()->sentence(),
            'precio_compra' => $precioCompra,
            'precio_venta'  => round($precioCompra * fake()->randomFloat(2, 1.2, 1.6), 2),
            'stock'         => fake()->numberBetween(0, 100),
            'stock_minimo'  => 5,
            'estado'        => true,
        ];
    }
}