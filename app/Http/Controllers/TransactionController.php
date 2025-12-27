<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\DetailTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('transaction.index', compact('products'), ['title' => 'Transaction']);
    }

    public function store(Request $request)
    {
        // Expecting AJAX (JSON) submission. Validate structure.
        $request->validate([
            'total_amount' => 'required|numeric|min:0',
            'buyer_amount' => 'required|numeric|min:0',
            'products'     => 'required|json',
        ]);

        $products = json_decode($request->products, true);
        if (!is_array($products) || count($products) === 0) {
            throw ValidationException::withMessages(['products' => 'No products in cart.']);
        }

        // Validate that subtotal matches totals to avoid client tampering
        $calcTotal = 0;
        foreach ($products as $p) {
            if (!isset($p['id'], $p['quantity'], $p['subtotal'])) {
                throw ValidationException::withMessages(['products' => 'Invalid product payload.']);
            }
            $calcTotal += floatval($p['subtotal']);
        }

        // Compare server calc and client total (toleransi kecil)
        if (abs($calcTotal - floatval($request->total_amount)) > 0.01) {
            throw ValidationException::withMessages(['total_amount' => 'Total mismatch.']);
        }

        if (floatval($request->buyer_amount) < floatval($request->total_amount)) {
            throw ValidationException::withMessages(['buyer_amount' => 'Buyer amount is less than total.']);
        }

        // All checks passed -> save in DB
        DB::beginTransaction();
        try {
            $transaction = Transaction::create([
                'total_amount' => $request->total_amount,
            ]);

            foreach ($products as $item) {
                DetailTransaction::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $item['id'],
                    'quantity'       => (int) $item['quantity'],
                    'subtotal'       => $item['subtotal'],
                ]);
            }

            DB::commit();

            $change = floatval($request->buyer_amount) - floatval($request->total_amount);

            // If AJAX, return JSON with details
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success'        => true,
                    'transaction_id' => $transaction->id,
                    'total'          => $transaction->total_amount,
                    'buyer_amount'   => (float)$request->buyer_amount,
                    'change'         => $change,
                ]);
            }

            // fallback for non-AJAX (redirect)
            return redirect()->route('transaction.index')->with('success', 'Transaksi Berhasil!');
        } catch (\Throwable $e) {
            DB::rollBack();
            // If AJAX, send error JSON
            if ($request->expectsJson() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to save transaction.',
                    'error' => $e->getMessage(),
                ], 500);
            }
            // otherwise redirect back with error
            return back()->with('error', 'Gagal Menyimpan Transaksi.');
        }
    }
}
