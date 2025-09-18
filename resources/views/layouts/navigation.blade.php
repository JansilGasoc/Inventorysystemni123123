<nav class="flex-1 px-4 py-6 space-y-2">
    <a href="{{ route('dashboard') }}"
        class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors
   {{ request()->routeIs('dashboard') ? 'bg-pink-100 text-pink-700 border-r-2 border-pink-700' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6H8V5z"></path>
        </svg>
        Dashboard
    </a>
    <a href="{{ route('product.index') }}"
        class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors
   {{ request()->routeIs('product.*') ? 'bg-pink-100 text-pink-700 border-r-2 border-pink-700' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M20 7l-8-4-8 4m16 0l-8 4.5M12 3v18"></path>
        </svg>
        Products
    </a>

    <a href="{{ route('inventory.index') }}"
        class="flex items-center px-3 py-2 rounded-md text-sm font-medium transition-colors
   {{ request()->routeIs('inventory.*') ? 'bg-pink-100 text-pink-700 border-r-2 border-pink-700' : 'text-gray-700 hover:bg-pink-50 hover:text-pink-700' }}">
        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
            </path>
        </svg>
        Inventory Transactions
    </a>
</nav>
