<x-layout>

    <style>
        /* Wrapper pagination */
        .pagination {
            @apply flex justify-center mt-6 rounded-lg overflow-hidden;
        }

        /* Tombol pagination */
        .pagination a,
        .pagination span {
            @apply bg-white text-gray-700 border border-gray-300 px-4 py-2 hover:bg-gray-100 cursor-pointer;
        }

        /* Tombol aktif */
        .pagination .active span {
            @apply bg-gray-800 text-white border-gray-800;
        }

        /* Tombol disabled */
        .pagination .disabled span {
            @apply bg-gray-200 text-gray-400 cursor-not-allowed;
        }
    </style>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="p-6">
        <h2 class="text-2xl font-semibold -mt-3 mb-6 text-gray-700">Histori Transaksi</h2>

        {{-- Filter Tanggal --}}
        <form method="GET" action="{{ route('history.index') }}">
            <div class="flex items-center mb-4 mx-4">
                <h2 class="font-medium">Transaksi per Tanggal :</h2>
                <input 
                    type="date" 
                    name="date"
                    value="{{ request('date') }}"
                    class="border rounded p-2 text-sm ms-2 h-6 bg-white shadow-sm"
                    onchange="this.form.submit()"
                >
            </div>
        </form>

        <div class="mx-4">
            <div class="overflow-hidden rounded-2xl shadow">
                <table class="table-auto w-full text-sm border border-gray-200">
                    <thead>
                        <tr class="bg-blue-600 text-white">
                            <th class="p-3 text-center rounded-tl-2xl">No</th>
                            <th class="p-3 text-center border-x-3 border-white">Tanggal Transaksi</th>
                            <th class="p-3 text-center border-x-3 border-white">Waktu</th>
                            <th class="p-3 text-center border-x-3 border-white">Jumlah Beli</th>
                            <th class="p-3 text-center border-x-3 border-white">Total Harga</th>
                            <th class="p-3 text-center rounded-tr-2xl">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="bg-white font-medium">
                        @forelse($transactions as $index => $t)
                            <tr class="border-b-3 border-gray-200 hover:bg-gray-100 transition text-center">
                                
                                <td class="p-1.5">{{ $transactions->firstItem() + $index }}</td>

                                <td class="p-1.5 border-x-3 border-gray-300">
                                    {{ \Carbon\Carbon::parse($t->created_at)->translatedFormat('d F Y') }}
                                </td>

                                <td class="p-1.5">
                                    {{ \Carbon\Carbon::parse($t->created_at)->format('H:i:s') }}
                                </td>

                                <td class="p-1.5 border-x-3 border-gray-300">
                                    {{ $t->detail_transactions_count }} pcs
                                </td>

                                <td class="p-1.5">
                                    Rp {{ number_format($t->total_amount, 0, ',', '.') }}
                                </td>

                                <td class="p-1.5 border-s-3 border-gray-300">
                                    <button 
                                        onclick="openDetail({{ $t->id }})"
                                        class="cursor-pointer bg-blue-600 text-white py-1.5 px-2.5 rounded-lg hover:bg-blue-700 transition">
                                        Detail
                                    </button>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-gray-500">
                                    Tidak ada transaksi ditemukan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- PAGINATION --}}
            <div class="mt-4 ml-2">
                {{ $transactions->links() }}
            </div>

        </div>
     
    </div>

    <!-- Modal Detail Transaksi -->
    <div id="detailModal" class="fixed inset-0 backdrop-blur-sm bg-white/10 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6 relative">

            <!-- Tombol Close -->
            <button onclick="closeModal()" class="absolute top-3 right-3 text-gray-600 text-xl hover:text-black">
                ✕
            </button>

            <h2 class="text-xl font-semibold mb-4 text-gray-800">Detail Transaksi</h2>

            <div id="modalContent">
                <!-- Data AJAX ditampilkan di sini -->
            </div>

            <div class="mt-4 text-right">
                <button onclick="closeModal()" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function openDetail(id) {
            fetch(`/history/${id}`)
                .then(res => res.json())
                .then(data => {

                    let html = `
                        <div class="space-y-2">
                            <p><strong>Tanggal:</strong> ${new Date(data.created_at).toLocaleDateString()}</p>
                            <p><strong>Waktu:</strong> ${new Date(data.created_at).toLocaleTimeString()}</p>
                            <p><strong>Total Belanja:</strong> Rp ${Number(data.total_amount).toLocaleString('id-ID')}</p>
                            <p><strong>Total Item:</strong> ${data.detail_transactions.reduce((a,b)=>a+b.quantity,0)} pcs</p>
                        </div>

                        <h3 class="text-lg font-semibold mt-4 mb-2">Detail Barang:</h3>

                        <table class="w-full text-sm border">
                            <thead class="bg-gray-100">
                                <tr>
                                    <th class="p-2 border">Produk</th>
                                    <th class="p-2 border">Qty</th>
                                    <th class="p-2 border">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    data.detail_transactions.forEach(item => {
                        html += `
                            <tr>
                                <td class="p-2 border">${item.product.name}</td>
                                <td class="p-2 border text-center">${item.quantity}</td>
                                <td class="p-2 border">Rp ${Number(item.subtotal).toLocaleString('id-ID')}</td>
                            </tr>
                        `;
                    });

                    html += `</tbody></table>`;

                    document.getElementById('modalContent').innerHTML = html;
                    document.getElementById('detailModal').classList.remove('hidden');
                });
        }

        function closeModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }
    </script>


</x-layout>
