<?php
session_start();
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idVoyage']) && isset($_POST['nbPlaces'])) {
    $idClient = $_SESSION['user_id'];
    $idVoyage = mysqli_real_escape_string($conn, $_POST['idVoyage']);
    $nbPlaces = intval($_POST['nbPlaces']);

    // 1. Suppression de la réservation (on supprime 1 seule instance pour ce client et ce voyage)
    $sqlDelete = "DELETE FROM reservations WHERE idClient = '$idClient' AND idVoyage = '$idVoyage' LIMIT 1";
    
    if (mysqli_query($conn, $sqlDelete)) {
        // 2. On rend les places au voyage
        $sqlUpdate = "UPDATE voyages SET placesDisponibles = placesDisponibles + $nbPlaces WHERE idVoyage = '$idVoyage'";
        mysqli_query($conn, $sqlUpdate);

        echo "Réservation annulée avec succès. Les places sont de nouveau disponibles.";
    } else {
        echo "Erreur lors de la suppression en base de données.";
    }
}
?>