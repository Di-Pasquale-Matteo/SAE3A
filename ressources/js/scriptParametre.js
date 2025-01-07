export function initDynamicFields() {
    let compteur = 1; // Initialisation du compteur

    // Fonction pour ajouter une nouvelle div
    function ajouterDiv() {
        compteur++; // Incrémente le compteur
        const container = document.getElementById('conteneurDivs'); // Conteneur pour les divs dynamiques

        // Crée une nouvelle ligne
        const nouvelleLigne = document.createElement('tr');

        // Ajoute un select et un champ de saisie numérique
        nouvelleLigne.innerHTML = `
            <td>
                <select class="form-control" name="labelAvis${compteur}">
                    ${avisOptionsHtml} <!-- Options définies depuis PHP -->
                </select>
            </td>
            <td>
                <input class="form-control" type="number" name="valeurMin${compteur}" max="20" min="0.01" step="0.01" required>
            </td>
        `;

        // Ajoute la nouvelle ligne au conteneur
        container.appendChild(nouvelleLigne);
    }

    // Fonction pour retirer une div
    function retirerDiv() {
        if (compteur > 0) {
            const container = document.getElementById('conteneurDivs');
            container.removeChild(container.lastChild);
            compteur--;
        }
    }

    // Ajoute les événements sur les boutons
    document.getElementById('ajouterDivBtn').addEventListener('click', ajouterDiv);
    document.getElementById('retirerDivBtn').addEventListener('click', retirerDiv);
}