"use strict";

const form = document.getElementById("searchForm");
const input = document.getElementById("search");
const results = document.getElementById("results");
const message = document.getElementById("message");

form.addEventListener("submit", async (event) => {

    event.preventDefault();

    const search = input.value.trim();

    results.replaceChildren();
    message.textContent = "";

    if (
        search.length === 0 ||
        search.length > 100 ||
        !/^[a-zA-Z0-9 -]+$/.test(search)
    ) {
        message.textContent =
            "Please enter a valid product name.";
        return;
    }

    try {
        const response = await fetch(
            "search.php?q=" + encodeURIComponent(search),
            {
                method: "GET",
                headers: {
                    "Accept": "application/json"
                }
            }
        );

        if (!response.ok) {
            throw new Error("Search failed.");
        }

        const products = await response.json();

        if (products.length === 0) {
            message.textContent = "No products found.";
            return;
        }

        message.textContent =
            products.length + " product(s) found.";

        products.forEach(product => {

            const item = document.createElement("li");

            item.textContent =
                product.name + " - $" + product.price;

            results.appendChild(item);
        });

    } catch (error) {
        message.textContent =
            "Unable to complete the search.";
    }
});
