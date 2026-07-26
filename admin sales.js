// Search

const searchInput =
document.getElementById("searchInput");

searchInput.addEventListener("keyup", function(){

    let filter =
    searchInput.value.toLowerCase();

    let rows =
    document.querySelectorAll(
        "#salesTable tbody tr"
    );

    rows.forEach(function(row){

        let product =
        row.cells[1].textContent.toLowerCase();

        let staff =
        row.cells[4].textContent.toLowerCase();

        if(
            product.includes(filter) ||
            staff.includes(filter)
        ){
            row.style.display = "";
        }
        else{
            row.style.display = "none";
        }

    });

});

// Print

document.getElementById("printBtn")
.addEventListener("click", function(){

    window.print();

});