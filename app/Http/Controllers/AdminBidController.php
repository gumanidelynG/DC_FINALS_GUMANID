<?php

namespace App\Http\Controllers;

use App\Models\Bid;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AdminBidController extends Controller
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
        $bids = Bid::with(['item', 'item.user', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return Inertia::render('Admin/Bids/Index', [
            'bids' => $bids,
        ]);
    }

    public function show(Bid $bid)
    {
        $bid->load(['item', 'item.user', 'user']);

        return Inertia::render('Admin/Bids/Show', [
            'bid' => $bid,
        ]);
    }

    public function edit(Bid $bid)
    {
        $bid->load(['item', 'item.user', 'user']);

        return Inertia::render('Admin/Bids/Edit', [
            'bid' => $bid,
        ]);
    }

    public function update(Request $request, Bid $bid)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'status' => 'required|in:active,withdrawn,won',
        ]);

        $bid->update($validated);

        return redirect()->route('admin.bids.show', $bid)
            ->with('success', 'Bid updated successfully!');
    }

    public function destroy(Bid $bid)
    {
        $bid->delete();

        return redirect()->route('admin.bids.index')
            ->with('success', 'Bid deleted successfully!');
    }
}
