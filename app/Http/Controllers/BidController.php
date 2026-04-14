<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class BidController extends Controller
{
    public function index()
    {
        $bids = Bid::with(['item', 'user'])
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return Inertia::render('Bids/Index', [
            'bids' => $bids,
        ]);
    }

    public function create()
    {
        return Inertia::render('Bids/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if (!$item->isActive()) {
            return back()->withErrors(['amount' => 'This auction is not active.'])->withInput();
        }

        if ($item->user_id === Auth::id()) {
            return back()->withErrors(['amount' => 'You cannot bid on your own item.'])->withInput();
        }

        if ($validated['amount'] <= $item->current_price) {
            return back()->withErrors(['amount' => 'Bid amount must be higher than current price.'])->withInput();
        }

        $bid = Bid::create([
            'amount' => $validated['amount'],
            'status' => 'active',
            'item_id' => $item->id,
            'user_id' => Auth::id(),
        ]);

        $item->update(['current_price' => $validated['amount']]);

        return redirect()->route('items.show', $item)
            ->with('success', 'Bid placed successfully!');
    }

    public function show(Bid $bid)
    {
        $this->authorize('view', $bid);

        $bid->load(['item', 'user']);

        return Inertia::render('Bids/Show', [
            'bid' => $bid,
        ]);
    }

    public function edit(Bid $bid)
    {
        $this->authorize('update', $bid);

        return Inertia::render('Bids/Edit', [
            'bid' => $bid,
        ]);
    }

    public function update(Request $request, Bid $bid)
    {
        $this->authorize('update', $bid);

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ]);

        $bid->update($validated);

        return redirect()->route('bids.show', $bid)
            ->with('success', 'Bid updated successfully!');
    }

    public function destroy(Bid $bid)
    {
        $this->authorize('delete', $bid);

        $bid->delete();

        return redirect()->route('bids.index')
            ->with('success', 'Bid deleted successfully!');
    }

    public function withdraw(Bid $bid)
    {
        $this->authorize('withdraw', $bid);

        if ($bid->status !== 'active') {
            return back()->with('error', 'This bid cannot be withdrawn.');
        }

        $bid->update(['status' => 'withdrawn']);

        return back()->with('success', 'Bid withdrawn successfully!');
    }
}
