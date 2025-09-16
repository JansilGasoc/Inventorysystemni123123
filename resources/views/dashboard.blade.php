<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Out of Stock Products -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Out of Stock Products</h3>
                    <p class="text-3xl font-bold text-red-600">{{ $outOfStock }}</p>
                </div>

                <!-- Expired Products -->
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-4">Expired Products</h3>
                    <p class="text-3xl font-bold text-yellow-500">{{ $expired }}</p>
                </div>

            </div>

            <!-- Chart -->
            <div class="bg-white p-6 mt-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Stock Overview</h3>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Pass PHP data to JS -->
    <script>
        window.dashboardData = {
            outOfStock: {{ $outOfStock }},
            expired: {{ $expired }}
        };
    </script>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const data = window.dashboardData;

            const ctx = document.getElementById("statusChart");
            new Chart(ctx, {
                type: "bar",
                data: {
                    labels: ["Out of Stock", "Expired"],
                    datasets: [{
                        label: "Products",
                        data: [data.outOfStock, data.expired],
                        backgroundColor: ["#ef4444", "#facc15"],
                    }]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        });
    </script>
</x-app-layout>
