<?php
/*
session_start();
include("config.php");

if(isset($_GET['token'])){

    $token = $_GET['token'];

    $sql = "SELECT * FROM users WHERE token='$token'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $user = mysqli_fetch_assoc($result);

        // Vérifier le compte
        $update = "UPDATE users 
                   SET verified=1, token=NULL 
                   WHERE token='$token'";

        mysqli_query($conn, $update);

        // 🔐 créer session automatiquement
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nom'] = $user['nom'];
        $_SESSION['role'] = $user['role'];

        //echo "SESSION OK";
        //exit();

       header("Location: indexL.html?verified=success");
        exit(); 

    } else {

        echo "Token invalide.";

    }

}*/

session_start();
include("config.php");

if(isset($_GET['token'])){
    $token = mysqli_real_escape_string($conn, $_GET['token']);

    // 1. Chercher l'utilisateur possédant ce token
    $sql = "SELECT * FROM users WHERE token='$token' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $user = mysqli_fetch_assoc($result);

        // 2. METTRE À JOUR : verified passe à 1 et on vide le token
        $update = "UPDATE users 
                   SET verified=1, token=NULL 
                   WHERE token='$token'";

        if(mysqli_query($conn, $update)){
            // 3. Création automatique de la session pour connecter l'utilisateur
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nom'] = $user['nom'];
            $_SESSION['role'] = $user['role'];

            // Redirection vers la page de connexion ou accueil avec succès
            header("Location: indexL.html?verified=success");
            exit(); 
        }
    } else {
        echo "Lien de confirmation invalide ou déjà utilisé.";
    }
} else {
    header("Location: indexL.html");
}

?>