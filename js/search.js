document.addEventListener("DOMContentLoaded", function () {

    const searchInput = document.getElementById("searchInput");
    const categoryFilter = document.getElementById("categoryFilter");
    const resultsContainer = document.getElementById("searchResults");

    if (!searchInput || !categoryFilter || !resultsContainer) {
        console.error("Search elements not found.");
        return;
    }

    async function searchListings() {

        const search = searchInput.value.trim();
        const category = categoryFilter.value;

        const params = new URLSearchParams({
            search: search,
            category: category
        });

        resultsContainer.innerHTML = "<p>Searching...</p>";

        try {

            // Correct API path
            const response = await fetch(
                "api/search.php?" + params.toString()
            );

            if (!response.ok) {
                throw new Error("Server error: " + response.status);
            }

            const result = await response.json();

            resultsContainer.innerHTML = "";

            if (!result.success || !Array.isArray(result.data) ||
                result.data.length === 0) {

                resultsContainer.textContent = "No listings found.";
                return;
            }

            result.data.forEach(function (listing) {

                const card = document.createElement("div");
                card.className = "listing-card";

                const title = document.createElement("h3");
                title.textContent = listing.title;

                const price = document.createElement("p");
                price.textContent = "Price: " + listing.price + " RWF";

                const categoryText = document.createElement("p");
                categoryText.textContent = "Category: " + listing.category;

                const seller = document.createElement("p");
                seller.textContent = "Seller: " + listing.username;

                card.appendChild(title);
                card.appendChild(price);
                card.appendChild(categoryText);
                card.appendChild(seller);

                // Correct Contact Seller path
                const contact = document.createElement("a");
                contact.textContent = "Contact Seller";
                contact.href =
                    "messages/create.php?listing_id=" +
                    encodeURIComponent(listing.listing_id);

                card.appendChild(contact);

                resultsContainer.appendChild(card);

            });

        } catch (error) {

            resultsContainer.textContent =
                "Unable to load listings. Please try again.";

            console.error("Search error:", error);
        }
    }

    searchInput.addEventListener("input", searchListings);

    categoryFilter.addEventListener("change", searchListings);

    searchListings();

});