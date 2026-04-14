<?php

namespace Database\Seeders;

use App\Models\Bid;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BidSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = Item::all();
        $users = User::where('role', 'user')->get();

        foreach ($items as $item) {
            if ($item->status === 'active' && $item->current_price > $item->starting_price) {
                $numBids = rand(2, 5);
                $currentBid = $item->starting_price;
                
                for ($i = 0; $i < $numBids; $i++) {
                    $bidAmount = $currentBid + rand(50, 200);
                    $currentBid = $bidAmount;
                    
                    Bid::create([
                        'amount' => $bidAmount,
                        'status' => 'active',
                        'item_id' => $item->id,
                        'user_id' => $users->random()->id,
                    ]);
                }
            }
        }
    }
}
