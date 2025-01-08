function initCheckboxFilter() {
    const checkbox = document.getElementById('filtreAccessible');
    if (checkbox) {
        checkbox.addEventListener('change', function() {
            const baseUrl = 'controleurFrontal.php?';
            const params = new URLSearchParams(window.location.search);

            if (checkbox.checked) {
                params.set('filtreAccessible', 'true');
            } else {
                params.delete('filtreAccessible');
            }

            window.location.href = `${baseUrl}${params.toString()}`;
        });
    }
}

function initTableColumnDisplay() {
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
}

function initSearchBar() {
    const searchButton = document.querySelector('.search-btn');
    const overlay = document.querySelector('.overlay');

    searchButton.addEventListener('click', () => {
        overlay.style.display = 'flex';
        document.querySelector('#search-input').focus();
    });

    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
            overlay.style.display = 'none';
        }
    });
}

function initTooltips() {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
}

function initCheckboxParcoursUniquement() {
    const checkbox = document.getElementById("filtreParcours");

    if (checkbox) {
        checkbox.addEventListener("change", function() {
            const baseUrl = "controleurFrontal.php?";
            const params = new URLSearchParams(window.location.search);

            if (checkbox.checked) {
                params.set("filtreParcours", "true");
            } else {
                params.delete("filtreParcours");
            }

            // Redirige avec les nouveaux paramètres
            window.location.href = `${baseUrl}${params.toString()}`;
        });
    }
}


// Initialiser les différentes fonctionnalités
document.addEventListener('DOMContentLoaded', () => {
    initCheckboxFilter();
    initTableColumnDisplay();
    initSearchBar();
    initTooltips();
    initCheckboxParcoursUniquement();
});
