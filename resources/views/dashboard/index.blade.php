<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="p-6">
        <h2 class="text-2xl font-semibold -mt-3 mb-6 text-gray-700">Beranda</h2>

        {{-- SUMMARY CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
            {{-- Transaksi Harian --}}
            <div class="bg-white shadow rounded-2xl p-4 text-center max-w-70 max-h-26">
                <p class="text-3xl font-medium text-gray-800">
                    {{ isset($transactionsToday) ? $transactionsToday : (isset($transactionToday) ? $transactionToday : 0) }}
                    <span class="text-sm">/ hari</span>
                </p>
                <hr class="mt-3 mb-1 -mx-4 border-t-3 border-gray-300">
                <p class="text-blue-600 text-start font-semibold">Transaksi Harian</p>
            </div>

            {{-- Pendapatan Hari Ini --}}
            <div class="bg-white shadow rounded-2xl p-4 text-center max-w-70 max-h-26">
                <p class="text-3xl font-medium text-gray-800">
                    <span class="text-sm">Rp. </span>
                    {{ number_format(isset($todayRevenue) ? $todayRevenue : (isset($revenueToday) ? $revenueToday : 0), 0, ',', '.') }}
                </p>
                <hr class="mt-3 mb-1 -mx-4 border-t-3 border-gray-300">
                <p class="text-blue-600 text-start font-semibold">Pendapatan Hari Ini</p>
            </div>

            {{-- Total Transaksi --}}
            <div class="bg-blue-600 shadow rounded-2xl p-4 text-center max-w-70 max-h-26">
                <p class="text-3xl font-medium text-white">
                    {{ isset($totalTransactions) ? $totalTransactions : 0 }}
                    <span class="text-sm">total</span>
                </p>
                <hr class="mt-3 mb-1 -mx-4 border-t-3 border-white">
                <p class="text-white text-start font-semibold">Total Transaksi</p>
            </div>

            {{-- Total Pendapatan --}}
            <div class="bg-blue-600 shadow rounded-2xl p-4 text-center max-w-70 max-h-26">
                <p class="text-3xl font-medium text-white">
                    <span class="text-sm">Rp. </span>
                    {{ number_format(isset($totalRevenue) ? $totalRevenue : 0, 0, ',', '.') }}
                </p>
                <hr class="mt-3 mb-1 -mx-4 border-t-3 border-white">
                <p class="text-white text-start font-semibold">Total Pendapatan</p>
            </div>
        </div>

        {{-- TABLES --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-16">

            {{-- PENJUALAN PER TANGGAL (rekap per produk, filterable) --}}
            <div class="max-w-156">
                <form method="GET" class="mb-2">
                    <div class="flex items-center mt-4 mb-4">
                        <h2 class="font-medium">Penjualan per Tanggal :</h2>

                        <input
                            type="date"
                            name="date"
                            value="{{ isset($filterDate) ? $filterDate : (request('date') ?? '') }}"
                            class="border rounded p-2 text-sm ms-2 h-6 bg-white shadow-sm"
                            onchange="this.form.submit()"
                        >

                        @if(isset($filterDate) && $filterDate)
                            <a href="{{ route('dashboard.index') }}" class="ms-3 text-sm text-gray-500">Reset</a>
                        @endif
                    </div>
                </form>

                <div class="overflow-hidden rounded-2xl shadow">
                    <table class="table-auto w-full text-sm border border-gray-200">
                        <thead>
                            <tr class="bg-blue-600 text-white">
                                <th class="pl-12 text-left rounded-tl-2xl">Nama Produk</th>
                                <th class="p-3 border-x-3 border-white text-center">Terjual</th>
                                <th class="p-3 text-center rounded-tr-2xl">Total Pendapatan</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white font-medium">
                            @php $subtotal = 0; @endphp

                            {{-- Expect: $salesByDate OR $productsSummary (controller may send either) --}}
                            @php
                                $rows = collect();
                                if (isset($salesByDate)) {
                                    $rows = collect($salesByDate);
                                } elseif (isset($productsSummary)) {
                                    $rows = collect($productsSummary);
                                } elseif (isset($productsSummaryRaw)) {
                                    $rows = collect($productsSummaryRaw);
                                }
                                // fallback: if controller sent productTotals, use that when no filter
                                if ($rows->isEmpty() && isset($productTotals)) {
                                    $rows = collect($productTotals);
                                }
                            @endphp

                            @forelse ($rows as $row)
                                {{-- Support multiple data shapes:
                                     - $row->product->name / $row->product_name
                                     - $row->total_quantity / $row->total_qty / $row->total_quantity
                                --}}
                                @php
                                    $productName = data_get($row, 'product.name') ?? data_get($row, 'product_name') ?? data_get($row, 'name') ?? '-';
                                    $qty = (int)(data_get($row, 'total_quantity') ?? data_get($row, 'total_qty') ?? data_get($row, 'total') ?? 0);
                                    $revenue = (float)(data_get($row, 'total_revenue') ?? data_get($row, 'total_subtotal') ?? data_get($row, 'total_revenue_sum') ?? 0);
                                    $subtotal += $revenue;
                                @endphp

                                <tr class="border-b-3 border-gray-200 hover:bg-gray-100 transition">
                                    <td class="pl-12">{{ $productName }}</td>
                                    <td class="p-3 border-x-3 border-gray-300 text-center">{{ $qty }}</td>
                                    <td class="p-3 text-center">Rp. {{ number_format($revenue, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-gray-500">
                                        Tidak ada data (produk/penjualan).
                                    </td>
                                </tr>
                            @endforelse

                            {{-- Subtotal --}}
                            <tr class="font-bold bg-gray-50 hover:bg-gray-100 transition">
                                <td class="p-3 text-right rounded-bl-2xl">Subtotal</td>
                                <td class="border-r-3 border-gray-300"></td>
                                <td class="p-3 text-center rounded-br-2xl">Rp. {{ number_format($subtotal, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- PRODUK TERJUAL (ALL TIME) - product list always present even if qty=0 --}}
            <div class="max-w-156">
                <h2 class="font-medium mt-4 mb-4">Produk Terjual</h2>

                <div class="overflow-hidden rounded-2xl shadow">
                    <table class="table-auto w-full text-sm border border-gray-200">
                        <thead>
                            <tr class="bg-blue-600 text-white">
                                <th class="p-3 text-center border-e-3 border-white rounded-tl-2xl">No</th>
                                <th class="p-3 text-left">Nama Produk</th>
                                <th class="p-3 text-center border-s-3 border-white rounded-tr-2xl">Total Terjual</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white font-medium">
                            @php
                                // prefer explicit all-time dataset if provided by controller (productTotals),
                                // otherwise fallback to $productTotals or $productsSummary (best-effort).
                                if (isset($productTotals)) {
                                    $allRows = collect($productTotals);
                                } elseif (isset($productTotalsAll)) {
                                    $allRows = collect($productTotalsAll);
                                } elseif (isset($productTotalsRaw)) {
                                    $allRows = collect($productTotalsRaw);
                                } elseif (isset($productTotals) == false && isset($productsSummary)) {
                                    // controller may have provided productsSummary as all-time when no date filter
                                    $allRows = collect($productsSummary);
                                } else {
                                    $allRows = collect();
                                }
                            @endphp

                            @if($allRows->isEmpty() && isset($productTotalsRawAll))
                                @php $allRows = collect($productTotalsRawAll); @endphp
                            @endif

                            @forelse($allRows as $idx => $p)
                                @php
                                    $pName = data_get($p, 'product.name') ?? data_get($p, 'product_name') ?? data_get($p, 'name') ?? '-';
                                    $pQty  = (int)(data_get($p, 'total_quantity') ?? data_get($p, 'total_qty') ?? data_get($p, 'total') ?? 0);
                                @endphp
                                <tr class="border-b-3 border-gray-200 hover:bg-gray-100 transition">
                                    <td class="p-3 text-center border-e-3 border-gray-300">{{ $idx + 1 }}</td>
                                    <td class="p-3">{{ $pName }}</td>
                                    <td class="p-3 text-center border-s-3 border-gray-300">{{ $pQty }} pcs</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-gray-500">Belum ada produk</td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-layout>
