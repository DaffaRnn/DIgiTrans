<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::withCount('detailTransactions')->latest();

        // FILTER TANGGAL
        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        // PAGINATION
        $transactions = $query->paginate(10);

        return view('history.index', [
            'title' => 'History',
            'transactions' => $transactions
        ]);
    }

    public function show($id)
    {
        $transaction = Transaction::with(['detailTransactions.product'])
            ->findOrFail($id);

        return response()->json($transaction);
    }
}
