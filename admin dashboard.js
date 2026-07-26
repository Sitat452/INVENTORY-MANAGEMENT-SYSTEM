// ==========================
// BUTTON ANIMATION (KEEP YOUR STYLE)
// ==========================
document.querySelectorAll("button").forEach(btn=>{
    btn.addEventListener("mouseenter", ()=>{
        btn.style.transform = "scale(1.05)";
    });

    btn.addEventListener("mouseleave", ()=>{
        btn.style.transform = "scale(1)";
    });
});


// ==========================
// CHART.JS DASHBOARD GRAPH
// ==========================
const ctx = document.getElementById("overviewChart");

new Chart(ctx, {
    type: "bar",
    data: {
        labels: ["Products", "Stock In", "Sales", "Staff"],
        datasets: [{
            label: "System Overview",
            data: [
                10,  // later we can make PHP inject real values
                20,
                5,
                3
            ],
            backgroundColor: [
                "#2563eb",
                "#16a34a",
                "#f59e0b",
                "#dc2626"
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        }
    }
});