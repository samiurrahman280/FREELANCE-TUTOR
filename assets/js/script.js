// Filter a table while the user types in its search box
function addSearch(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    if (!input || !table) {
        return;
    }
    input.addEventListener("input", function () {
        const text = input.value.toLowerCase();
        const rows = table.querySelectorAll("tbody tr");
        rows.forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(text) ? "" : "none";
        });
    });
}

document.addEventListener("DOMContentLoaded", function () {
    addSearch("search", "studentTable");
    addSearch("searchteacher", "teacherTable");
});
