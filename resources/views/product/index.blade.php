<x-layout>

    <x-slot:title>{{ $title }}</x-slot:title>

    <div class="p-6">

        <h2 class="text-2xl font-semibold -mt-3 mb-6 text-gray-700">Manajemen Produk</h2>

        <!-- Tombol Tambah Produk -->
        <button 
            onclick="openAddModal()" 
            class="bg-blue-600 text-white font-medium px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition mb-4">
            + Tambah Product
        </button>
    
        {{-- Product Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            
            @foreach ($products as $product)
                
            {{-- Product Card --}}
            <div class="bg-white p-4 rounded-xl shadow w-full flex items-start space-x-5">
                
                <!-- Gambar -->
                <img 
                    src="{{ asset('storage/' . $product->image) }}" 
                    class="w-20 h-20 rounded-xl object-cover"
                    alt="">

                <!-- Detail -->
                <div class="flex flex-col w-full">

                    <h2 class="font-semibold text-gray-800 text-lg">{{ $product->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $product->desc }}</p>

                    <p class="font-bold text-gray-900 mt-2">Rp. {{ number_format($product->price) }}</p>

                    <div class="flex space-x-3 mt-3">
                        
                        {{-- Hapus --}}
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button 
                                onclick="return confirm('Hapus produk ini?')" 
                                class="bg-red-600 text-white px-4 py-1.5 rounded-md text-sm hover:bg-red-700">
                                Hapus
                            </button>
                        </form>

                        {{-- Edit --}}
                        <button 
                            onclick="openEditModal({{ $product->id }}, '{{ $product->name }}', '{{ $product->desc }}', '{{ $product->price }}')"
                            class="bg-yellow-400 text-white px-4 py-1.5 rounded-md text-sm hover:bg-yellow-500">
                            Edit
                        </button>

                    </div>
                </div>
            </div>

            @endforeach
                
        </div>

    
        {{-- =========================== --}}
        {{-- Modal Tambah Produk --}}
        {{-- =========================== --}}
        <div id="addModal" class="hidden fixed inset-0 bg-black/40 flex justify-center items-center z-50">
            <div class="bg-white rounded-xl shadow-lg w-[90%] sm:w-[400px] p-6 relative">
                <h2 class="text-lg font-semibold mb-4">Tambah Produk</h2>

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Nama Produk</label>
                        <input name="name" type="text" required class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Masukkan nama produk">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Deskripsi</label>
                        <input name="desc" type="text" required class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Masukkan deskripsi singkat">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Harga</label>
                        <input name="price" type="number" required class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Masukkan harga">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Gambar</label>
                        <input name="image" type="file" required class="w-full mt-1 border rounded-lg p-2 focus:ring focus:ring-blue-200">
                    </div>

                    <div class="flex justify-end mt-4 space-x-2">
                        <button type="button" onclick="closeAddModal()" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-700">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white">Simpan</button>
                    </div>
                </form>
            </div>
        </div>



        {{-- =========================== --}}
        {{-- Modal Edit Produk --}}
        {{-- =========================== --}}
        <div id="editModal" class="hidden fixed inset-0 bg-black/40 flex justify-center items-center z-50">
            <div class="bg-white rounded-xl shadow-lg w-[90%] sm:w-[400px] p-6 relative">

                <h2 class="text-lg font-semibold mb-4">Edit Produk</h2>

                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Nama Produk</label>
                        <input id="editName" name="name" type="text" required class="w-full mt-1 border rounded-lg p-2">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Deskripsi</label>
                        <input id="editDesc" name="desc" type="text" required class="w-full mt-1 border rounded-lg p-2">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Harga</label>
                        <input id="editPrice" name="price" type="number" required class="w-full mt-1 border rounded-lg p-2">
                    </div>

                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-600">Gambar Baru (Opsional)</label>
                        <input id="editImage" name="image" type="file" class="w-full mt-1 border rounded-lg p-2">
                    </div>

                    <div class="flex justify-end mt-4 space-x-2">
                        <button type="button" onclick="closeEditModal()" class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 text-gray-700">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-yellow-500 hover:bg-yellow-600 text-white">Update</button>
                    </div>

                </form>
            </div>
        </div>

    </div>


{{-- =========================== --}}
{{-- Script Modal --}}
{{-- =========================== --}}
<script>
    // ==== ADD ====
    function openAddModal() {
        document.getElementById('addModal').classList.remove('hidden');
    }
    function closeAddModal() {
        document.getElementById('addModal').classList.add('hidden');
    }

    // ==== EDIT ====
    function openEditModal(id, name, desc, price) {
        document.getElementById('editName').value = name;
        document.getElementById('editDesc').value = desc;
        document.getElementById('editPrice').value = price;

        document.getElementById('editForm').action = `/product/${id}`;

        document.getElementById('editModal').classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>

@if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#3085d6'
                });
            });
        </script>
    @endif

</x-layout>
