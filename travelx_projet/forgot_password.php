<?php
include("config.php");
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($result) > 0) {
        // Créer un token unique pour la récupération
        $token = bin2hex(random_bytes(16));
        mysqli_query($conn, "UPDATE users SET token='$token' WHERE email='$email'");

        require 'PHPMailer/src/PHPMailer.php';
        require 'PHPMailer/src/SMTP.php';
        require 'PHPMailer/src/Exception.php';

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'voyagea67@gmail.com';
            $mail->Password = 'zmlcdxdmoszmzvvx';
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;

            $mail->setFrom('voyagea67@gmail.com', 'TravelX Support');
            $mail->addAddress($email);
            $mail->isHTML(true);
            $mail->Subject = 'Reinitialisation de votre mot de passe';
            $mail->Body = "Cliquer sur ce lien pour changer votre mot de passe : <br>
            <a href='http://localhost/projet_web/reset_password.php?token=$token'>Réinitialiser mon mot de passe</a>";

            $mail->send();
            $msg = "Un lien a été envoyé à votre adresse email.";
            $type = "success";
        } catch (Exception $e) {
            $msg = "Erreur lors de l'envoi du mail.";
            $type = "error";
        }
    } else {
        $msg = "Cette adresse email n'est pas enregistrée.";
        $type = "error";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styleL.css"> <title>Mot de passe oublié</title>
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh; background:#f0f2f5;">
    <div class="container" style="height:auto; padding:40px; text-align:center;">
        <h2>Récupération</h2>
        <?php if(isset($msg)): ?>
            <p style="color: <?php echo $type=='success' ? '#27ae60' : '#ff4d4d'; ?>"><?php echo $msg; ?></p>
        <?php endif; ?>
        
        <form method="POST">
            <input type="email" name="email" placeholder="Votre email" required 
                   style="width:100%; padding:10px; margin:20px 0; border-radius:5px; border:1px solid #ccc;">
            <button type="submit" class="btn">Envoyer le lien</button>
        </form>
        <br>
        <a href="indexL.html" style="text-decoration:none; color:#1a4a72;">Retour à la connexion</a>
    </div>
</body>
</html>