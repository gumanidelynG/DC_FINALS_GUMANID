<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['user', 'highestBid'])
            ->where('status', 'active')
            ->orderBy('end_time', 'asc')
            ->paginate(12);

        return response()->json($items);
    }

    public function show(Item $item)
    {
        $item->load(['user', 'bids.user', 'highestBid']);
        
        return response()->json($item);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'starting_price' => 'required|numeric|min:0.01',
            'buy_now_price' => 'nullable|numeric|gt:starting_price',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
            'image' => 'nullable|string',
        ]);

        $item = Item::create(array_merge($validated, [
            'current_price' => $validated['starting_price'],
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]));

        return response()->json($item, 201);
    }

    public function update(Request $request, Item $item)
    {
        $this->authorize('update', $item);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'starting_price' => 'required|numeric|min:0.01',
            'buy_now_price' => 'nullable|numeric|gt:starting_price',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'image' => 'nullable|string',
            'status' => 'sometimes|in:pending,active,ended,sold',
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        $item->delete();

        return response()->json(null, 204);
    }

    public function userItems()
    {
        $items = Item::where('user_id', Auth::id())
            ->with(['bids', 'highestBid'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return response()->json($items);
    }

    // Admin methods
    public function adminIndex()
    {
        $items = Item::with(['user', 'bids', 'highestBid'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return response()->json($items);
    }

    public function adminShow(Item $item)
    {
        $item->load(['user', 'bids.user', 'highestBid', 'winner']);

        return response()->json($item);
    }

    public function adminUpdate(Request $request, Item $item)
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'sometimes|required|string',
            'starting_price' => 'sometimes|required|numeric|min:0.01',
            'current_price' => 'sometimes|required|numeric|min:0',
            'buy_now_price' => 'nullable|numeric|gt:starting_price',
            'start_time' => 'sometimes|required|date',
            'end_time' => 'sometimes|required|date|after:start_time',
            'image' => 'nullable|string',
            'status' => 'sometimes|in:pending,active,ended,sold',
            'winner_id' => 'nullable|exists:users,id',
        ]);

        $item->update($validated);

        return response()->json($item);
    }

    public function adminDestroy(Item $item)
    {
        $item->delete();

        return response()->json(null, 204);
    }
}
