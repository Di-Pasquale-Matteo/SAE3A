function initAccessibility() {
    const increaseFontButton = document.getElementById('increase-font');
    const decreaseFontButton = document.getElementById('decrease-font');
    const toggleContrastButton = document.getElementById('toggle-contrast');
    const resetButton = document.getElementById('reset');

    const fontSize = localStorage.getItem('fontSize');
    if (fontSize) {
        document.body.style.fontSize = `${fontSize}px`;
    }

    const isHighContrast = localStorage.getItem('contrast') === 'true';
    if (isHighContrast) {
        document.body.classList.add('high-contrast');
    }

    function setFontSize(size) {
        localStorage.setItem('fontSize', size);
        document.body.style.fontSize = `${size}px`;
    }

    increaseFontButton.addEventListener('click', () => {
        let fontSize = parseInt(localStorage.getItem('fontSize') || 16);
        fontSize += 2;
        setFontSize(fontSize);
    });

    decreaseFontButton.addEventListener('click', () => {
        let fontSize = parseInt(localStorage.getItem('fontSize') || 16);
        fontSize = Math.max(10, fontSize - 2);
        setFontSize(fontSize);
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
}

function initMessagesFlash() {
    showNotifications();
    closeNotifications();

    function showNotifications() {
        const messages = document.querySelectorAll('.alert');
        messages.forEach((message, index) => {
            setTimeout(() => {
                message.style.opacity = '1';
            }, 250 * (index + 1));
        });

        setTimeout(() => {
            Array.from(messages).reverse().forEach((message, index) => {
                setTimeout(() => {
                    message.style.opacity = '0';
                    setTimeout(() => {
                        message.remove();
                    }, 300);
                }, 1000 * (index + 1));
            });
        }, 9000);
    }

    function closeNotifications() {
        document.querySelectorAll('.btn-close').forEach(button => {
            button.addEventListener('click', () => {
                const parent = button.parentElement;
                parent.style.opacity = '0';
                setTimeout(() => {
                    parent.remove();
                }, 400);
            });
        });
    }
}

function toggleBurgerMenu() {
    const navbarLinks = document.querySelector('.navbar-links');
    navbarLinks.classList.toggle('active');
}

function togglePassword(mdp_id='mdp_id', toggle_id='toggle_id') {
    const passwordField = document.getElementById(mdp_id);
    const toggleButton = document.getElementById(toggle_id);
    // console.log("Mot de passe Init ok")
    if (passwordField.type === "password") {
        passwordField.type = "text";
        toggleButton.textContent = "Cacher 🙈";
    } else {
        passwordField.type = "password";
        toggleButton.textContent = "Montrer 👁️";
    }
}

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

// Initialiser les différentes fonctionnalités
document.addEventListener('DOMContentLoaded', () => {
    initAccessibility();
    initMessagesFlash();
});
