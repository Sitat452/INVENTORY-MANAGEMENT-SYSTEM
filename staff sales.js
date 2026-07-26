document.addEventListener("DOMContentLoaded", function () {

    const form = document.querySelector("form");
    const quantityInput = document.querySelector("input[name='quantity_sold']");
    const productSelect = document.querySelector("select[name='product_id']");

    form.addEventListener("submit", function (e) {

        const quantity = parseInt(quantityInput.value);

        if (!productSelect.value) {
            alert("Please select a product");
            e.preventDefault();
            return;
        }

        if (quantity <= 0 || isNaN(quantity)) {
            alert("Enter a valid quantity");
            e.preventDefault();
            return;
        }

    });

});