<?php

namespace App\Http\Controllers;

use App\Models\Harvest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HarvestController extends Controller
{


    public function index()
    {
        $user = Auth::user();
        
        if ($user->isPetani()) {
            $harvests = $user->harvests()->get();
        } else {
            $harvests = Harvest::all();
        }

        return view('harvest.index', compact('harvests'));
    }

    public function create()
    {
        if (!Auth::user()->isPetani()) {
            return redirect('dashboard')->with('error', 'Hanya petani yang bisa menambah hasil panen.');
        }

        return view('harvest.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_type' => 'required|string|max:100',
            'quantity' => 'required|numeric|min:0.1',
            'unit' => 'required|string|max:20',
            'harvest_date' => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'price_per_unit' => 'required|numeric|min:0',
        ]);

        $validated['farmer_id'] = Auth::id();
        $validated['status'] = 'ready';

        $harvest = Harvest::create($validated);

        return redirect('harvest')->with('success', 'Hasil panen berhasil ditambahkan!');
    }

    public function show($id)
    {
        $harvest = Harvest::findOrFail($id);
        return view('harvest.show', compact('harvest'));
    }

    public function edit($id)
    {
        $harvest = Harvest::findOrFail($id);

        if ($harvest->farmer_id !== Auth::id()) {
            return redirect('harvest')->with('error', 'Anda tidak bisa mengedit data ini.');
        }

        return view('harvest.edit', compact('harvest'));
    }

    public function update(Request $request, $id)
    {
        $harvest = Harvest::findOrFail($id);

        if ($harvest->farmer_id !== Auth::id()) {
            return redirect('harvest')->with('error', 'Anda tidak bisa mengupdate data ini.');
        }

        $validated = $request->validate([
            'product_type' => 'required|string|max:100',
            'quantity' => 'required|numeric|min:0.1',
            'unit' => 'required|string|max:20',
            'harvest_date' => 'required|date',
            'location' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'price_per_unit' => 'required|numeric|min:0',
        ]);

        $harvest->update($validated);

        return redirect('harvest')->with('success', 'Hasil panen berhasil diupdate!');
    }

    public function destroy($id)
    {
        $harvest = Harvest::findOrFail($id);

        if ($harvest->farmer_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return redirect('harvest')->with('error', 'Anda tidak bisa menghapus data ini.');
        }

        $harvest->delete();

        return redirect('harvest')->with('success', 'Hasil panen berhasil dihapus!');
    }
}

