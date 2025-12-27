<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\DetailTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
{
    // ==========================
    // 1. FILTER TANGGAL (OPSIONAL)
    // ==========================
    $filterDate = $request->date;

    // Query dasar detail transaksi (joined product)
    $detailQuery = DetailTransaction::select(
            'product_id',
            DB::raw('SUM(quantity) as total_qty'),
            DB::raw('SUM(subtotal) as total_subtotal')
        )
        ->groupBy('product_id')
        ->with('product');

    if ($filterDate) {
        $detailQuery->whereDate('created_at', $filterDate);
    }

    $salesPerProduct = $detailQuery->get();

    // ==========================
    // 2. DATA CARD (SELALU BENAR)
    // ==========================

    // Pendapatan total (keseluruhan)
    $totalRevenue = DetailTransaction::sum('subtotal');

    // Pendapatan hari ini
    $todayRevenue = DetailTransaction::whereDate('created_at', now())->sum('subtotal');

    // Total transaksi keseluruhan
    $totalTransactions = Transaction::count();

    // Total transaksi hari ini
    $transactionsToday = Transaction::whereDate('created_at', now())->count();

    // ==========================
    // 3. PENYESUAIAN AGAR PRODUK SELALU MUNCUL
    // ==========================
    $products = Product::select('id', 'name', 'price')->get();

    $finalProductList = $products->map(function ($product) use ($salesPerProduct) {
        $match = $salesPerProduct->firstWhere('product_id', $product->id);

        return (object)[
            'product_id'     => $product->id,
            'name'           => $product->name,
            'price'          => $product->price,
            'total_qty'      => $match->total_qty ?? 0,
            'total_subtotal' => $match->total_subtotal ?? 0,
        ];
    });

    return view('dashboard.index', [
        'title'              => 'Dashboard',
        'filterDate'         => $filterDate,
        'productsSummary'    => $finalProductList,
        'totalRevenue'       => $totalRevenue,       // Card: total pendapatan
        'todayRevenue'       => $todayRevenue,       // Card: pendapatan hari ini
        'totalTransactions'  => $totalTransactions,  // Card: total transaksi
        'transactionsToday'  => $transactionsToday,  // Card: transaksi hari ini
    ]);
}

}
