document.addEventListener("DOMContentLoaded", function () {

    const ctx = document.getElementById("inventoryChart");

    if (ctx) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Total Products', 'Low Stock', 'Out of Stock'],
                datasets: [{
                    data: [totalProducts, lowStock, outOfStock],
                    backgroundColor: [
                        '#4e73df',
                        '#fd7e14',
                        '#dc3545'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    console.log("Staff dashboard loaded successfully");

});