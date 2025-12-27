<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="p-6">
        <h2 class="text-2xl font-semibold -mt-3 mb-6 text-gray-700">Pilih Pesanan</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            {{-- Left: Product List --}}
            <div class="md:col-span-2 rounded-xl overflow-y-auto no-scrollbar p-1 h-[560px]">
                <div class="space-y-4">
                    @foreach ($products as $product)
                        <div class="flex items-center justify-between bg-white rounded-xl drop-shadow p-4 product-row"
                             data-id="{{ $product->id }}"
                             data-name="{{ addslashes($product->name) }}"
                             data-desc="{{ addslashes($product->desc) }}"
                             data-price="{{ $product->price }}"
                             data-image="{{ asset('storage/' . $product->image) }}">
                            <div class="flex items-center space-x-4">
                                <img src="{{ asset('storage/' . $product->image) }}" class="w-16 h-16 rounded-lg object-cover" alt="{{ $product->name }}">
                                <div class="px-2">
                                    <h3 class="font-semibold">{{ $product->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $product->desc }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-lg font-bold">Rp. {{ number_format($product->price) }}</p>
                            </div>

                            <div class="w-48 h-12 flex items-center justify-around me-18 rounded-full border-2 border-gray-200">
                                <button class="qty-decrease w-9 text-lg font-bold py-1 rounded-full bg-blue-600 hover:bg-blue-800 text-white">−</button>
                                <span class="qty-value w-14 text-center text-2xl font-bold py-1 mx-4 bg-gray-200 rounded-lg">0</span>
                                <button class="qty-increase w-9 text-lg font-bold py-1 rounded-full bg-blue-600 hover:bg-blue-800 text-white">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Right: Cart --}}
            <div id="cartPanel" class="bg-white rounded-xl shadow p-6 -mt-14 flex flex-col h-[610px]">
                <h2 class="text-lg font-semibold border-b-2 border-gray-300 -mx-6 px-6 -mt-2 pb-2">
                    Detail Pesanan :
                </h2>

                {{-- Cart Items (will be injected by JS) --}}
                <div id="cartItems" class="flex-1 overflow-y-auto no-scrollbar py-4 space-y-2 pr-2">
                    {{-- JS will populate items here --}}
                </div>

                {{-- Total + Button --}}
                <div class="p-4 shadow-md border-1 border-gray-300 rounded-lg">
                    <p class="text-sm font-semibold mb-2 border-b-2 border-gray-300 px-4 pb-2 -mt-2 -mx-4">Total Pembayaran :</p>
                    <p id="cartTotal" class="text-3xl font-medium py-2"><span class="text-lg">Rp.</span> 0</p>

                    <button id="checkoutBtn" class="mt-4 bg-blue-600 text-white py-2 w-full rounded-lg hover:bg-blue-700 transition" disabled>
                        Bayar
                    </button>
                </div>
            </div>

        </div>

    </div>

    {{-- Modal: Payment Input --}}
    <div id="paymentModal" class="hidden fixed inset-0 bg-black/40 flex justify-center items-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-[90%] sm:w-[420px] p-6 relative">
            <h3 class="text-lg font-semibold mb-3">Pembayaran</h3>

            <div class="mb-3">
                <label class="text-sm text-gray-600">Total</label>
                <div id="modalTotal" class="text-2xl font-bold py-2">Rp. 0</div>
            </div>

            <div class="mb-3">
                <label class="text-sm text-gray-600">Uang Pembeli</label>
                <input id="buyerAmount" type="number" min="0" class="w-full border rounded-lg p-2" placeholder="Masukkan jumlah uang yang diberikan" />
            </div>

            <div class="mb-3">
                <label class="text-sm text-gray-600">Kembalian</label>
                <div id="modalChange" class="text-xl font-semibold py-2">Rp. 0</div>
            </div>

            <div class="flex justify-end gap-2 mt-4">
                <button type="button" onclick="closePaymentModal()" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400">Batal</button>
                <button id="confirmPaymentBtn" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white">Konfirmasi Pembayaran</button>
            </div>
        </div>
    </div>

    {{-- Modal: Success --}}
    <div id="successModal" class="hidden fixed inset-0 bg-black/40 flex justify-center items-center z-50">
        <div class="bg-white rounded-xl shadow-lg w-[90%] sm:w-[360px] p-6 relative text-center">
            <h3 class="text-lg font-semibold mb-3">Transaksi Berhasil</h3>
            <p class="mb-2">Total: <span id="successTotal">Rp. 0</span></p>
            <p class="mb-4">Dibayar: <span id="successPaid">Rp. 0</span></p>
            <p class="mb-4">Kembalian: <span id="successChange">Rp. 0</span></p>

            <div class="flex justify-center mt-4">
                <button onclick="closeSuccessModal()" class="px-6 py-2 bg-blue-600 text-white rounded-lg">OK</button>
            </div>
        </div>
    </div>

    {{-- CSRF token for fetch --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- JS Cart Engine --}}
    <script>
        (function () {
            // Utilities
            function rupiahFormat(num) {
                return new Intl.NumberFormat('id-ID').format(num);
            }

            // DOM refs
            const productRows = document.querySelectorAll('.product-row');
            const cartItemsEl = document.getElementById('cartItems');
            const cartTotalEl = document.getElementById('cartTotal');
            const checkoutBtn = document.getElementById('checkoutBtn');

            // Payment modal refs
            const paymentModal = document.getElementById('paymentModal');
            const buyerAmountInput = document.getElementById('buyerAmount');
            const modalTotal = document.getElementById('modalTotal');
            const modalChange = document.getElementById('modalChange');
            const confirmPaymentBtn = document.getElementById('confirmPaymentBtn');

            // Success modal refs
            const successModal = document.getElementById('successModal');
            const successTotal = document.getElementById('successTotal');
            const successPaid = document.getElementById('successPaid');
            const successChange = document.getElementById('successChange');

            // Cart data: { productId: {id, name, price, qty, subtotal, image} }
            const cart = {};

            // Initialize product row event listeners
            productRows.forEach(row => {
                const id = row.dataset.id;
                const name = row.dataset.name;
                const price = parseFloat(row.dataset.price);
                const image = row.dataset.image;
                const decreaseBtn = row.querySelector('.qty-decrease');
                const increaseBtn = row.querySelector('.qty-increase');
                const qtySpan = row.querySelector('.qty-value');

                // helper to update qty span and cart
                function setQty(q) {
                    q = Math.max(0, parseInt(q) || 0);
                    qtySpan.textContent = q;
                    if (q === 0) {
                        delete cart[id];
                    } else {
                        cart[id] = {
                            id: parseInt(id),
                            name: name,
                            price: price,
                            qty: q,
                            subtotal: price * q,
                            image: image
                        };
                    }
                    renderCart();
                }

                increaseBtn.addEventListener('click', () => {
                    const current = parseInt(qtySpan.textContent) || 0;
                    setQty(current + 1);
                });

                decreaseBtn.addEventListener('click', () => {
                    const current = parseInt(qtySpan.textContent) || 0;
                    setQty(Math.max(0, current - 1));
                });
            });

            // render cart items
            function renderCart() {
                cartItemsEl.innerHTML = '';
                let total = 0;
                const keys = Object.keys(cart);
                if (keys.length === 0) {
                    cartItemsEl.innerHTML = '<p class="text-sm text-gray-500">Belum ada pesanan.</p>';
                } else {
                    keys.forEach(k => {
                        const it = cart[k];
                        total += Number(it.subtotal);

                        const item = document.createElement('div');
                        item.className = 'flex items-center justify-between shadow border-1 border-gray-300 rounded-lg p-2';

                        item.innerHTML = `
                            <div class="flex items-center space-x-2">
                                <img src="${it.image}" class="w-12 h-12 rounded-lg object-cover" />
                                <div>
                                    <p class="font-medium">${it.name}</p>
                                    <p class="text-xs text-gray-500">(Rp. ${rupiahFormat(it.price)}) x ${it.qty}</p>
                                </div>
                            </div>
                            <button data-id="${it.id}" class="remove-item flex rounded-full border border-gray-200 hover:bg-gray-200 text-red-500 p-2 me-2 shadow transition-all duration-200 ease-in-out">
                                <i class='bxr bx-trash text-md'></i>
                            </button>
                        `;
                        cartItemsEl.appendChild(item);
                    });
                }

                cartTotalEl.innerHTML = `<span class="text-lg">Rp.</span> ${rupiahFormat(total)}`;
                modalTotal.innerText = `Rp. ${rupiahFormat(total)}`;

                // enable/disable checkoutBtn
                checkoutBtn.disabled = (total === 0);

                // attach remove event listeners
                document.querySelectorAll('.remove-item').forEach(btn => {
                    btn.addEventListener('click', (e) => {
                        const pid = btn.dataset.id;
                        // reset qty shown on left product list
                        const row = document.querySelector(`.product-row[data-id='${pid}']`);
                        if (row) row.querySelector('.qty-value').textContent = '0';
                        delete cart[pid];
                        renderCart();
                    });
                });
            }

            // initial render
            renderCart();

            // Checkout button opens payment modal
            checkoutBtn.addEventListener('click', () => {
                // set modal fields
                const total = calculateTotal();
                modalTotal.innerText = `Rp. ${rupiahFormat(total)}`;
                buyerAmountInput.value = '';
                modalChange.innerText = `Rp. 0`;
                openPaymentModal();
            });

            function calculateTotal() {
                return Object.values(cart).reduce((acc, it) => acc + Number(it.subtotal), 0);
            }

            // Payment modal functions
            function openPaymentModal() {
                paymentModal.classList.remove('hidden');
                buyerAmountInput.focus();
            }
            window.closePaymentModal = function() {
                paymentModal.classList.add('hidden');
            }

            buyerAmountInput.addEventListener('input', () => {
                const buyer = parseFloat(buyerAmountInput.value || 0);
                const total = calculateTotal();
                const change = Math.max(0, buyer - total);
                modalChange.innerText = `Rp. ${rupiahFormat(change)}`;
            });

            // Confirm Payment -> send AJAX to backend
            confirmPaymentBtn.addEventListener('click', async () => {
                const total = calculateTotal();
                const buyer = parseFloat(buyerAmountInput.value || 0);
                if (buyer < total) {
                    alert('Uang pembeli kurang dari total.');
                    return;
                }
                // prepare payload
                const payload = {
                    total_amount: total,
                    buyer_amount: buyer,
                    products: JSON.stringify(Object.values(cart).map(it => ({
                        id: it.id,
                        quantity: it.qty,
                        subtotal: it.subtotal
                    })))
                };

                // disable button to prevent double submit
                confirmPaymentBtn.disabled = true;
                confirmPaymentBtn.innerText = 'Proses...';

                try {
                    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const response = await fetch("{{ route('transaction.store') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': token,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(payload)
                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Server error');
                    }

                    // show success modal with details
                    successTotal.innerText = `Rp. ${rupiahFormat(data.total)}`;
                    successPaid.innerText = `Rp. ${rupiahFormat(data.buyer_amount)}`;
                    successChange.innerText = `Rp. ${rupiahFormat(data.change)}`;

                    // close payment modal, open success modal
                    paymentModal.classList.add('hidden');
                    successModal.classList.remove('hidden');

                    // reset cart and UI
                    Object.keys(cart).forEach(pid => {
                        const row = document.querySelector(`.product-row[data-id='${pid}']`);
                        if (row) row.querySelector('.qty-value').textContent = '0';
                    });
                    for (const k in cart) delete cart[k];
                    renderCart();

                } catch (err) {
                    console.error(err);
                    alert('Gagal memproses transaksi: ' + (err.message || err));
                } finally {
                    confirmPaymentBtn.disabled = false;
                    confirmPaymentBtn.innerText = 'Konfirmasi Pembayaran';
                }
            });

            window.closeSuccessModal = function() {
                successModal.classList.add('hidden');
            };

        })();
    </script>
</x-layout>
