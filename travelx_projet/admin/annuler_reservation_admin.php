<?php
session_start();
include("../config.php");

// Sécurité admin
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../indexL.html");
    exit();
}

if(isset($_GET['id']) && isset($_GET['idVoyage']) && isset($_GET['nbPlaces'])){
    $idRes = mysqli_real_escape_string($conn, $_GET['id']);
    $idVoyage = mysqli_real_escape_string($conn, $_GET['idVoyage']);
    $nbPlaces = intval($_GET['nbPlaces']);

    // 1. Supprimer la réservation
    $sqlDelete = "DELETE FROM reservations WHERE idReservation = '$idRes'";
    
    if(mysqli_query($conn, $sqlDelete)){
        // 2. Rendre les places au voyage
        $sqlUpdate = "UPDATE voyages SET placesDisponibles = placesDisponibles + $nbPlaces WHERE idVoyage = '$idVoyage'";
        mysqli_query($conn, $sqlUpdate);
        
        header("Location: dashboard.php?cancelled=success");
    } else {
        echo "Erreur lors de l'annulation.";
    }
} else {
    header("Location: dashboard.php");
}
?>