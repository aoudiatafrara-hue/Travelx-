<?php
session_start();
include("../config.php");

// sécurité admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../indexL.html");
    exit();
}

if(isset($_POST['submit'])){

    $destination = $_POST['destination'];
    $prix = $_POST['prix'];
    $dateDepart = $_POST['dateDepart'];
    $heureDepart = $_POST['heureDepart'];
    $dateRetour = $_POST['dateRetour'];
    $heureRetour = $_POST['heureRetour'];
    $places = $_POST['places'];

    // 📸 gestion image
    $photoName = $_FILES['photo']['name'];
    $photoTmp = $_FILES['photo']['tmp_name'];

    $uploadPath = "../uploads/" . $photoName;

    move_uploaded_file($photoTmp, $uploadPath);

    // 🗄️ insertion DB
    $sql = "INSERT INTO voyages 
    (destination, prix, dateDepart, heureDepart, dateRetour, heureRetour, placesDisponibles, photo)
    VALUES 
    ('$destination', '$prix', '$dateDepart', '$heureDepart', '$dateRetour', '$heureRetour', '$places', '$photoName')";

    if(mysqli_query($conn, $sql)){
        header("Location: dashboard.php?success=1");
    } else {
        echo "Erreur: " . mysqli_error($conn);
    }
}
?>