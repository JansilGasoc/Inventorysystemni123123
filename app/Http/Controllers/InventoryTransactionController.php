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
            'type' => 'required|in:stock-out,expiry',
            'quantity' => 'required|integer',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = Auth::id();
        $validated['transaction_date'] = now();

        InventoryTransaction::create($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Transaction recorded successfully.');
    }

    public function update(Request $request, InventoryTransaction $transaction)
    {
        $data = $request->validate([
            'quantity' => 'required|integer|min:0',
            'notes' => 'nullable|string',
        ]);

        $transaction->update($data);

        return redirect()->back()->with('success', 'Transaction updated.');
    }

    public function destroy(InventoryTransaction $transaction)
    {
        $transaction->delete();
        return redirect()->back()->with('success', 'Transaction deleted.');
    }
}
