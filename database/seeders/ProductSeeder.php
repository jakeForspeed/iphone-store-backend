<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ SQLite-safe cleanup
        Schema::disableForeignKeyConstraints();

        foreach ([
            'product_images',
            'product_specs',
            'product_variants',
            'products',
            'categories'
        ] as $table) {
            DB::table($table)->delete();
        }

        Schema::enableForeignKeyConstraints();

        // // ✅ Insert Categories (fixed IDs)
        DB::table('categories')->insert([
            [
                'name' => 'iPhones',
                'slug' => 'iphones',
                'parent_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Accessories',
                'slug' => 'accessories',
                'parent_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | iPHONE PRODUCTS (5)
        |--------------------------------------------------------------------------
        */
        $iphones = [
            ['name' => 'iPhone 17 Pro Max', 'price' => 89900],
            ['name' => 'iPhone 17 Pro', 'price' => 85000],
            ['name' => 'iPhone 17', 'price' => 80000],
            ['name' => 'iPhone 16 Pro Max', 'price' => 75000],
            ['name' => 'iPhone 16 Pro', 'price' => 70000],
            ['name' => 'iPhone 16', 'price' => 69900],
            ['name' => 'iPhone 15 Pro Max', 'price' => 65000],
            ['name' => 'iPhone 15', 'price' => 60000],
            ['name' => 'iPhone 14 Pro Max', 'price' => 59900],
            ['name' => 'iPhone 14 Pro', 'price' => 55000],
            ['name' => 'iPhone 14', 'price' => 50000],
            ['name' => 'iPhone 13 Pro Max', 'price' => 49000],
            ['name' => 'iPhone 13 Pro', 'price' => 45000],
            ['name' => 'iPhone 13', 'price' => 40000],
        ];

        foreach ($iphones as $phone) {
            $slug = Str::slug($phone['name']);

            $productId = DB::table('products')->insertGetId([
                'name' => $phone['name'],
                'slug' => $slug,
                'description' => $phone['name'] . ' powerful Apple smartphone.',
                'brand' => 'Apple',
                'category_id' => 1,
                'base_price' => $phone['price'],
                'thumbnail' => "products/{$slug}.jpg",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Variants (storage options)
            $storages = [128, 256, 512];

            foreach ($storages as $i => $storage) {
                $variantId = DB::table('product_variants')->insertGetId([
                    'product_id' => $productId,
                    'sku' => strtoupper($slug) . "-{$storage}",
                    'price' => $phone['price'] + ($i * 5000),
                    'stock' => rand(5, 20),
                    'storage' => $storage,
                    'color' => ['Black', 'Silver', 'Blue'][$i % 3],
                    'is_default' => $i === 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Variant image
                DB::table('product_images')->insert([
                    'product_id' => $productId,
                    'variant_id' => $variantId,
                    'image_path' => "products/{$slug}-{$storage}.jpg",
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Specs
            DB::table('product_specs')->insert([
                [
                    'product_id' => $productId,
                    'key' => 'Display',
                    'value' => '6.1" - 6.7" OLED',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'product_id' => $productId,
                    'key' => 'Chip',
                    'value' => 'Apple Silicon',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ACCESSORIES (5)
        |--------------------------------------------------------------------------
        */
        $accessories = [
            ['name' => 'AirPods Pro', 'price' => 15990],
            ['name' => 'MagSafe Charger', 'price' => 2590],
            ['name' => 'Silicone Case', 'price' => 1990],
            ['name' => 'Lightning Cable', 'price' => 999],
            ['name' => '20W Power Adapter', 'price' => 1390],

            // ✅ Added 5 more
            ['name' => 'AirPods 3rd Gen', 'price' => 11990],
            ['name' => 'Apple Watch Charger', 'price' => 1790],
            ['name' => 'MagSafe Battery Pack', 'price' => 5790],
            ['name' => 'USB-C to Lightning Cable', 'price' => 1290],
            ['name' => 'iPhone Leather Case', 'price' => 3290],
        ];

        foreach ($accessories as $item) {
            $slug = Str::slug($item['name']);

            $productId = DB::table('products')->insertGetId([
                'name' => $item['name'],
                'slug' => $slug,
                'description' => $item['name'] . ' official Apple accessory.',
                'brand' => 'Apple',
                'category_id' => 2,
                'base_price' => $item['price'],
                'thumbnail' => "products/{$slug}.jpg",
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $variantId = DB::table('product_variants')->insertGetId([
                'product_id' => $productId,
                'sku' => strtoupper($slug),
                'price' => $item['price'],
                'stock' => rand(10, 50),
                'storage' => null,
                'color' => 'White',
                'is_default' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('product_images')->insert([
                'product_id' => $productId,
                'variant_id' => $variantId,
                'image_path' => "products/{$slug}.jpg",
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('product_specs')->insert([
                [
                    'product_id' => $productId,
                    'key' => 'Type',
                    'value' => 'Accessory',
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}
