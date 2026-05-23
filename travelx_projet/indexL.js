//moving between login and register

const container = document.querySelector('.container');
const registerBtn = document.querySelector('.register-btn');
const loginBtn = document.querySelector('.login-btn');

registerBtn.addEventListener('click',() => {

    container.classList.add('active');
});

loginBtn.addEventListener('click',() => {

    container.classList.remove('active');
});



//errors

const params = new URLSearchParams(window.location.search);
const error = params.get("error");
const msg = document.getElementById("error-msg");

if(error === "wrong_password" || error === "user_not_found"){
    msg.innerText = "Email ou mot de passe incorrect";
} else if(error === "verify"){
    msg.innerText = "Veuillez vérifier votre boîte mail avant de vous connecter";
}



// email existance
function checkParams() {
    const params = new URLSearchParams(window.location.search);
    const error = params.get("error");
    const status = params.get("status");
    const msg = document.getElementById("error-msg");

    if (!msg) return; // Sécurité si l'élément n'existe pas

    if (error === "mail_error") {
        msg.innerText = "L'envoi de l'email a échoué (Problème technique).";
    } else if (error === "wrong_password") {
        msg.innerText = "Mot de passe incorrect.";
    } else if (error === "user_not_found") {
        msg.innerText = "Utilisateur introuvable.";
    } else if (status === "check_email") {
        msg.style.color = "#27ae60";
        msg.innerText = "Compte créé ! Vérifiez vos emails.";
    }
}

// On l'exécute dès que la page est chargée
window.addEventListener('DOMContentLoaded', checkParams);