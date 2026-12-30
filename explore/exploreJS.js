
const grid = document.getElementById("foodGrid");
const search = document.getElementById("search");
const category = document.getElementById("category");
const type = document.getElementById("type");
const clear = document.getElementById("clear");
const count = document.getElementById("count");
const empty = document.getElementById("empty");

function renderFoods() {
    const query = search.value.trim().toLowerCase();
    const selectedCategory = category.value;
    const selectedType = type.value;

    const cards = grid.querySelectorAll(".food-card");
    let shown = 0;

    cards.forEach(function(card) {
        const name = card.dataset.name.toLowerCase();
        const location = card.dataset.location.toLowerCase();

        const matchesSearch =
            name.includes(query) || location.includes(query);

        const matchesCategory =
            !selectedCategory ||
            card.dataset.category === selectedCategory;

        const matchesType =
            !selectedType ||
            card.dataset.type === selectedType;

        const visible =
            matchesSearch && matchesCategory && matchesType;

        card.style.display = visible ? "" : "none";

        if (visible) {
            shown++;
        }
    });

    count.textContent =
        shown + (shown === 1 ? " item found" : " items found");

    empty.hidden = shown > 0;
}

// Search
search.addEventListener("input", renderFoods);

// Category filter
category.addEventListener("change", renderFoods);

// Free / Sale filter
type.addEventListener("change", renderFoods);

// Clear filters
clear.addEventListener("click", function() {
    search.value = "";
    category.value = "";
    type.value = "";
    renderFoods();
});

// Filter from URL
const urlType = new URLSearchParams(window.location.search).get("type");

if (urlType === "free" || urlType === "sale") {
    type.value = urlType;
}

renderFoods();
