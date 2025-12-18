<?php

namespace App\Http\Controllers;

use App\Models\Distribution;
use App\Models\Harvest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistributionController extends Controller
{
public function index()
    {
        $user = Auth::user();
        
        if ($user->isPengepul()) {
            $distributions = $user->distributions()->get();
        } else {
            $distributions = Distribution::all();
        }

        return view('distribution.index', compact('distributions'));
    }

    public function create()
    {
        if (!Auth::user()->isPengepul()) {
            return redirect('dashboard')->with('error', 'Hanya pengepul yang bisa membuat distribusi.');
        }

        $harvests = Harvest::where('status', 'ready')->get();
        return view('distribution.create', compact('harvests'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'harvest_id' => 'required|exists:harvests,id',
            'quantity_distributed' => 'required|numeric|min:0.1',
            'distribution_date' => 'required|date',
            'location_pickup' => 'required|string|max:255',
            'location_delivery' => 'required|string|max:255',
            'notes' => 'nullable|string|max:500',
            'price_per_unit' => 'required|numeric|min:0',
        ]);

        $harvest = Harvest::findOrFail($validated['harvest_id']);

        if ($validated['quantity_distributed'] > $harvest->quantity) {
            return back()->with('error', 'Jumlah distribusi melebihi stok yang tersedia.');
        }

        $validated['collector_id'] = Auth::id();
        $validated['status'] = 'pending';

        $distribution = Distribution::create($validated);

        // Update harvest status if all distributed
        $remaining = $harvest->quantity - $validated['quantity_distributed'];
        if ($remaining <= 0) {
            $harvest->update(['status' => 'distributed']);
        }

        return redirect('distribution')->with('success', 'Distribusi berhasil dibuat!');
    }

    public function show($id)
    {
        $distribution = Distribution::findOrFail($id);
        return view('distribution.show', compact('distribution'));
    }

    public function edit($id)
    {
        $distribution = Distribution::findOrFail($id);

        if ($distribution->collector_id !== Auth::id()) {
            return redirect('distribution')->with('error', 'Anda tidak bisa mengedit data ini.');
        }

        $harvests = Harvest::where('status', 'ready')->get();
        return view('distribution.edit', compact('distribution', 'harvests'));
    }

    public function update(Request $request, $id)
    {
        $distribution = Distribution::findOrFail($id);

        if ($distribution->collector_id !== Auth::id()) {
            return redirect('distribution')->with('error', 'Anda tidak bisa mengupdate data ini.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_transit,delivered',
            'notes' => 'nullable|string|max:500',
        ]);

        $distribution->update($validated);

        return redirect('distribution')->with('success', 'Status distribusi berhasil diupdate!');
    }

    public function updateStatus(Request $request, $id)
    {
        $distribution = Distribution::findOrFail($id);

        if ($distribution->collector_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,in_transit,delivered',
        ]);

        $distribution->update($validated);

        return response()->json(['success' => true, 'message' => 'Status updated successfully']);
    }

    public function destroy($id)
    {
        $distribution = Distribution::findOrFail($id);

        if ($distribution->collector_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return redirect('distribution')->with('error', 'Anda tidak bisa menghapus data ini.');
        }

        $distribution->delete();

        return redirect('distribution')->with('success', 'Distribusi berhasil dihapus!');
    }
}

