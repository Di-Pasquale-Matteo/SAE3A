function toggleBurgerMenu () {
    const navbarLinks = document.querySelector('.navbar-links');
    navbarLinks.classList.toggle('active');
    console.log('Le Menu Burger a été cliqué');
}

// Montrer Cacher le Mot de passe
function togglePassword(mdp_id='mdp_id',toggle_id='toggle_id') {
    const passwordField = document.getElementById(mdp_id);
    const toggleButton = document.getElementById(toggle_id);

    // Basculer le type de champ entre "password" et "text"
    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleButton.textContent = "Cacher 🙈";
    } else {
        passwordField.type = "password";
        toggleButton.textContent = "Montrer 👁️";
    }
}

// Fait apparaitre et disparaitre les messages flashs
document.addEventListener("DOMContentLoaded", function () {
    // Sélectionner tous les messages flash
    const messages = document.querySelectorAll('.alert');

    // Afficher chaque notification avec un délai progressif
    messages.forEach((message, index) => {
        setTimeout(() => {
            message.style.opacity = '1';
        }, 250 * (index + 1)); // Décaler l'apparition de chaque notification
    });

    // Attendre 9 secondes avant de commencer à retirer les notifications
    setTimeout(() => {
        Array.from(messages).reverse().forEach((message, index) => {
            setTimeout(() => {
                message.style.opacity = '0';

                setTimeout(() => {
                    message.remove();
                }, 300); // Attendre l'animation de disparition (300ms)
            }, 1000 * (index + 1)); // Attendre 1 seconde entre chaque suppression de notification
        });
    }, 9000);

    // Ferme les messages flashs
    document.querySelectorAll('.btn-close').forEach(button => {
        button.addEventListener('click', () => {
            button.parentElement.style.opacity = '0';
            setTimeout(() => {
                button.parentElement.remove(); // Suppression complète après l'animation
            }, 400); // Correspond au délai de l'animation
            console.log('OEOEOE');
        });
    });
});

// Rechercher dans la liste
function chargerBarreDeRecherche() {
    const searchButton = document.querySelector('.search-btn');
    const overlay = document.querySelector('.overlay');

    searchButton.addEventListener('click', () => {
        overlay.style.display = 'flex';
        document.querySelector('#search-input').focus();
    });

// Fermer l'overlay si on clique en dehors de la boîte de recherche
    overlay.addEventListener('click', (e) => {
        if (e.target === overlay) {
            overlay.style.display = 'none';
        }
    });
    console.log("Barre de chargement active.");
}

// Boutons d'ergonomies pour handicaps
document.addEventListener('DOMContentLoaded', () => {
    const increaseFontButton = document.getElementById('increase-font');
    const decreaseFontButton = document.getElementById('decrease-font');
    const toggleContrastButton = document.getElementById('toggle-contrast');
    const resetButton = document.getElementById('reset');

    // Charger anciens paramètres si existants
    const fontSize = localStorage.getItem('fontSize');
    if (fontSize)
        document.body.style.fontSize = `${fontSize}px`;

    const isHighContrast = localStorage.getItem('contrast') === 'true';
    if (isHighContrast)
        document.body.classList.add('high-contrast');


    function setFontSize(size){
        localStorage.setItem('fontSize', size);
        document.body.style.fontSize = `${size}px`;
    }

    increaseFontButton.addEventListener('click', () => {
        let fontSize = parseInt(localStorage.getItem('fontSize') || 16);
        fontSize += 2;
        setFontSize(fontSize)
    });

    decreaseFontButton.addEventListener('click', () => {
        let fontSize = parseInt(localStorage.getItem('fontSize') || 16);
        fontSize = Math.max(10, fontSize - 2);
        setFontSize(fontSize)
    });

    toggleContrastButton.addEventListener('click', () => {
        const isHighContrast = localStorage.getItem('contrast') === 'true';
        localStorage.setItem('contrast', !isHighContrast);
        document.body.classList.toggle('high-contrast', !isHighContrast);
    });

    resetButton.addEventListener('click', () => {
        setFontSize(16);
        localStorage.setItem('contrast', 'false');
        document.body.classList.toggle('high-contrast', false);
    });
});


/*// Pour que les boutons parametres affiche/masque le sous-menu
document.addEventListener('DOMContentLoaded', () => {
    const settingsButton = document.getElementById('settings');
    const accessibilityControls = document.querySelector('.accessibility-controls');

    // Affiche ou masque le menu
    settingsButton.addEventListener('click', (event) => {
        event.stopPropagation(); // Empêche la fermeture immédiate
        const isVisible = accessibilityControls.style.display === 'block';
        accessibilityControls.style.display = isVisible ? 'none' : 'block';
        console.log('Bouton settings cliqué.')
    });

    // Masque le menu en cliquant ailleurs
    document.addEventListener('click', () => {
        accessibilityControls.style.display = 'none';
    });

    // Empêche la fermeture du menu lorsqu'on clique à l'intérieur
    accessibilityControls.addEventListener('click', (event) => {
        event.stopPropagation();
    });
});*/

// Charger Tooltips.
document.addEventListener("DOMContentLoaded", function () {
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))
    console.log("Messages Tooltips chargés");
});

//Check box afficher Accessible pour la liste étudiant des Écoles
document.addEventListener("DOMContentLoaded", function() {
    const checkbox = document.getElementById("filtreAccessible");

    if (checkbox) {
        checkbox.addEventListener("change", function() {
            const baseUrl = "controleurFrontal.php?";
            const params = new URLSearchParams(window.location.search);

            if (checkbox.checked) {
                params.set("filtreAccessible", "true");
            } else {
                params.delete("filtreAccessible");
            }

            // Redirige avec les nouveaux paramètres
            window.location.href = `${baseUrl}${params.toString()}`;
        });
    }
});

//Check box afficher parcours pour la liste étudiant
document.addEventListener("DOMContentLoaded", function() {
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
});

function updateQueryParams(params) {
    const url = new URL(window.location.href);

    for (const [key, value] of Object.entries(params)) {
        if (value === null || value === undefined) {
            url.searchParams.delete(key); // Supprime le paramètre s'il est null ou undefined
        } else {
            url.searchParams.set(key, value); // Met à jour ou ajoute le paramètre
        }
    }

    window.location.href = url.toString();
}
//Exemple d'utilisation : onclick="updateQueryParams({ numeroPage: <?=$numeroPage - 1?>, TriCroissant: null });
//On met null pour supprimer le paramètre