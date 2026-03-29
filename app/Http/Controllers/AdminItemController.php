<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Claim;

class AdminItemController extends Controller
{
    public function index()
    {
        $items = Item::with(['user', 'category'])->latest()->get();
        $pendingClaims = Claim::where('status', 'pending')->with(['item', 'user'])->latest()->get();

        $stats = [
            'total' => $items->count(),
            'lost' => $items->where('type', 'lost')->count(),
            'found' => $items->where('type', 'found')->count(),
            'active' => $items->where('status', 'active')->count(),
            'claimed' => $items->where('status', 'claimed')->count(),
            'closed' => $items->where('status', 'closed')->count(),
            'pending_claims' => $pendingClaims->count(),
        ];

        return view('admin.dashboard', compact('items', 'pendingClaims', 'stats'));
    }

    public function updateStatus(Request $request, Item $item)
    {
        $request->validate([
            'status' => 'required|in:active,claimed,closed',
        ]);

        $item->update(['status' => $request->status]);

        return redirect()->route('admin.dashboard')->with('success', 'Status item diperbarui!');
    }

    public function approveClaim(Claim $claim)
    {
        $claim->update(['status' => 'approved']);
        $claim->item->update(['status' => 'claimed']);

        // Reject all other pending claims for this item
        Claim::where('item_id', $claim->item_id)
            ->where('id', '!=', $claim->id)
            ->where('status', 'pending')
            ->update(['status' => 'rejected']);

        return redirect()->route('admin.dashboard')->with('success', 'Klaim disetujui! Barang ditandai sebagai diklaim.');
    }

    public function rejectClaim(Claim $claim)
    {
        $claim->update(['status' => 'rejected']);

        return redirect()->route('admin.dashboard')->with('success', 'Klaim ditolak.');
    }

    public function destroy(Item $item)
    {
        $item->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Item dihapus!');
    }
}
