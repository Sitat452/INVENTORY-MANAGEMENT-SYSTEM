const form = document.getElementById("productForm");

form.addEventListener("submit", function(e){

    const product = document.getElementById("productName").value;

    if(product.trim() === ""){
        alert("Please enter product name");
        e.preventDefault();
    }

});