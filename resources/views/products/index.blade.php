<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-pink-700">Products</h2>
    </x-slot>

    <div x-data="{ openForm: false, editMode: false, product: {} }" class="p-6">
        @if (session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2000
                })
            </script>
        @endif

        @if (session('error'))
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#e11d48', // Tailwind rose-600
                })
            </script>
        @endif

        @if ($errors->any())
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    html: `{!! implode('<br>', $errors->all()) !!}`,
                    confirmButtonColor: '#e11d48',
                })
            </script>
        @endif

        {{-- ✅ Add Button --}}
        <div class="flex justify-end mb-4">
            <button @click="openForm = true; editMode = false; product = {}"
                class="px-4 py-2 bg-green-600 text-white rounded-lg">
                + Add Product
            </button>
        </div>

        {{-- ✅ Table --}}
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full border-collapse border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2">Brand</th>
                        <th class="px-4 py-2">Category</th>
                        <th class="px-4 py-2">Supplier</th>
                        <th class="px-4 py-2">Stock quantity</th>
                        <th class="px-4 py-2">Price</th>
                        <th class="px-4 py-2">Expiration Date</th>
                        <th class="px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $p)
                        <tr class="border-t text-center">

                            <td class="px-4 py-2">{{ $p->brand }}</td>
                            <td class="px-4 py-2">{{ $p->category->name ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ $p->supplier->name ?? 'N/A' }}</td>
                            <td class="px-4 py-2">{{ $p->stock_quantity }}</td>
                            <td class="px-4 py-2">₱{{ number_format($p->price, 2) }}</td>
                            <td class="px-4 py-2">{{ $p->expiration_date }}</td>
                            <td class="px-4 py-2 text-center space-x-2">
                                <button @click="openForm = true; editMode = true; product = {{ $p->toJson() }}"
                                    class="px-3 py-1 bg-yellow-500 text-white rounded">
                                    Edit
                                </button>
                                <form action="{{ route('products.destroy', $p) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this product?')"
                                        class="px-3 py-1 bg-red-600 text-white rounded">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- ✅ Floating Form (Modal) --}}
        <div x-show="openForm" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            x-cloak>
            <div class="bg-white w-full max-w-lg rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4" x-text="editMode ? 'Edit Product' : 'Add Product'"></h3>

                <form method="POST"
                    :action="editMode ? '/products/' + product.id : '{{ route('products.store') }}'"enctype="multipart/form-data">
                    @csrf<form method="POST"
                        :action="editMode ? '/products/' + product.id : '{{ route('products.store') }}'"enctype="multipart/form-data">
                        @csrf
                        <template x-if="editMode">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <div class="mb-3">
                            <label class="block font-medium">Brand</label>
                            <input type="text" name="brand" class="w-full border rounded px-3 py-2"
                                x-model="product.brand">
                        </div>

                        <div class="mb-3">
                            <label class="block font-medium">SKU</label>
                            <input type="text" name="sku" class="w-full border rounded px-3 py-2"
                                x-model="product.sku">
                        </div>

                        <div class="mb-3">
                            <label class="block font-medium">Price</label>
                            <input type="number" step="0.01" name="price" class="w-full border rounded px-3 py-2"
                                x-model="product.price">
                        </div>
                        <div class="mb-3">
                            <label class="block font-medium">Stock Quantity</label>
                            <input type="number" step="0.01" name="stock_quantity"
                                class="w-full border rounded px-3 py-2" x-model="product.stock_quantity">
                        </div>
                        <div class="mb-3">
                            <label class="block font-medium">Expiration Date</label>
                            <input type="date" name="expiration_date" class="w-full border rounded px-3 py-2"
                                x-model="product.expiration_date">
                        </div>

                        <div class="mb-3">
                            <label class="block font-medium">Category</label>
                            <select name="category_id" class="w-full border rounded px-3 py-2">
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}"
                                        x-bind:selected="product.category_id == {{ $c->id }}">
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="block font-medium">Supplier</label>
                            <select name="supplier_id" class="w-full border rounded px-3 py-2">
                                @foreach ($suppliers as $s)
                                    <option value="{{ $s->id }}"
                                        x-bind:selected="product.supplier_id == {{ $s->id }}">
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <label for="image">Product Image</label>
                        <input type="file" name="image" id="image" class="block mt-2">

                        <div class="flex justify-end space-x-2 mt-4">
                            <button type="button" @click="openForm = false"
                                class="px-4 py-2 bg-gray-400 text-white rounded">
                                Cancel
                            </button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">
                                Save
                            </button>
                        </div>
                    </form>
            </div>
        </div>

    </div>
</x-app-layout>
