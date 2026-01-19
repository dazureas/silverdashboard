<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminSeeder::class);
        // Admin User
        \App\Models\User::factory()->create([
            'name' => 'Admin Silver',
            'email' => 'admin@silverdashboard.test',
            'password' => bcrypt('Admin12345!'),
        ]);

        // Sample Product
        $product = \App\Models\Product::create([
            'name' => 'Fine Silver Bar',
            'category' => '999 Fine Silver',
            'description' => 'Batangan perak murni kualitas premium.',
        ]);

        // Sample Variants
        $v1 = \App\Models\ProductVariant::create([
            'product_id' => $product->id,
            'weight_gram' => 5.00,
            'sku' => 'FSB-5G',
        ]);

        $v2 = \App\Models\ProductVariant::create([
            'product_id' => $product->id,
            'weight_gram' => 10.00,
            'sku' => 'FSB-10G',
        ]);
    }
}
