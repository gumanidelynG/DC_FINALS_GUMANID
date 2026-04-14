<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['user', 'bids'])
            ->orderBy('end_time', 'asc')
            ->get();

        return Inertia::render('Items/Index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        return Inertia::render('Items/Create');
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

        return redirect()->route('items.show', $item)
            ->with('success', 'Item created successfully!');
    }

    public function show(Item $item)
    {
        $item->load(['user', 'bids.user']);

        return Inertia::render('Items/Show', [
            'item' => $item,
            'userBid' => Auth::check() ? $item->bids()->where('user_id', Auth::id())->first() : null,
        ]);
    }

    public function edit(Item $item)
    {
        $this->authorize('update', $item);

        return Inertia::render('Items/Edit', [
            'item' => $item,
        ]);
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
        ]);

        $item->update($validated);

        return redirect()->route('items.show', $item)
            ->with('success', 'Item updated successfully!');
    }

    public function destroy(Item $item)
    {
        $this->authorize('delete', $item);

        $item->delete();

        return redirect()->route('dashboard')
            ->with('success', 'Item deleted successfully!');
    }
}
