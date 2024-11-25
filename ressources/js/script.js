function toggleBurgerMenu () {
    const navbarLinks = document.querySelector('.navbar-links');
    navbarLinks.classList.toggle('active');
    console.log('Le Menu Burger a été cliqué');
}


// Montrer Cacher le Mot de passe
function togglePassword() {
    const passwordField = document.getElementById('mdp_id');
    const toggleButton = document.querySelector('.toggle-password');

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
});

// Ferme les messages flashs
document.querySelectorAll('.btn-close').forEach(button => {
    button.addEventListener('click', () => {
        button.parentElement.style.opacity = '0';
        setTimeout(() => {
            button.parentElement.remove(); // Suppression complète après l'animation
        }, 400); // Correspond au délai de l'animation
    });
});

//Rechercher dans la liste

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
