function onChange() {
    const mdp = document.querySelector('input[name=mdp]');
    const confirmation = document.querySelector('input[name=confirmation_mdp]');
    if (confirmation.value === mdp.value) {
        confirmation.setCustomValidity('');
    } else {
        confirmation.setCustomValidity('Les mots de passe sont différents');
    }
}

const eye = document.querySelector(".feather-eye");
const eyeoff = document.querySelector(".feather-eye-off");
const passwordField = document.querySelector("input[type=password]");

eye.addEventListener("click", () => {
    eye.style.display = "none";
    eyeoff.style.display = "block";

    passwordField.type = "text";
});

eyeoff.addEventListener("click", () => {
    eyeoff.style.display = "none";
    eye.style.display = "block";

    passwordField.type = "password";
});
