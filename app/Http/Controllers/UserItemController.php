<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\Category;
use App\Models\Claim;
use Illuminate\Support\Facades\Auth;

class UserItemController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();
        $items = Item::where('user_id', $userId)->get();

        $stats = [
            'total' => $items->count(),
            'active' => $items->where('status', 'active')->count(),
            'claimed' => $items->where('status', 'claimed')->count(),
            'closed' => $items->where('status', 'closed')->count(),
        ];

        $recentItems = Item::where('user_id', $userId)->with('category')->latest()->take(5)->get();
        $pendingClaims = Claim::whereHas('item', fn($q) => $q->where('user_id', $userId))
            ->where('status', 'pending')
            ->with(['item', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact('stats', 'recentItems', 'pendingClaims'));
    }

    public function feed(Request $request)
    {
        $query = Item::query()->with(['user', 'category']);

        // Filter by type
        if ($request->type && in_array($request->type, ['lost', 'found'])) {
            $query->where('type', $request->type);
        }

        // Filter by category
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        $items = $query->latest()->get();
        $categories = Category::all();

        return view('user.items.feed', compact('items', 'categories'));
    }

    public function myItems()
    {
        $items = Item::where('user_id', Auth::id())->with('category')->latest()->get();
        return view('user.items.index', compact('items'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('user.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type' => 'required|in:lost,found',
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|string|max:255',
            'date_occurred' => 'required|date|before_or_equal:today',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'contact_info' => 'nullable|string|max:255',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
        }

        Item::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'type' => $request->type,
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'date_occurred' => $request->date_occurred,
            'image_path' => $imagePath,
            'contact_info' => $request->contact_info,
            'status' => 'active',
        ]);

        return redirect()->route('user.items.index')->with('success', 'Laporan berhasil dikirim!');
    }

    public function show(Item $item)
    {
        $item->load(['user', 'category', 'claims.user']);
        $userHasClaimed = $item->claims()->where('user_id', Auth::id())->exists();

        return view('user.items.show', compact('item', 'userHasClaimed'));
    }

    public function claim(Request $request, Item $item)
    {
        $request->validate([
            'message' => 'required|string|min:10',
        ]);

        // Prevent self-claim
        if ($item->user_id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa mengklaim barang milikmu sendiri.');
        }

        // Prevent duplicate claim
        $existing = Claim::where('item_id', $item->id)->where('user_id', Auth::id())->first();
        if ($existing) {
            return back()->with('error', 'Kamu sudah pernah mengajukan klaim untuk barang ini.');
        }

        Claim::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Klaim berhasil diajukan! Tunggu verifikasi dari admin.');
    }
}
