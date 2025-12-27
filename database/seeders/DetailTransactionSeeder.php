<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Database\Seeder;
use App\Models\DetailTransaction;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DetailTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();
        $transactions = Transaction::all();

        foreach ($transactions as $trx) {
            // Random 1–3 products per transaction
            $randomProducts = $products->random(rand(1, 3));

            foreach ($randomProducts as $product) {
                $qty = rand(1, 3);
                $subtotal = $product->price * $qty;

                DetailTransaction::create([
                    'transaction_id' => $trx->id,
                    'product_id'     => $product->id,
                    'quantity'       => $qty,
                    'subtotal'       => $subtotal,
                ]);
            }
        }
    }
}
