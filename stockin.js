// =========================
// STOCK IN PAGE
// =========================

const form = document.getElementById("stockForm");

form.addEventListener("submit", function(e){

    const quantity = document.getElementById("quantity").value;

    if(quantity == "" || quantity <= 0){

        alert("Please enter a valid quantity.");

        e.preventDefault();

    }

});

// Set today's date automatically

document.getElementById("date").valueAsDate = new Date();