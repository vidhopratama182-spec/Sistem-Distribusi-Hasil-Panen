<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Distribution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
public function index()
    {
        $user = Auth::user();
        
        if ($user->isPetani()) {
            $transactions = Transaction::where('farmer_id', $user->id)->get();
        } elseif ($user->isPengepul()) {
            $transactions = Transaction::where('collector_id', $user->id)->get();
        } else {
            $transactions = Transaction::all();
        }

        return view('transaction.index', compact('transactions'));
    }

    public function create()
    {
        if (!Auth::user()->isPengepul()) {
            return redirect('dashboard')->with('error', 'Hanya pengepul yang bisa membuat transaksi.');
        }

        $distributions = Distribution::where('collector_id', Auth::id())
            ->where('status', 'delivered')
            ->get();

        return view('transaction.create', compact('distributions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'distribution_id' => 'required|exists:distributions,id',
            'amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|in:payment,refund',
            'payment_method' => 'required|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $distribution = Distribution::findOrFail($validated['distribution_id']);

        $validated['farmer_id'] = $distribution->harvest->farmer_id;
        $validated['collector_id'] = Auth::id();
        $validated['transaction_date'] = now();
        $validated['status'] = 'completed';

        $transaction = Transaction::create($validated);

        return redirect('transaction')->with('success', 'Transaksi berhasil dibuat!');
    }

    public function show($id)
    {
        $transaction = Transaction::findOrFail($id);
        return view('transaction.show', compact('transaction'));
    }

    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->collector_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return redirect('transaction')->with('error', 'Anda tidak bisa mengedit data ini.');
        }

        return view('transaction.edit', compact('transaction'));
    }

    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->collector_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return redirect('transaction')->with('error', 'Anda tidak bisa mengupdate data ini.');
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|in:payment,refund',
            'payment_method' => 'required|string|max:100',
            'status' => 'required|in:pending,completed,cancelled',
            'notes' => 'nullable|string|max:500',
        ]);

        $transaction->update($validated);

        return redirect('transaction')->with('success', 'Transaksi berhasil diupdate!');
    }

    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);

        if ($transaction->collector_id !== Auth::id() && !Auth::user()->isAdmin()) {
            return redirect('transaction')->with('error', 'Anda tidak bisa menghapus data ini.');
        }

        $transaction->delete();

        return redirect('transaction')->with('success', 'Transaksi berhasil dihapus!');
    }
}

