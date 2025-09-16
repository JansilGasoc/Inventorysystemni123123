import Chart from "chart.js/auto";

document.addEventListener("DOMContentLoaded", () => {
    const data = window.dashboardData;

    // Pie Chart
    const ctx1 = document.getElementById("statusChart");
    new Chart(ctx1, {
        type: "pie",
        data: {
            labels: ["In Stock", "Out of Stock", "Expired"],
            datasets: [{
                data: [data.inStock, data.outOfStock, data.expired],
                backgroundColor: ["#22c55e", "#ef4444", "#facc15"],
            }]
        }
    });

    // Bar Chart
    const ctx2 = document.getElementById("stockChart");
    new Chart(ctx2, {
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
                y: { beginAtZero: true }
            }
        }
    });
});