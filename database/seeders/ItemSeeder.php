<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::where('role', 'user')->get();
        
        $items = [
            [
                'title' => 'Vintage Watch Collection',
                'description' => 'A rare collection of vintage watches from the 1960s. Includes brands like Rolex, Omega, and Seiko in excellent condition.',
                'starting_price' => 500.00,
                'current_price' => 750.00,
                'buy_now_price' => 2000.00,
                'image' => 'https://images.unsplash.com/photo-1523170335684-f042070fe1c7?w=400&h=300&fit=crop',
                'start_time' => now()->subDays(2),
                'end_time' => now()->addDays(5),
                'status' => 'active',
            ],
            [
                'title' => 'Antique Furniture Set',
                'description' => 'Beautiful Victorian-era dining set with table and 6 chairs. Hand-carved details and original upholstery.',
                'starting_price' => 1200.00,
                'current_price' => 1500.00,
                'buy_now_price' => 3500.00,
                'image' => 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?w=400&h=300&fit=crop',
                'start_time' => now()->subDays(1),
                'end_time' => now()->addDays(3),
                'status' => 'active',
            ],
            [
                'title' => 'Modern Art Painting',
                'description' => 'Original abstract painting by emerging artist. Mixed media on canvas, 24x36 inches.',
                'starting_price' => 300.00,
                'current_price' => 450.00,
                'buy_now_price' => 800.00,
                'image' => 'https://images.unsplash.com/photo-1578301978162-7aae4d755744?w=400&h=300&fit=crop',
                'start_time' => now()->subHours(6),
                'end_time' => now()->addDays(2),
                'status' => 'active',
            ],
            [
                'title' => 'Classic Car Parts',
                'description' => 'Collection of rare classic car parts for 1967 Mustang. Includes engine components and body panels.',
                'starting_price' => 800.00,
                'current_price' => 800.00,
                'buy_now_price' => 1500.00,
                'image' => 'https://images.unsplash.com/photo-1489824904134-891ab64532f1?w=400&h=300&fit=crop',
                'start_time' => now()->addHours(2),
                'end_time' => now()->addDays(7),
                'status' => 'pending',
            ],
            [
                'title' => 'Rare Book Collection',
                'description' => 'First edition books from famous authors. Includes signed copies and limited editions.',
                'starting_price' => 200.00,
                'current_price' => 350.00,
                'buy_now_price' => 600.00,
                'image' => 'https://images.unsplash.com/photo-1507842217343-583f20270319?w=400&h=300&fit=crop',
                'start_time' => now()->subDays(3),
                'end_time' => now()->subHours(1),
                'status' => 'ended',
            ],
        ];

        foreach ($items as $item) {
            Item::create(array_merge($item, [
                'user_id' => $users->random()->id,
            ]));
        }
    }
}
