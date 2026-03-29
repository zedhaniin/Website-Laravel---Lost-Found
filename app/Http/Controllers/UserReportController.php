<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class UserReportController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();
        $reports = Report::where('user_id', $userId)->get();
        
        $stats = [
            'total' => $reports->count(),
            'pending' => $reports->where('status', 'pending')->count(),
            'process' => $reports->where('status', 'process')->count(),
            'done' => $reports->where('status', 'done')->count(),
        ];

        return view('user.dashboard', compact('stats', 'reports'));
    }

    public function index()
    {
        // User can only see their own reports
        $reports = Report::where('user_id', Auth::id())->with('room')->latest()->get();
        return view('user.reports.index', compact('reports'));
    }

    public function create()
    {
        $rooms = Room::all();
        return view('user.reports.create', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'location' => 'required|string|max:255',
            'description' => 'required|string',
            'priority' => 'required|in:low,medium,high',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imagePath = $request->file('image')->store('reports', 'public');

        Report::create([
            'user_id' => Auth::id(),
            'room_id' => $request->room_id,
            'location' => $request->location,
            'description' => $request->description,
            'priority' => $request->priority,
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        return redirect()->route('user.reports.index')->with('success', 'Laporan berhasil dikirim!');
    }
}
