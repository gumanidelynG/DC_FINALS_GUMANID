<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AdminItemController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdmin()) {
                abort(403, 'Unauthorized action.');
            }
            return $next($request);
        });
    }

    public function index()
    {
        $items = Item::with(['user', 'bids', 'highestBid', 'winner'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Admin/Items/Index', [
            'items' => $items,
        ]);
    }

    public function show(Item $item)
    {
        $item->load(['user', 'bids.user', 'highestBid', 'winner']);

        return Inertia::render('Admin/Items/Show', [
            'item' => $item,
        ]);
    }

    public function edit(Item $item)
    {
        $item->load(['user', 'bids.user', 'highestBid', 'winner']);

        return Inertia::render('Admin/Items/Edit', [
            'item' => $item,
        ]);
    }

    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'starting_price' => 'required|numeric|min:0.01',
            'current_price' => 'required|numeric|min:0',
            'buy_now_price' => 'nullable|numeric|gt:starting_price',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
            'image' => 'nullable|string',
            'status' => 'required|in:pending,active,ended,sold',
            'winner_id' => 'nullable|exists:users,id',
        ]);

        $item->update($validated);

        return redirect()->route('admin.items.show', $item)
            ->with('success', 'Item updated successfully!');
    }

    public function destroy(Item $item)
    {
        $item->delete();

        return redirect()->route('admin.items.index')
            ->with('success', 'Item deleted successfully!');
    }
}
