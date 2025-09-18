<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-pink-800">Inventory Transactions</h2>
    </x-slot>

    <div x-data="{ openForm: false, openEdit: false, openDelete: false, selected: {} }" class="p-6">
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

        {{-- ✅ Add Stock-Out Button --}}
        <div class="flex justify-end mb-4">
            <button @click="openForm = true"
                class="px-4 py-2 bg-pink-600 hover:bg-pink-700 text-white rounded-lg shadow-md">
                + Record Stock-Out
            </button>
        </div>

        {{-- ✅ Responsive Table Container --}}
        <div class="overflow-x-auto bg-white rounded-lg shadow">
            <table class="min-w-full border-collapse border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">ID</th>
                        <th class="px-4 py-2 text-left">Product</th>
                        <th class="px-4 py-2 text-left">Type</th>
                        <th class="px-4 py-2 text-left">Quantity</th>
                        <th class="px-4 py-2 text-left">Staff</th>
                        <th class="px-4 py-2 text-left">Date</th>
                        <th class="px-4 py-2 text-left">Notes</th>
                        <th class="px-4 py-2 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $t)
                        <tr class="border-t">
                            <td class="px-4 py-2 whitespace-nowrap">{{ $t->id }}</td>
                            <td class="px-4 py-2 whitespace-nowrap">{{ $t->product->brand ?? 'N/A' }}</td>
                            <td class="px-4 py-2 whitespace-nowrap">
                                <span
                                    class="px-2 py-1 text-xs rounded text-white {{ $t->type === 'stock-out' ? 'bg-red-500' : 'bg-yellow-500' }}">
                                    {{ ucfirst($t->type) }}
                                </span>
                            </td>
                            <td class="px-4 py-2 whitespace-nowrap">{{ $t->quantity }}</td>
                            <td class="px-4 py-2 whitespace-nowrap">{{ $t->user->name ?? 'N/A' }}</td>
                            <td class="px-4 py-2 whitespace-nowrap">{{ $t->transaction_date }}</td>
                            <td class="px-4 py-2">{{ $t->notes }}</td>
                            <td class="px-4 py-2 text-center whitespace-nowrap">
                                <div class="flex items-center justify-center space-x-2">
                                    <button @click="selected = {{ $t->toJson() }}; openEdit = true"
                                        class="px-2 py-1 text-sm bg-blue-500 text-white rounded">
                                        Edit
                                    </button>
                                    <button @click="selected = {{ $t->toJson() }}; openDelete = true"
                                        class="px-2 py-1 text-sm bg-red-600 text-white rounded">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-2 text-center text-gray-500">No transactions yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $transactions->links() }}
        </div>

        {{-- ✅ Add Modal --}}
        <div x-show="openForm" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            x-cloak>
            <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Record Stock-Out</h3>
                <form method="POST" action="{{ route('transactions.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="block font-medium text-gray-700">Product</label>
                        <select name="product_id"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            required>
                            @foreach ($products as $p)
                                <option value="{{ $p->id }}">{{ $p->brand }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="block font-medium text-gray-700">Type</label>
                        <select name="type"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <option value="stock-out">Stock-Out (Sale)</option>
                            <option value="expiry">Expiry</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="block font-medium text-gray-700">Quantity</label>
                        <input type="number" name="quantity"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="block font-medium text-gray-700">Notes</label>
                        <textarea name="notes"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <button type="button" @click="openForm = false"
                            class="px-4 py-2 bg-gray-400 text-white rounded-md">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ✅ Edit Modal --}}
        <div x-show="openEdit" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            x-cloak>
            <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Edit Transaction</h3>
                <form method="POST" :action="`/transactions/${selected.id}`">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="block font-medium text-gray-700">Quantity</label>
                        <input type="number" name="quantity" x-model="selected.quantity"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            required>
                    </div>
                    <div class="mb-3">
                        <label class="block font-medium text-gray-700">Notes</label>
                        <textarea name="notes" x-model="selected.notes"
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"></textarea>
                    </div>
                    <div class="flex justify-end space-x-2 mt-4">
                        <button type="button" @click="openEdit = false"
                            class="px-4 py-2 bg-gray-400 text-white rounded-md">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ✅ Delete Modal --}}
        <div x-show="openDelete" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
            x-cloak>
            <div class="bg-white w-full max-w-md rounded-lg shadow-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Delete Transaction</h3>
                <p>Are you sure you want to delete this transaction?</p>
                <form method="POST" :action="`/transactions/${selected.id}`" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-end space-x-2">
                        <button type="button" @click="openDelete = false"
                            class="px-4 py-2 bg-gray-400 text-white rounded-md">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md">
                            Delete
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
