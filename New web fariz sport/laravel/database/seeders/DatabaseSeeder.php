<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Data demo (akun berpassword lemah & produk contoh) TIDAK boleh masuk produksi
        if (app()->environment('production')) {
            $this->command->warn('Mode produksi: data demo dilewati. Buat akun admin dengan: php artisan farriz:buat-superadmin email@domain.com');
            return;
        }

        // ─── 1. Users (2 Aktor: Admin & Customer) ─────────────────────────────

        // Admin User
        $adminUser = User::firstOrCreate(
            ['email' => 'superadmin@farrizsport.com'],
            [
                'name'     => 'Admin Farriz Sport',
                'password' => Hash::make('admin123'),
                'phone'    => '081234567890',
            ]
        );
        $adminUser->forceFill(['role' => 'admin', 'is_active' => true])->save();

        // Sample Customer
        $customer = User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name'     => 'Budi Santoso',
                'password' => Hash::make('user1234'),
                'phone'    => '089876543210',
            ]
        );
        $customer->forceFill(['role' => 'user', 'is_active' => true])->save();

        // ─── 3. Categories ────────────────────────────────────────────────────

        $categoriesData = [
            ['name' => 'Sepatu Olahraga', 'icon' => '👟'],
            ['name' => 'Pakaian Olahraga', 'icon' => '👕'],
            ['name' => 'Peralatan Gym', 'icon' => '🏋️'],
            ['name' => 'Aksesori Olahraga', 'icon' => '⌚'],
            ['name' => 'Alat Outdoor', 'icon' => '🏕️'],
            ['name' => 'Perlengkapan Renang', 'icon' => '🏊'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $name = $cat['name'];
            $slug = Str::slug($name);
            $categories[] = Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name'      => $name,
                    'slug'      => $slug,
                    'image'     => null,
                    'is_active' => true,
                    'sort_order' => 0,
                ]
            );
        }

        // ─── 4. Sample Products ───────────────────────────────────────────────

        $productsData = [
            [
                'category' => 'Sepatu Olahraga',
                'name'     => 'Running Shoes Pro X1',
                'price'    => 899000,
                'sale_price' => 749000,
                'stock'    => 50,
                'brand'    => 'SpeedRun',
                'featured' => true,
            ],
            [
                'category' => 'Sepatu Olahraga',
                'name'     => 'Basketball Shoe Air Force',
                'price'    => 1250000,
                'stock'    => 30,
                'brand'    => 'JumpHigh',
                'featured' => true,
            ],
            [
                'category' => 'Pakaian Olahraga',
                'name'     => 'Jersey Badminton DryFit',
                'price'    => 185000,
                'sale_price' => 150000,
                'stock'    => 100,
                'brand'    => 'SportWear',
                'featured' => false,
            ],
            [
                'category' => 'Peralatan Gym',
                'name'     => 'Barbel Set 20kg',
                'price'    => 650000,
                'stock'    => 20,
                'brand'    => 'IronFit',
                'featured' => true,
            ],
            [
                'category' => 'Peralatan Gym',
                'name'     => 'Resistance Band Premium',
                'price'    => 125000,
                'stock'    => 200,
                'brand'    => 'FlexPro',
                'featured' => false,
            ],
            [
                'category' => 'Aksesori Olahraga',
                'name'     => 'Smartwatch Sport Tracker',
                'price'    => 850000,
                'sale_price' => 699000,
                'stock'    => 15,
                'brand'    => 'TechFit',
                'featured' => true,
            ],
            [
                'category' => 'Perlengkapan Renang',
                'name'     => 'Kacamata Renang Professional',
                'price'    => 275000,
                'stock'    => 40,
                'brand'    => 'AquaVision',
                'featured' => false,
            ],
            [
                'category' => 'Alat Outdoor',
                'name'     => 'Sepatu Hiking Trail Blazer',
                'price'    => 1100000,
                'sale_price' => 950000,
                'stock'    => 25,
                'brand'    => 'MountainKing',
                'featured' => true,
            ],
        ];

        foreach ($productsData as $pd) {
            $category = collect($categories)->firstWhere('name', $pd['category']);
            if (!$category) continue;

            $name = $pd['name'];
            $slug = Str::slug($name);

            $product = Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'kategori_produk_id'      => $category->id,
                    'name'             => $name,
                    'slug'             => $slug,
                    'short_description' => 'Produk olahraga berkualitas tinggi dari Farriz Sport.',
                    'description'      => '<p>Produk ini adalah pilihan terbaik untuk mendukung aktivitas olahraga Anda. Dibuat dari bahan premium dengan teknologi terkini untuk performa maksimal.</p>',
                    'price'            => $pd['price'],
                    'sale_price'       => $pd['sale_price'] ?? null,
                    'sku'              => 'FS-' . strtoupper(Str::random(6)),
                    'weight'           => rand(300, 2000),
                    'stock'            => $pd['stock'],
                    'brand'            => $pd['brand'],
                    'is_featured'      => $pd['featured'],
                    'is_active'        => true,
                                                            'sold_count'       => rand(10, 500),
                ]
            );

            // Create placeholder primary image
            if ($product->images()->count() === 0) {
                $colorHex = 'EAB308';
                $bgHex    = '111111';
                ProductImage::create([
                    'produk_id' => $product->id,
                    'image_path' => 'placeholder',
                    'is_primary'  => true,
                    'sort_order'  => 0,
                    'alt_text'    => $name,
                ]);
            }
        }

        $this->command->info('✅ Farriz Sport database seeded successfully!');
        $this->command->info('👤 Admin:    superadmin@farrizsport.com / admin123');
        $this->command->info('👤 Customer: customer@example.com / user1234');
    }
}
