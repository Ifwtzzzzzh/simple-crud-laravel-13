<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
       // Ambil angka unik 1 sampai 100 agar Picsum ngasih gambar yang beda-beda tiap produk
        $uniqueId = $this->faker->unique()->numberBetween(1, 100);

        return [
            // Menggunakan Picsum Photos dengan parameter random agar gambarnya bervariasi
            'image' => "https://picsum.photos/400/400?random={$uniqueId}",

            'title' => $this->faker->sentence(rand(3, 5)),
            'description' => $this->faker->paragraph(3),
            'price' => $this->faker->numberBetween(10000, 1000000),
            'stock' => $this->faker->numberBetween(5, 150),
        ];
    }
}
