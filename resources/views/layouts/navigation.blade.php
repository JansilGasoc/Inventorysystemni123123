<nav class="flex-1 px-4 py-6 space-y-2">
    <a href="{{ route('dashboard') }}"
        class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors
        {{ request()->routeIs('dashboard') ? 'bg-indigo-100 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
        </svg>
        Dashboard
    </a>

    <div x-data="{ open: false }" class="space-y-1">
        <button @click="open = !open"
            class="flex items-center w-full px-3 py-2 text-sm font-medium rounded-md text-gray-700 hover:bg-gray-100 hover:text-gray-900 focus:outline-none transition-colors">
            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M20 7l-8-4-8 4m16 0l-8 4.5M12 3v18"></path>
            </svg>
            Products
            <svg :class="{ 'rotate-90': open }" class="ml-auto w-4 h-4 transition-transform" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </button>

        <div x-show="open" x-transition class="space-y-1 pl-8">
            <a href="{{ route('product.index') }}"
                class="block px-3 py-2 text-sm text-gray-700 rounded-md hover:bg-gray-100 hover:text-gray-900">
                All Products
            </a>
        </div>
    </div>

    <a href="{{ route('inventory.index') }}"
        class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors
        {{ request()->routeIs('inventory.*') ? 'bg-indigo-100 text-indigo-700 border-r-2 border-indigo-700' : 'text-gray-700 hover:bg-gray-100 hover:text-gray-900' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
            </path>
        </svg>
        Inventory Transactions
    </a>
</nav>
