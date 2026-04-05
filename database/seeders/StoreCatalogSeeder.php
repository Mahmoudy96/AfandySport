<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class StoreCatalogSeeder extends Seeder
{
    public function run(): void
    {
        Product::query()->delete();
        Category::query()->delete();

        $groups = [
            'Football' => [
                ['name' => 'Pro Match Football', 'description' => 'FIFA-quality size 5 ball with reinforced stitching for league play.', 'price' => 89.99],
                ['name' => 'Training Cones (Set of 10)', 'description' => 'Bright orange stackable cones for drills and agility work.', 'price' => 24.50],
                ['name' => 'Shin Guards — Adult', 'description' => 'Lightweight shell with ankle protection and breathable sleeve.', 'price' => 34.00],
            ],
            'Basketball' => [
                ['name' => 'Indoor/Outdoor Basketball', 'description' => 'Composite leather grip, official size 7 for competitive games.', 'price' => 59.99],
                ['name' => 'Portable Hoop System', 'description' => 'Height-adjustable rim with polycarbonate backboard.', 'price' => 249.00],
            ],
            'Running' => [
                ['name' => 'Road Running Shoes', 'description' => 'Cushioned midsole and breathable mesh upper for daily miles.', 'price' => 119.99],
                ['name' => 'GPS Sports Watch', 'description' => 'Heart rate, pace, and route tracking with 20h battery.', 'price' => 199.00],
                ['name' => 'Hydration Belt', 'description' => 'Two 250ml bottles and zip pocket for keys and gels.', 'price' => 42.00],
            ],
            'Fitness' => [
                ['name' => 'Adjustable Dumbbells (2×20 kg)', 'description' => 'Quick-dial weight selection; compact for home gyms.', 'price' => 329.00],
                ['name' => 'Yoga Mat — Extra Thick', 'description' => '10mm non-slip surface with carrying strap.', 'price' => 38.50],
            ],
            'Outdoor' => [
                ['name' => 'Hiking Backpack 40L', 'description' => 'Ventilated back panel, rain cover, and trekking pole loops.', 'price' => 95.00],
                ['name' => 'Insulated Water Bottle 750ml', 'description' => 'Stainless steel, keeps drinks cold for 24 hours.', 'price' => 28.99],
            ],
        ];

        foreach ($groups as $categoryName => $products) {
            $category = Category::query()->create([
                'name' => $categoryName,
                'slug' => Str::slug($categoryName),
            ]);

            foreach ($products as $p) {
                $slug = Str::slug($p['name']).'-'.$category->id;
                Product::query()->create([
                    'category_id' => $category->id,
                    'name' => $p['name'],
                    'slug' => $slug,
                    'description' => $p['description'],
                    'price' => $p['price'],
                    'image_url' => 'https://picsum.photos/seed/'.Str::slug($slug).'/640/480',
                ]);
            }
        }
    }
}
