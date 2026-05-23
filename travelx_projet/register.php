<?php
/*
include("config.php");

$nom = $_POST['nom'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$token = bin2hex(random_bytes(16));

$sql = "INSERT INTO users (nom, email, motDePasse, role, verified, token)
        VALUES ('$nom', '$email', '$password', 'client', 0, '$token')";

if(mysqli_query($conn, $sql)){

    require 'PHPMailer/src/PHPMailer.php';
    require 'PHPMailer/src/SMTP.php';
    require 'PHPMailer/src/Exception.php';

    $mail = new PHPMailer\PHPMailer\PHPMailer();

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;

    $mail->Username = 'voyagea67@gmail.com';
    $mail->Password = 'zmlcdxdmoszmzvvx';

    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('voyagea67@gmail.com', 'Agence Voyage');

    $mail->addAddress($email);

    $mail->Subject = 'Verification Email';

    $mail->Body = "
Bonjour,

Cliquez ici pour vérifier votre compte :

http://localhost/projet_web/verify.php?token=$token
";

    if($mail->send()){

        header("Location: indexL.html?success=email_sent");
        exit();

    } else {

        echo "Erreur email : " . $mail->ErrorInfo;

    }

} else {

    echo "Erreur SQL : " . mysqli_error($conn);

}



try {
    $mail->send();
    header("Location: indexL.html?status=check_email");
} catch (Exception $e) {
    // Si l'email est invalide ou l'envoi échoue
    header("Location: indexL.html?error=mail_error");
}
exit();*/


include("config.php");

// Utilisation de PHPMailer
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Nettoyage des entrées
$nom = mysqli_real_escape_string($conn, $_POST['nom']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// 1. VÉRIFICATION : L'email existe-t-il déjà ?
$checkEmail = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");

if (mysqli_num_rows($checkEmail) > 0) {
    // Si l'email est déjà utilisé
    header("Location: indexL.html?error=email_exists");
    exit();
} else {
    // 2. Si l'email est libre, on génère le token et on insère
    $token = bin2hex(random_bytes(16));
    
    $sql = "INSERT INTO users (nom, email, motDePasse, role, verified, token)
            VALUES ('$nom', '$email', '$password', 'client', 0, '$token')";
            
    if(mysqli_query($conn, $sql)){
        // 3. ENVOI DE L'EMAIL
        $mail = new PHPMailer(true);

        try {
            // Configuration SMTP
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'voyagea67@gmail.com'; 
            $mail->Password   = 'zmlcdxdmoszmzvvx'; // Ton mot de passe d'application
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Destinataires
            $mail->setFrom('voyagea67@gmail.com', 'TravelX Agency');
            $mail->addAddress($email);

            // Contenu
            $mail->isHTML(true);
            $mail->Subject = 'Activez votre compte TravelX';
            $lien = "http://travelx-dz.infinityfreeapp.com/verify.php?token=$token";
            $mail->Body = "Bonjour $nom,<br><br>Cliquez sur le lien ci-dessous pour vérifier votre compte :<br><br><a href='$lien'>$lien</a>";

            $mail->send();
            header("Location: indexL.html?status=check_email");
            exit();
            if($mail->send()){
                      // Redirection vers la page de connexion avec un paramètre de succès
                  header("Location: indexL.html?status=success");
                   exit();
}

        } catch (Exception $e) {
            echo "Erreur lors de l'envoi de l'email : {$mail->ErrorInfo}";
        }
    } else {
        echo "Erreur d'inscription : " . mysqli_error($conn);
    }
}

?>