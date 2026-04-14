<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bid;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BidController extends Controller
{
    public function index(Item $item)
    {
        $bids = $item->bids()
            ->with('user')
            ->orderBy('amount', 'desc')
            ->paginate(20);

        return response()->json($bids);
    }

    public function store(Request $request, Item $item)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        if (!$item->isActive()) {
            return response()->json(['error' => 'This auction is not active.'], 403);
        }

        if ($item->user_id === Auth::id()) {
            return response()->json(['error' => 'You cannot bid on your own item.'], 403);
        }

        if ($validated['amount'] <= $item->current_price) {
            return response()->json(['error' => 'Bid amount must be higher than current price.'], 403);
        }

        $bid = Bid::create([
            'amount' => $validated['amount'],
            'status' => 'active',
            'item_id' => $item->id,
            'user_id' => Auth::id(),
        ]);

        $item->update(['current_price' => $validated['amount']]);

        return response()->json($bid, 201);
    }

    public function update(Request $request, Bid $bid)
    {
        $this->authorize('update', $bid);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'status' => 'sometimes|in:active,withdrawn',
        ]);

        $bid->update($validated);

        return response()->json($bid);
    }

    public function destroy(Bid $bid)
    {
        $this->authorize('delete', $bid);

        $bid->delete();

        return response()->json(null, 204);
    }

    public function userBids()
    {
        $bids = Bid::where('user_id', Auth::id())
            ->with(['item', 'item.user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($bids);
    }

    // Admin methods
    public function adminIndex()
    {
        $bids = Bid::with(['item', 'item.user', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($bids);
    }

    public function adminShow(Bid $bid)
    {
        $bid->load(['item', 'item.user', 'user']);

        return response()->json($bid);
    }

    public function adminUpdate(Request $request, Bid $bid)
    {
        $validated = $request->validate([
            'amount' => 'sometimes|required|numeric|min:0.01',
            'status' => 'sometimes|in:active,withdrawn,won',
        ]);

        $bid->update($validated);

        return response()->json($bid);
    }

    public function adminDestroy(Bid $bid)
    {
        $bid->delete();

        return response()->json(null, 204);
    }
}
