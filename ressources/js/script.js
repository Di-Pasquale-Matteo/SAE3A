function closeNotification() {
    const notificationBox = document.getElementById('notification-box');
    notificationBox.style.display = 'none';
}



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
