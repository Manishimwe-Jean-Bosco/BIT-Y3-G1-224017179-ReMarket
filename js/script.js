const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");

function filterProducts() {

    const searchValue = searchInput.value.toLowerCase();
    const categoryValue = categoryFilter.value;

    const products = document.querySelectorAll(".product-card");

    products.forEach(function(product) {

        const productName = product.querySelector("h3").textContent.toLowerCase();
        const productCategory = product.dataset.category;

        const matchesSearch = productName.includes(searchValue);
        const matchesCategory = categoryValue === "" ||
                                productCategory === categoryValue;

        if (matchesSearch && matchesCategory) {
            product.style.display = "block";
        } else {
            product.style.display = "none";
        }
    });
}

searchInput.addEventListener("input", filterProducts);
categoryFilter.addEventListener("change", filterProducts);document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("searchInput");
    const searchResults = document.getElementById("searchResults");

    if (!searchInput || !searchResults) {
        return;
    }

    searchInput.addEventListener("input", function () {

        const searchValue = searchInput.value.trim();

        fetch("api/search.php?search=" + encodeURIComponent(searchValue))
            .then(response => {
                if (!response.ok) {
                    throw new Error("Network response was not successful");
                }

                return response.json();
            })
            .then(result => {

                searchResults.innerHTML = "";

                if (!result.success || result.data.length === 0) {
                    searchResults.textContent = "No products found.";
                    return;
                }

                result.data.forEach(product => {

                    const card = document.createElement("div");
                    card.className = "listing-card";

                    const title = document.createElement("h3");
                    title.textContent = product.title;

                    const price = document.createElement("p");
                    price.textContent = "Price: " + product.price + " RWF";

                    const category = document.createElement("p");
                    category.textContent = "Category: " + product.category;

                    const seller = document.createElement("p");
                    seller.textContent = "Seller: " + product.username;

                    card.appendChild(title);
                    card.appendChild(price);
                    card.appendChild(category);
                    card.appendChild(seller);

                    searchResults.appendChild(card);

                });

            })
            .catch(error => {
                console.error("Search error:", error);
                searchResults.textContent = "An error occurred while searching.";
            });

    });

});