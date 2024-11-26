// Initialise le compteur pour numéroter les champs dynamiques
let compteur = 1;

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

function retirerDiv(){
    if (compteur>0){
        const container = document.getElementById('conteneurDivs');
        container.removeChild(container.lastChild)
        compteur--;
    }
}

// Ajoute un événement au bouton pour créer de nouvelles divs
document.addEventListener('DOMContentLoaded', () => {
    const ajouterDivBtn = document.getElementById('ajouterDivBtn');
    ajouterDivBtn.addEventListener('click', ajouterDiv);
    const retirerDivBtn = document.getElementById('retirerDivBtn');
    retirerDivBtn.addEventListener('click', retirerDiv);
});