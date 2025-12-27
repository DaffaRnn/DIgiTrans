<?php

namespace Database\Seeders;

use App\Models\Transaction;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $transactions = [
            ['total_amount' => 45000],
            ['total_amount' => 37000],
            ['total_amount' => 52000],
        ];

        foreach ($transactions as $trx) {
            Transaction::create($trx);
        }
    }
}
