document.addEventListener("DOMContentLoaded", function () {
    const checkboxes = document.querySelectorAll("#column-selector input[type='checkbox']");
    const table = document.getElementById("tableau-etudiants");

    function updateTable() {
        checkboxes.forEach(checkbox => {
            const columnClass = checkbox.dataset.column;
            const isChecked = checkbox.checked;

            // Sélectionner les cellules des colonnes (en-têtes et corps)
            const cells = table.querySelectorAll(`.${columnClass}`);
            cells.forEach(cell => {
                cell.style.display = isChecked ? "" : "none"; // Afficher ou cacher
            });
        });
    }

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener("change", updateTable);
    });

    updateTable(); // Initialise l'affichage
});
