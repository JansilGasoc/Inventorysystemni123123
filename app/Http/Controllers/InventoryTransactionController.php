<?php

namespace App\Http\Controllers;

use App\Models\InventoryTransaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InventoryTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = InventoryTransaction::with(['product', 'user'])
            ->latest()->paginate(10);

        return view('inventoryTransaction.index', [
            'transactions' => $transactions,
            'products' => Product::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:stock-in,expiry,damaged,sold',
            'stock_quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['transaction_date'] = now();

        // Direction: purchased increases stock, expiry/damaged decrease
        $validated['direction'] = $validated['type'] === 'stock-in'
            ? 'IN'
            : 'OUT';

        InventoryTransaction::create($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction recorded successfully.');
    }

    public function update(Request $request, InventoryTransaction $transaction)
    {
        $validated = $request->validate([
            'type' => 'required|in:stock-in,expiry,damaged,sold',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['transaction_date'] = now();

        // Direction: purchased increases stock, expiry/damaged decrease
        $validated['direction'] = $validated['type'] === 'stock-in'
            ? 'IN'
            : 'OUT';

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction recorded successfully.');
    }

    public function destroy(InventoryTransaction $transaction)
    {
        $transaction->delete();

        return redirect()->back()->with('success', 'Transaction deleted.');
    }
}
