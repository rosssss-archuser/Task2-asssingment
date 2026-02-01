/**
 * Live AJAX Search
 * Task 2: AJAX Feature - Autocomplete without page reload
 */

document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("liveSearch");
    const resultsDiv = document.getElementById("searchResults");
    const productsTable = document.getElementById("productsTable");

    if (searchInput) {
        let searchTimeout;

        searchInput.addEventListener("keyup", function () {
            const query = this.value.trim();

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // If search is empty, show original table
            if (query.length === 0) {
                resultsDiv.innerHTML = "";
                if (productsTable) {
                    productsTable.style.display = "block";
                }
                return;
            }

            // Debounce: Wait 300ms after user stops typing
            searchTimeout = setTimeout(() => {
                // Fetch search results via AJAX
                fetch("ajax_search.php?q=" + encodeURIComponent(query))
                    .then(response => response.text())
                    .then(data => {
                        resultsDiv.innerHTML = data;
                        // Hide main table when showing search results
                        if (productsTable && data.trim() !== "") {
                            productsTable.style.display = "none";
                        }
                    })
                    .catch(error => {
                        console.error("Search error:", error);
                        resultsDiv.innerHTML = '<div class="alert alert-danger">Error performing search</div>';
                    });
            }, 300);
        });

        // Clear search on Escape key
        searchInput.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                this.value = "";
                resultsDiv.innerHTML = "";
                if (productsTable) {
                    productsTable.style.display = "block";
                }
            }
        });
    }
});