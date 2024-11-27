document.addEventListener("DOMContentLoaded", function () {
    const checkboxes = document.querySelectorAll("#column-selector input[type='checkbox']");
    const table = document.getElementById("tableau-etudiants");

    function updateTable() {
        const colonneAffiche = {};
        checkboxes.forEach(checkbox => {

            const columnClass = checkbox.dataset.column;
            const isChecked = checkbox.checked;

            // Sélectionner les cellules des colonnes (en-têtes et corps)
            const cells = table.querySelectorAll(`.${columnClass}`);
            cells.forEach(cell => {
                cell.style.display = isChecked ? "" : "none"; // Afficher ou cacher
            });

            colonneAffiche[columnClass] = isChecked;
        });
        saveColonneAffiche(colonneAffiche);
    }

    function saveColonneAffiche(colonneAffiche) {
        fetch('controleurFrontal.php?action=updateColonneAffiche', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(colonneAffiche)
        }).then(response => {
            if (!response.ok) {
                console.error("Erreur lors de l'enregistrement des colonnes affichées.");
            }
        }).catch(error => {
            console.error("Erreur réseau :", error);
        });
    }

    checkboxes.forEach(checkbox => {
        checkbox.addEventListener("change", updateTable);
    });

    updateTable(); // Initialise l'affichage
});
