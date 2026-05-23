<?php
session_start();
include("../config.php");

// 🔒 sécurité admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../indexL.html");
    exit();
}

if(isset($_GET['id'])){

    $id = mysqli_real_escape_string($conn, $_GET['id']);

    // 🔍 récupérer image et destination (pour l'email)
    $result = mysqli_query($conn, "SELECT photo, destination FROM voyages WHERE idVoyage=$id");
    $row = mysqli_fetch_assoc($result);

    if($row){
        $photo = $row['photo'];
        $destination = $row['destination'];

        // --- ENVOI DES EMAILS ---
        $sqlClients = "SELECT u.email, u.nom FROM reservations r JOIN users u ON r.idClient = u.id WHERE r.idVoyage = $id";
        $resultClients = mysqli_query($conn, $sqlClients);

        if(mysqli_num_rows($resultClients) > 0){
            // CORRECTION DES CHEMINS ICI :
            require '../PHPMailer/src/PHPMailer.php';
            require '../PHPMailer/src/SMTP.php';
            require '../PHPMailer/src/Exception.php';

            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'voyagea67@gmail.com'; 
                $mail->Password = 'zmlcdxdmoszmzvvx'; 
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;
                $mail->setFrom('voyagea67@gmail.com', 'TravelX Agency');
                $mail->isHTML(true);
                $mail->CharSet = 'UTF-8';

                while($client = mysqli_fetch_assoc($resultClients)){
                    $mail->clearAddresses();
                    $mail->addAddress($client['email']);
                    $mail->Subject = "Annulation de votre voyage : $destination";
                    $mail->Body = "Bonjour {$client['nom']}, le voyage vers <b>$destination</b> est annulé.";
                    $mail->send();
                }
            } catch (Exception $e) {
                // On ignore l'erreur d'envoi pour ne pas bloquer la suppression
            }
        }

        // 🗑️ supprimer image du dossier
        $filePath = "../uploads/" . $photo;
        if(file_exists($filePath)){
            unlink($filePath);
        }
    }

    // 🗑️ supprimer les réservations (pour éviter de bloquer la suppression du voyage)
    mysqli_query($conn, "DELETE FROM reservations WHERE idVoyage=$id");

    // 🗑️ supprimer de la base
    $sql = "DELETE FROM voyages WHERE idVoyage=$id";

    if(mysqli_query($conn, $sql)){
        header("Location: dashboard.php?deleted=1");
    } else {
        echo "Erreur: " . mysqli_error($conn);
    }
}

?>