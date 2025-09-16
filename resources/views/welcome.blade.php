<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} | PBP</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans antialiased">
    <div class="flex flex-col min-h-screen">
        <header class="bg-white shadow-sm py-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                <a href="/" class="flex items-center space-x-2">
                    <div class="h-8 w-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <span class="text-white font-bold text-sm">PBP</span>
                    </div>
                    <span class="text-xl font-bold text-gray-800">Princes Beauty Products</span>
                </a>
            </div>
        </header>

        <main class="flex-1 flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl text-center">
                <h1 class="text-4xl sm:text-5xl font-extrabold text-gray-900 leading-tight">

                </h1>
                <p class="mt-4 text-lg text-gray-600 max-w-2xl mx-auto">
                    Efficiently track stock, manage transactions, and monitor product health with our powerful inventory
                    management system.
                </p>

                <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-8">
                    <div
                        class="bg-white rounded-xl shadow-lg p-8 transform transition-transform duration-300 hover:scale-105">
                        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-indigo-100 mx-auto">
                            <svg class="h-8 w-8 text-indigo-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.03 12.03 0 003 9c0 5.591 3.824 10.29 9 11.649 5.176-1.359 9-6.058 9-11.649a12.03 12.03 0 00-.382-2.816z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="mt-6 text-2xl font-bold text-gray-900">Admin Portal</h3>
                        <p class="mt-2 text-gray-500">Full control over users, inventory, and reporting.</p>
                        <a href="/admin/login"
                            class="mt-6 inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                            Log In as Admin
                        </a>
                    </div>

                    <div
                        class="bg-white rounded-xl shadow-lg p-8 transform transition-transform duration-300 hover:scale-105">
                        <div class="flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mx-auto">
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <h3 class="mt-6 text-2xl font-bold text-gray-900">Staff Portal</h3>
                        <p class="mt-2 text-gray-500">Access to daily operations like stock-in and stock-out.</p>
                        <a href="{{ route('login') }}"
                            class="mt-6 inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md shadow-sm text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                            Log In as Staff
                        </a>
                    </div>
                </div>
            </div>
        </main>

        <footer class="py-6 text-center text-sm text-gray-500">
            &copy; {{ date('Y') }} Princes Beauty Products. All rights reserved.
        </footer>
    </div>
</body>

</html>
