<?php

namespace App\Http\Controllers;

use App\Models\PlatformMetric;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Fetch all metrics ordered by latest
        $metrics = PlatformMetric::orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('metrics'));
    }

    public function storeMetric(Request $request)
    {
        $validated = $request->validate([
            'platform' => 'required|string',
            'title' => 'nullable|string',
            'publish_date' => 'nullable|date',
            'content_type' => 'nullable|string',
            'url' => 'nullable|url',
            'views' => 'nullable|numeric',
            'interactions' => 'nullable|numeric',
            'likes' => 'nullable|numeric',
            'comments' => 'nullable|numeric',
            'subscribers' => 'nullable|numeric',
        ]);

        // Convert nulls to 0 for numeric fields
        $validated['views'] = $validated['views'] ?? 0;
        $validated['interactions'] = $validated['interactions'] ?? 0;
        $validated['likes'] = $validated['likes'] ?? 0;
        $validated['comments'] = $validated['comments'] ?? 0;
        $validated['subscribers'] = $validated['subscribers'] ?? 0;

        PlatformMetric::create($validated);

        return redirect()->route('dashboard')->with('success', ucfirst($validated['platform']) . ' metrics have been updated in the database.');
    }
}
