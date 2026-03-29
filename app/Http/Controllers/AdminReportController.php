<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Report;

class AdminReportController extends Controller
{
    public function index()
    {
        $reports = Report::with('user')->latest()->get();
        return view('admin.dashboard', compact('reports'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'status' => 'required|in:pending,process,done',
        ]);

        $report->update(['status' => $request->status]);

        return redirect()->route('admin.dashboard')->with('success', 'Status laporan diperbarui!');
    }

    public function destroy(Report $report)
    {
        $report->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Laporan dihapus!');
    }
}
