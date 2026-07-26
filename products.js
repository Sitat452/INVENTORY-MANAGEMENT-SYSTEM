// ===============================
// PRODUCT SEARCH
// ===============================

const searchInput = document.getElementById("searchInput");

searchInput.addEventListener("keyup", function(){

    let filter = searchInput.value.toLowerCase();

    let rows = document.querySelectorAll("#productTable tbody tr");

    rows.forEach(function(row){

        let product = row.cells[1].textContent.toLowerCase();

        if(product.includes(filter)){

            row.style.display="";

        }else{

            row.style.display="none";

        }

    });

});