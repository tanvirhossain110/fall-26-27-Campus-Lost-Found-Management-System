document.addEventListener("DOMContentLoaded", function () {
    var filters = document.querySelectorAll("[data-table-filter]");
    filters.forEach(function (filter) {
        var table = document.getElementById(filter.getAttribute("data-table-filter"));
        if (!table) return;
        filter.addEventListener("input", function () {
            var term = filter.value.trim().toLowerCase();
            var rows = table.querySelectorAll("tbody tr");
            rows.forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().indexOf(term) === -1 ? "none" : "";
            });
        });
    });

    var itemSearch = document.getElementById("found-item-search");
    var itemSelect = document.getElementById("found-item-select");
    if (itemSearch && itemSelect) {
        itemSearch.addEventListener("input", function () {
            var term = itemSearch.value.trim();
            fetch("api/found-items.php?q=" + encodeURIComponent(term))
                .then(function (response) {
                    if (!response.ok) throw new Error("Search is not available.");
                    return response.json();
                })
                .then(function (data) {
                    itemSelect.innerHTML = "";
                    var first = document.createElement("option");
                    first.value = "";
                    first.textContent = "Choose a found item";
                    itemSelect.appendChild(first);
                    data.items.forEach(function (item) {
                        var option = document.createElement("option");
                        option.value = item.id;
                        option.textContent = "F" + String(item.id).padStart(5, "0") + " — " + item.item + " · " + item.category + " · " + item.location;
                        itemSelect.appendChild(option);
                    });
                })
                .catch(function () {
                    itemSelect.innerHTML = '<option value="">Could not load found items</option>';
                });
        });
    }
});
