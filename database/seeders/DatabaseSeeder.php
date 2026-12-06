<?php

namespace Database\Seeders;

use App\Models\CafeTable;
use App\Models\Floor;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hummingbird.test'],
            [
                'name' => 'Cafe Admin',
                'password' => 'password',
                'is_admin' => true,
            ],
        );

        User::updateOrCreate(
            ['email' => 'customer@hummingbird.test'],
            [
                'name' => 'Demo Customer',
                'password' => 'password',
                'is_admin' => false,
            ],
        );

        $catalogue = [
            'Coffee' => [
                'description' => 'Espresso-based drinks and house favourites.',
                'sort_order' => 1,
                'products' => [
                    ['name' => 'Espresso', 'price' => 450, 'description' => 'A double shot of our house espresso blend.'],
                    ['name' => 'Cappuccino', 'price' => 650, 'description' => 'Espresso with steamed milk and a soft milk foam.'],
                    ['name' => 'Iced Latte', 'price' => 750, 'description' => 'Chilled milk, espresso and ice.'],
                    ['name' => 'Sri Lankan Coffee', 'price' => 550, 'description' => 'Strong brewed coffee served the local way.'],
                ],
            ],
            'Tea & Coolers' => [
                'description' => 'Ceylon tea, iced drinks and fresh coolers.',
                'sort_order' => 2,
                'products' => [
                    ['name' => 'Ceylon Black Tea', 'price' => 350, 'description' => 'Freshly brewed Ceylon black tea.'],
                    ['name' => 'Iced Lemon Tea', 'price' => 550, 'description' => 'Ceylon tea with lemon and ice.'],
                    ['name' => 'Fresh Lime Soda', 'price' => 500, 'description' => 'Fresh lime, soda and a touch of sweetness.'],
                ],
            ],
            'Breakfast' => [
                'description' => 'Morning plates served until midday.',
                'sort_order' => 3,
                'products' => [
                    ['name' => 'Egg Hoppers', 'price' => 600, 'description' => 'Two soft hoppers with a runny egg centre.'],
                    ['name' => 'Breakfast Roti', 'price' => 700, 'description' => 'Flaky roti served with coconut sambol.'],
                    ['name' => 'Avocado Toast', 'price' => 950, 'description' => 'Sourdough toast, smashed avocado and chilli flakes.'],
                ],
            ],
            'Sandwiches & Wraps' => [
                'description' => 'Made-to-order sandwiches and wraps.',
                'sort_order' => 4,
                'products' => [
                    ['name' => 'Chicken Club Sandwich', 'price' => 1250, 'description' => 'Grilled chicken, lettuce, tomato and house sauce.'],
                    ['name' => 'Veggie Wrap', 'price' => 1050, 'description' => 'Seasonal vegetables, hummus and greens in a soft wrap.'],
                    ['name' => 'Cheese Toastie', 'price' => 850, 'description' => 'Golden toasted bread with melted cheese.'],
                ],
            ],
            'Desserts' => [
                'description' => 'Cakes, bakes and sweet finishes.',
                'sort_order' => 5,
                'products' => [
                    ['name' => 'Butter Cake', 'price' => 450, 'description' => 'A slice of classic Sri Lankan butter cake.'],
                    ['name' => 'Chocolate Brownie', 'price' => 650, 'description' => 'Rich chocolate brownie served warm.'],
                    ['name' => 'Curd & Treacle', 'price' => 700, 'description' => 'Buffalo curd with kithul treacle.'],
                ],
            ],
        ];

        foreach ($catalogue as $name => $data) {
            $category = ProductCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $data['description'],
                    'sort_order' => $data['sort_order'],
                    'is_active' => true,
                ],
            );

            foreach ($data['products'] as $product) {
                Product::updateOrCreate(
                    ['slug' => Str::slug($product['name'])],
                    [
                        'product_category_id' => $category->id,
                        'name' => $product['name'],
                        'description' => $product['description'],
                        'price' => $product['price'],
                        'is_available' => true,
                    ],
                );
            }
        }

        $this->seedFloors();
    }

    private function seedFloors(): void
    {
        $floors = [
            'Ground Floor' => [
                'description' => 'Street-level seating with the main counter.',
                'tables' => [
                    ['code' => 'G1', 'capacity' => 2, 'x_percent' => 18, 'y_percent' => 30],
                    ['code' => 'G2', 'capacity' => 2, 'x_percent' => 38, 'y_percent' => 30],
                    ['code' => 'G3', 'capacity' => 4, 'x_percent' => 62, 'y_percent' => 30],
                    ['code' => 'G4', 'capacity' => 4, 'x_percent' => 82, 'y_percent' => 32],
                    ['code' => 'G5', 'capacity' => 6, 'x_percent' => 30, 'y_percent' => 70],
                    ['code' => 'G6', 'capacity' => 8, 'x_percent' => 68, 'y_percent' => 70, 'shape' => 'square'],
                ],
            ],
            'Garden Terrace' => [
                'description' => 'Open-air terrace tables under the trees.',
                'tables' => [
                    ['code' => 'T1', 'capacity' => 2, 'x_percent' => 25, 'y_percent' => 40],
                    ['code' => 'T2', 'capacity' => 4, 'x_percent' => 50, 'y_percent' => 38],
                    ['code' => 'T3', 'capacity' => 4, 'x_percent' => 75, 'y_percent' => 40],
                    ['code' => 'T4', 'capacity' => 6, 'x_percent' => 50, 'y_percent' => 72],
                ],
            ],
        ];

        foreach ($floors as $name => $data) {
            $floor = Floor::updateOrCreate(
                ['name' => $name],
                [
                    'description' => $data['description'],
                    'is_active' => true,
                ],
            );

            foreach ($data['tables'] as $table) {
                CafeTable::updateOrCreate(
                    ['floor_id' => $floor->id, 'code' => $table['code']],
                    [
                        'capacity' => $table['capacity'],
                        'shape' => $table['shape'] ?? 'round',
                        'x_percent' => $table['x_percent'],
                        'y_percent' => $table['y_percent'],
                        'is_active' => true,
                    ],
                );
            }
        }
    }
}
