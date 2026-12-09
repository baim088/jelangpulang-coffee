<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class JelangPulangSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (3 Aktor)
        $admin = User::firstOrCreate(['email' => 'admin@jelangpulang.test'], [
            'name' => 'Pak Anton',
            'phone' => '081200000001',
            'role' => 'admin',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        User::firstOrCreate(['email' => 'kasir@jelangpulang.test'], [
            'name' => 'Sari (Kasir)',
            'phone' => '081200000002',
            'role' => 'kasir',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        User::firstOrCreate(['email' => 'user@jelangpulang.test'], [
            'name' => 'Dimas',
            'phone' => '081200000003',
            'role' => 'user',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        // 2. Pengaturan Toko
        $settings = [
            'store_name' => 'JelangPulang',
            'store_tagline' => 'Satu gelas sebelum arah pulang',
            'store_description' => 'Kedai kopi artisanal sore hari, jeda transisi antara hiruk-pikuk aktivitas dan kenyamanan rumah.',
            'store_address' => 'Jl. Sultan Hasanuddin Dalam No. 12, Melawai, Kebayoran Baru, Jakarta Selatan 12160',
            'store_phone' => '087778417496',
            'store_email' => 'halo@jelangpulang.id',
            'store_hours' => '15:00 - 22:00 WIB',
            'payment_timeout_minutes' => '30',
            'qris_image' => '/images/qris-jelangpulang.webp',
            'is_open' => '1',
        ];
        foreach ($settings as $k => $v) {
            StoreSetting::set($k, $v);
        }

        // 3. Master Bahan Baku, Kemasan & Produk Jadi (sesuai BoM)
        $stockData = [
            // Kopi & Filter
            ['name' => 'Biji Kopi House Blend', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 5000, 'min_stock' => 1000, 'cost' => 180],
            ['name' => 'Biji Kopi Single Origin', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 2000, 'min_stock' => 500, 'cost' => 260],
            ['name' => 'Cold Brew Concentrate', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 2600, 'min_stock' => 650, 'cost' => 30],
            ['name' => 'Bubuk Kopi Giling Halus', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 2000, 'min_stock' => 500, 'cost' => 140],

            // Dairy & Non-Dairy
            ['name' => 'Susu UHT Full Cream', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 20000, 'min_stock' => 5000, 'cost' => 20],
            ['name' => 'Susu Oat', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 10000, 'min_stock' => 3000, 'cost' => 45],
            ['name' => 'Susu Kental Manis (SKM)', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 5000, 'min_stock' => 1000, 'cost' => 28],
            ['name' => 'Susu Evaporasi', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 4000, 'min_stock' => 1000, 'cost' => 38],
            ['name' => 'Santan Kelapa Cair (UHT)', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 3000, 'min_stock' => 800, 'cost' => 35],
            ['name' => 'Sea Salt Cream', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 5000, 'min_stock' => 1000, 'cost' => 50],

            // Bubuk & Teh
            ['name' => 'Bubuk Dark Chocolate', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 4000, 'min_stock' => 1000, 'cost' => 110],
            ['name' => 'Bubuk Cokelat', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 4000, 'min_stock' => 1000, 'cost' => 85],
            ['name' => 'Bubuk Pure Matcha', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 1500, 'min_stock' => 300, 'cost' => 750],
            ['name' => 'Bubuk Hojicha', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 1500, 'min_stock' => 300, 'cost' => 650],
            ['name' => 'Teh Hitam Bubuk', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 3000, 'min_stock' => 500, 'cost' => 80],

            // Sirup & Pemanis
            ['name' => 'Sirup Gula Aren', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 10000, 'min_stock' => 2000, 'cost' => 30],
            ['name' => 'Simple Syrup', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 10000, 'min_stock' => 2000, 'cost' => 15],
            ['name' => 'Sirup Karamel', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 4000, 'min_stock' => 1000, 'cost' => 85],
            ['name' => 'Sirup Pandan', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 4000, 'min_stock' => 1000, 'cost' => 75],
            ['name' => 'Sirup Leci / Persik', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 4000, 'min_stock' => 1000, 'cost' => 80],
            ['name' => 'Madu Murni', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 3000, 'min_stock' => 800, 'cost' => 95],

            // Buah, Segar & Lainnya
            ['name' => 'Perasan Jeruk Sunkist', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 3000, 'min_stock' => 600, 'cost' => 65],
            ['name' => 'Perasan Air Lemon', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 2000, 'min_stock' => 500, 'cost' => 70],
            ['name' => 'Batang Sereh Segar', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 1500, 'min_stock' => 400, 'cost' => 25],
            ['name' => 'Buah Leci / Persik Kaleng', 'type' => 'bahan', 'unit' => 'pcs', 'current_stock' => 120, 'min_stock' => 30, 'cost' => 1500],
            ['name' => 'Air Soda', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 6000, 'min_stock' => 1500, 'cost' => 18],
            ['name' => 'Air Mineral', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 30000, 'min_stock' => 5000, 'cost' => 2],
            ['name' => 'Es Batu', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 30000, 'min_stock' => 5000, 'cost' => 3],
            ['name' => 'Bubuk Kayu Manis', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 500, 'min_stock' => 100, 'cost' => 120],

            // Bahan Camilan
            ['name' => 'Pisang Kepok Kuning', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 15000, 'min_stock' => 3000, 'cost' => 18],
            ['name' => 'Tepung Adonan', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 5000, 'min_stock' => 1000, 'cost' => 16],
            ['name' => 'Minyak Goreng', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 10000, 'min_stock' => 2000, 'cost' => 18],
            ['name' => 'Keju Cheddar / Gula Topping', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 3000, 'min_stock' => 600, 'cost' => 90],
            ['name' => 'Roti Tawar Tebal', 'type' => 'bahan', 'unit' => 'pcs', 'current_stock' => 120, 'min_stock' => 30, 'cost' => 1600],
            ['name' => 'Margarin / Butter', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 3000, 'min_stock' => 600, 'cost' => 60],
            ['name' => 'Selai Cokelat / Kaya / Srikaya', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 4000, 'min_stock' => 800, 'cost' => 75],
            ['name' => 'Dimsum Frozen (Ayam / Udang)', 'type' => 'bahan', 'unit' => 'pcs', 'current_stock' => 200, 'min_stock' => 40, 'cost' => 1900],
            ['name' => 'Saus Sambal Bangkok / Chili Oil', 'type' => 'bahan', 'unit' => 'ml', 'current_stock' => 3000, 'min_stock' => 600, 'cost' => 45],
            ['name' => 'Cireng Mentah', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 8000, 'min_stock' => 1500, 'cost' => 28],
            ['name' => 'Bumbu Rujak Gula Merah', 'type' => 'bahan', 'unit' => 'gram', 'current_stock' => 3000, 'min_stock' => 600, 'cost' => 55],

            // Kemasan & Consumable
            ['name' => 'Cup Dingin 12oz (Ice)', 'type' => 'kemasan', 'unit' => 'pcs', 'current_stock' => 500, 'min_stock' => 100, 'cost' => 600],
            ['name' => 'Lid Cup Dingin', 'type' => 'kemasan', 'unit' => 'pcs', 'current_stock' => 500, 'min_stock' => 100, 'cost' => 200],
            ['name' => 'Cup Panas 8oz (Hot)', 'type' => 'kemasan', 'unit' => 'pcs', 'current_stock' => 300, 'min_stock' => 50, 'cost' => 800],
            ['name' => 'Lid Cup Panas', 'type' => 'kemasan', 'unit' => 'pcs', 'current_stock' => 300, 'min_stock' => 50, 'cost' => 300],
            ['name' => 'Sedotan Kertas / Plastik', 'type' => 'kemasan', 'unit' => 'pcs', 'current_stock' => 600, 'min_stock' => 100, 'cost' => 150],
            ['name' => 'Kertas Filter V60', 'type' => 'kemasan', 'unit' => 'pcs', 'current_stock' => 200, 'min_stock' => 50, 'cost' => 450],

            // Produk Jadi (1:1 unit stok)
            ['name' => 'Butter Croissant', 'type' => 'jadi', 'unit' => 'pcs', 'current_stock' => 30, 'min_stock' => 10, 'cost' => 9000],
        ];

        $stockItems = [];
        foreach ($stockData as $item) {
            $si = StockItem::firstOrCreate(['name' => $item['name']], [
                'type' => $item['type'],
                'unit' => $item['unit'],
                'current_stock' => $item['current_stock'],
                'min_stock' => $item['min_stock'],
                'last_purchase_cost' => $item['cost'],
                'is_active' => true,
            ]);
            $stockItems[$item['name']] = $si;

            if ($si->wasRecentlyCreated) {
                StockMovement::create([
                    'stock_item_id' => $si->id,
                    'direction' => 'IN',
                    'source_type' => 'restock',
                    'source_id' => null,
                    'qty' => $item['current_stock'],
                    'balance_after' => $item['current_stock'],
                    'occurred_at' => now(),
                    'created_by' => $admin->id,
                ]);
            }
        }

        // 4. Kategori Menu
        $cats = [
            'signature' => ['name' => 'Signature Jelang Pulang', 'sort' => 1],
            'kopi-klasik' => ['name' => 'Kopi Klasik', 'sort' => 2],
            'seduh-manual' => ['name' => 'Seduh Manual', 'sort' => 3],
            'non-kopi' => ['name' => 'Non-Kopi', 'sort' => 4],
            'camilan' => ['name' => 'Camilan Pengganjal', 'sort' => 5],
            'tambahan' => ['name' => 'Tambahan / Add-On', 'sort' => 6],
        ];

        $categories = [];
        foreach ($cats as $slug => $data) {
            $categories[$slug] = Category::firstOrCreate(['slug' => $slug], [
                'name' => $data['name'],
                'sort_order' => $data['sort'],
                'is_active' => true,
            ]);
        }

        $cupIce = $stockItems['Cup Dingin 12oz (Ice)']->id;
        $lidIce = $stockItems['Lid Cup Dingin']->id;
        $cupHot = $stockItems['Cup Panas 8oz (Hot)']->id;
        $lidHot = $stockItems['Lid Cup Panas']->id;
        $sedotan = $stockItems['Sedotan Kertas / Plastik']->id;

        // 5. Tambahan / Add-On Produk (BoM Bagian 0)
        $addOnData = [
            'Extra shot' => [
                'price' => 5000,
                'recipe' => [
                    ['stock_item_id' => $stockItems['Biji Kopi House Blend']->id, 'variant' => 'all', 'qty' => 9],
                ],
            ],
            'Oatmilk' => [
                'price' => 7000,
                'recipe' => [
                    [
                        'stock_item_id' => $stockItems['Susu Oat']->id,
                        'variant' => 'all',
                        'qty' => 130,
                        'replaces' => $stockItems['Susu UHT Full Cream']->id,
                    ],
                ],
            ],
            'Extra sea salt cream' => [
                'price' => 4000,
                'recipe' => [
                    ['stock_item_id' => $stockItems['Sea Salt Cream']->id, 'variant' => 'all', 'qty' => 30],
                ],
            ],
            'Gula aren' => [
                'price' => 3000,
                'recipe' => [
                    ['stock_item_id' => $stockItems['Sirup Gula Aren']->id, 'variant' => 'all', 'qty' => 15],
                ],
            ],
        ];

        $addOnProducts = [];
        foreach ($addOnData as $name => $info) {
            $p = Product::firstOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $categories['tambahan']->id,
                'name' => $name,
                'description' => 'Tambahan pilihan untuk minuman Anda',
                'price' => $info['price'],
                'type' => 'racikan',
                'has_hot' => false,
                'has_ice' => false,
                'ice_price_delta' => 0,
                'is_featured' => false,
                'is_active' => true,
            ]);
            $addOnProducts[$name] = $p;

            foreach ($info['recipe'] as $rcp) {
                Recipe::firstOrCreate([
                    'product_id' => $p->id,
                    'stock_item_id' => $rcp['stock_item_id'],
                    'variant' => $rcp['variant'],
                ], [
                    'qty_per_portion' => $rcp['qty'],
                    'replaces_stock_item_id' => $rcp['replaces'] ?? null,
                ]);
            }
        }

        // 6. Menu Utama & BoM (Iced 12 oz / Hot 8 oz)
        $menuList = [
            // 1. Signature Jelang Pulang
            [
                'cat' => 'signature', 'name' => 'Kopi Jelang Pulang', 'price' => 22000, 'ice_delta' => 0, 'featured' => true,
                'desc' => 'Espresso, susu segar, gula aren, krim gurih (sea salt cream).',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Extra shot', 'Oatmilk', 'Extra sea salt cream', 'Gula aren'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 110],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 140],
                    ['item' => 'Sirup Gula Aren', 'variant' => 'ice', 'qty' => 22],
                    ['item' => 'Sirup Gula Aren', 'variant' => 'hot', 'qty' => 20],
                    ['item' => 'Sea Salt Cream', 'variant' => 'ice', 'qty' => 35],
                    ['item' => 'Sea Salt Cream', 'variant' => 'hot', 'qty' => 30],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'signature', 'name' => 'Singgah Sebentar', 'price' => 23000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Espresso, susu segar, ekstrak pandan, santan kelapa.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Extra shot', 'Oatmilk'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 90],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 120],
                    ['item' => 'Sirup Pandan', 'variant' => 'all', 'qty' => 15],
                    ['item' => 'Santan Kelapa Cair (UHT)', 'variant' => 'all', 'qty' => 30],
                    ['item' => 'Simple Syrup', 'variant' => 'all', 'qty' => 10],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'signature', 'name' => 'Lampu Kuning', 'price' => 24000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Cold brew, perasan jeruk sunkist, madu, air soda.',
                'has_hot' => false, 'has_ice' => true,
                'allowed_addons' => [],
                'recipes' => [
                    ['item' => 'Cold Brew Concentrate', 'variant' => 'ice', 'qty' => 80],
                    ['item' => 'Perasan Jeruk Sunkist', 'variant' => 'ice', 'qty' => 60],
                    ['item' => 'Madu Murni', 'variant' => 'ice', 'qty' => 20],
                    ['item' => 'Air Soda', 'variant' => 'ice', 'qty' => 90],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 140],
                ],
            ],
            [
                'cat' => 'signature', 'name' => 'Sisa Lelah', 'price' => 24000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Espresso, cokelat pekat (dark chocolate), susu, kayu manis.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Extra shot', 'Oatmilk'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Bubuk Dark Chocolate', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 120],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 150],
                    ['item' => 'Simple Syrup', 'variant' => 'all', 'qty' => 10],
                    ['item' => 'Bubuk Kayu Manis', 'variant' => 'all', 'qty' => 1],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'signature', 'name' => 'Jalur Lambat', 'price' => 26000, 'ice_delta' => 0, 'featured' => true,
                'desc' => 'Espresso, susu oat (oat milk), sirup karamel.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Extra shot'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Susu Oat', 'variant' => 'ice', 'qty' => 130],
                    ['item' => 'Susu Oat', 'variant' => 'hot', 'qty' => 160],
                    ['item' => 'Sirup Karamel', 'variant' => 'ice', 'qty' => 20],
                    ['item' => 'Sirup Karamel', 'variant' => 'hot', 'qty' => 18],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],

            // 2. Kopi Klasik
            [
                'cat' => 'kopi-klasik', 'name' => 'Americano / Long Black', 'price' => 18000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Espresso ganda dan air mineral segar.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Extra shot'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Air Mineral', 'variant' => 'ice', 'qty' => 150],
                    ['item' => 'Air Mineral', 'variant' => 'hot', 'qty' => 180],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 140],
                ],
            ],
            [
                'cat' => 'kopi-klasik', 'name' => 'Caffè Latte', 'price' => 21000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Espresso dengan susu segar dan busa susu tipis lembut.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Extra shot', 'Oatmilk'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 140],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 180],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'kopi-klasik', 'name' => 'Cappuccino', 'price' => 21000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Espresso dengan susu segar dan busa susu tebal klasik.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Extra shot', 'Oatmilk'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 130],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 160],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'kopi-klasik', 'name' => 'Mochaccino', 'price' => 23000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Espresso, bubuk cokelat, dan susu segar.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Extra shot', 'Oatmilk'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'all', 'qty' => 18],
                    ['item' => 'Bubuk Cokelat', 'variant' => 'all', 'qty' => 15],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 130],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 160],
                    ['item' => 'Simple Syrup', 'variant' => 'all', 'qty' => 10],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'kopi-klasik', 'name' => 'Piccolo', 'price' => 18000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Ekstrak kopi murni pekat dengan sedikit susu hangat.',
                'has_hot' => true, 'has_ice' => false,
                'allowed_addons' => ['Extra shot'],
                'recipes' => [
                    ['item' => 'Biji Kopi House Blend', 'variant' => 'hot', 'qty' => 18],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 70],
                ],
            ],

            // 3. Seduh Manual
            [
                'cat' => 'seduh-manual', 'name' => 'V60 / Japanese Iced Coffee', 'price' => 25000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Biji kopi single origin pilihan dengan metode seduh saring manual filter.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => [],
                'recipes' => [
                    ['item' => 'Biji Kopi Single Origin', 'variant' => 'ice', 'qty' => 16],
                    ['item' => 'Biji Kopi Single Origin', 'variant' => 'hot', 'qty' => 15],
                    ['item' => 'Air Mineral', 'variant' => 'ice', 'qty' => 140],
                    ['item' => 'Air Mineral', 'variant' => 'hot', 'qty' => 225],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 100],
                    ['item' => 'Kertas Filter V60', 'variant' => 'all', 'qty' => 1],
                ],
            ],
            [
                'cat' => 'seduh-manual', 'name' => 'Tubruk Pilihan', 'price' => 15000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Bubuk kopi giling halus dan air panas tanpa saringan khas Nusantara.',
                'has_hot' => true, 'has_ice' => false,
                'allowed_addons' => ['Gula aren'],
                'recipes' => [
                    ['item' => 'Bubuk Kopi Giling Halus', 'variant' => 'hot', 'qty' => 12],
                    ['item' => 'Air Mineral', 'variant' => 'hot', 'qty' => 180],
                ],
            ],

            // 4. Non-Kopi
            [
                'cat' => 'non-kopi', 'name' => 'Cokelat Pekat', 'price' => 22000, 'ice_delta' => 0, 'featured' => true,
                'desc' => 'Dark chocolate murni dan susu segar yang menenangkan.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Oatmilk'],
                'recipes' => [
                    ['item' => 'Bubuk Dark Chocolate', 'variant' => 'all', 'qty' => 25],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 140],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 170],
                    ['item' => 'Simple Syrup', 'variant' => 'ice', 'qty' => 15],
                    ['item' => 'Simple Syrup', 'variant' => 'hot', 'qty' => 12],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'non-kopi', 'name' => 'Matcha Latte', 'price' => 23000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Bubuk teh hijau Jepang (matcha) otentik dan susu segar.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Oatmilk'],
                'recipes' => [
                    ['item' => 'Bubuk Pure Matcha', 'variant' => 'all', 'qty' => 4],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 140],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 170],
                    ['item' => 'Simple Syrup', 'variant' => 'all', 'qty' => 15],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'non-kopi', 'name' => 'Hojicha Latte', 'price' => 24000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Teh hijau panggang Jepang aromatik dan susu segar.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Oatmilk'],
                'recipes' => [
                    ['item' => 'Bubuk Hojicha', 'variant' => 'all', 'qty' => 5],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'ice', 'qty' => 140],
                    ['item' => 'Susu UHT Full Cream', 'variant' => 'hot', 'qty' => 170],
                    ['item' => 'Simple Syrup', 'variant' => 'all', 'qty' => 15],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'non-kopi', 'name' => 'Teh Tarik Susu', 'price' => 18000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Teh hitam pekat dengan susu kental manis dan susu evaporasi lembut.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => ['Gula aren'],
                'recipes' => [
                    ['item' => 'Teh Hitam Bubuk', 'variant' => 'all', 'qty' => 6],
                    ['item' => 'Susu Kental Manis (SKM)', 'variant' => 'all', 'qty' => 25],
                    ['item' => 'Susu Evaporasi', 'variant' => 'all', 'qty' => 30],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'non-kopi', 'name' => 'Lemon Sereh Madu', 'price' => 19000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Perasan lemon, rebusan batang sereh harum, dan madu hutan.',
                'has_hot' => true, 'has_ice' => true,
                'allowed_addons' => [],
                'recipes' => [
                    ['item' => 'Batang Sereh Segar', 'variant' => 'all', 'qty' => 15],
                    ['item' => 'Air Mineral', 'variant' => 'ice', 'qty' => 140],
                    ['item' => 'Air Mineral', 'variant' => 'hot', 'qty' => 200],
                    ['item' => 'Perasan Air Lemon', 'variant' => 'all', 'qty' => 20],
                    ['item' => 'Madu Murni', 'variant' => 'all', 'qty' => 25],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 130],
                ],
            ],
            [
                'cat' => 'non-kopi', 'name' => 'Lychee Tea / Peach Tea', 'price' => 18000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Teh hitam dingin dengan sirup dan potongan buah leci atau persik.',
                'has_hot' => false, 'has_ice' => true,
                'allowed_addons' => [],
                'recipes' => [
                    ['item' => 'Teh Hitam Bubuk', 'variant' => 'ice', 'qty' => 3],
                    ['item' => 'Sirup Leci / Persik', 'variant' => 'ice', 'qty' => 25],
                    ['item' => 'Buah Leci / Persik Kaleng', 'variant' => 'ice', 'qty' => 2],
                    ['item' => 'Es Batu', 'variant' => 'ice', 'qty' => 140],
                ],
            ],

            // 5. Camilan Pengganjal
            [
                'cat' => 'camilan', 'name' => 'Pisang Goreng Gula Aren / Keju', 'price' => 16000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Pisang kepok goreng renyah dengan saus gula aren atau keju parut gurih.',
                'has_hot' => false, 'has_ice' => false,
                'allowed_addons' => [],
                'recipes' => [
                    ['item' => 'Pisang Kepok Kuning', 'variant' => 'all', 'qty' => 150],
                    ['item' => 'Tepung Adonan', 'variant' => 'all', 'qty' => 35],
                    ['item' => 'Minyak Goreng', 'variant' => 'all', 'qty' => 25],
                    ['item' => 'Keju Cheddar / Gula Topping', 'variant' => 'all', 'qty' => 20],
                ],
            ],
            [
                'cat' => 'camilan', 'name' => 'Roti Bakar Klasik', 'price' => 16000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Roti tawar panggang dengan pilihan selai cokelat keju atau kaya butter.',
                'has_hot' => false, 'has_ice' => false,
                'allowed_addons' => [],
                'recipes' => [
                    ['item' => 'Roti Tawar Tebal', 'variant' => 'all', 'qty' => 2],
                    ['item' => 'Margarin / Butter', 'variant' => 'all', 'qty' => 15],
                    ['item' => 'Selai Cokelat / Kaya / Srikaya', 'variant' => 'all', 'qty' => 30],
                ],
            ],
            [
                'cat' => 'camilan', 'name' => 'Dimsum Ayam / Udang', 'price' => 18000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Dimsum kukus daging ayam atau udang dengan saus sambal (isi 4 pcs).',
                'has_hot' => false, 'has_ice' => false,
                'allowed_addons' => [],
                'recipes' => [
                    ['item' => 'Dimsum Frozen (Ayam / Udang)', 'variant' => 'all', 'qty' => 4],
                    ['item' => 'Saus Sambal Bangkok / Chili Oil', 'variant' => 'all', 'qty' => 20],
                ],
            ],
            [
                'cat' => 'camilan', 'name' => 'Cireng Bumbu Rujak', 'price' => 15000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Aci goreng renyah dengan sambal rujak gula merah pedas manis.',
                'has_hot' => false, 'has_ice' => false,
                'allowed_addons' => [],
                'recipes' => [
                    ['item' => 'Cireng Mentah', 'variant' => 'all', 'qty' => 120],
                    ['item' => 'Bumbu Rujak Gula Merah', 'variant' => 'all', 'qty' => 30],
                    ['item' => 'Minyak Goreng', 'variant' => 'all', 'qty' => 20],
                ],
            ],
            [
                'cat' => 'camilan', 'name' => 'Butter Croissant', 'price' => 18000, 'ice_delta' => 0, 'featured' => false,
                'desc' => 'Pastry panggang berlapis mentega lembut dan renyah.',
                'has_hot' => false, 'has_ice' => false,
                'type' => 'jadi',
                'stock_item' => 'Butter Croissant',
                'allowed_addons' => [],
                'recipes' => [],
            ],
        ];

        foreach ($menuList as $m) {
            $type = $m['type'] ?? 'racikan';
            $stockItemId = isset($m['stock_item']) ? $stockItems[$m['stock_item']]->id : null;

            $slug = Str::slug($m['name']);
            $photoPath = 'images/menu/' . $slug . '.webp';

            $product = Product::firstOrCreate(['slug' => $slug], [
                'category_id' => $categories[$m['cat']]->id,
                'stock_item_id' => $stockItemId,
                'name' => $m['name'],
                'description' => $m['desc'],
                'photo' => file_exists(public_path($photoPath)) ? $photoPath : null,
                'price' => $m['price'],
                'type' => $type,
                'has_hot' => $m['has_hot'],
                'has_ice' => $m['has_ice'],
                'ice_price_delta' => $m['ice_delta'],
                'is_featured' => $m['featured'],
                'is_active' => true,
            ]);

            if (!empty($m['allowed_addons'])) {
                $attachIds = [];
                foreach ($m['allowed_addons'] as $aoName) {
                    if (isset($addOnProducts[$aoName])) {
                        $attachIds[] = $addOnProducts[$aoName]->id;
                    }
                }
                $product->addOns()->sync($attachIds);
            }

            if ($type === 'racikan') {
                foreach ($m['recipes'] as $rcp) {
                    Recipe::firstOrCreate([
                        'product_id' => $product->id,
                        'stock_item_id' => $stockItems[$rcp['item']]->id,
                        'variant' => $rcp['variant'],
                    ], [
                        'qty_per_portion' => $rcp['qty'],
                    ]);
                }

                // Kemasan otomatis untuk menu racikan minuman
                if ($m['has_ice']) {
                    Recipe::firstOrCreate(['product_id' => $product->id, 'stock_item_id' => $cupIce, 'variant' => 'ice'], ['qty_per_portion' => 1]);
                    Recipe::firstOrCreate(['product_id' => $product->id, 'stock_item_id' => $lidIce, 'variant' => 'ice'], ['qty_per_portion' => 1]);
                    Recipe::firstOrCreate(['product_id' => $product->id, 'stock_item_id' => $sedotan, 'variant' => 'ice'], ['qty_per_portion' => 1]);
                }
                if ($m['has_hot']) {
                    Recipe::firstOrCreate(['product_id' => $product->id, 'stock_item_id' => $cupHot, 'variant' => 'hot'], ['qty_per_portion' => 1]);
                    Recipe::firstOrCreate(['product_id' => $product->id, 'stock_item_id' => $lidHot, 'variant' => 'hot'], ['qty_per_portion' => 1]);
                }
            }
        }
    }
}
