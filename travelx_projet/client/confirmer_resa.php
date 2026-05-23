<?php
session_start();
include("../config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idVoyage'])) {
    $idClient = $_SESSION['user_id']; 
    $idVoyage = mysqli_real_escape_string($conn, $_POST['idVoyage']);
    $nbPlacesAjoutees = intval($_POST['nbPlaces']);

    // 1. On vérifie d'abord la disponibilité totale dans la table voyages
    $checkVoyage = mysqli_query($conn, "SELECT destination, placesDisponibles FROM voyages WHERE idVoyage = '$idVoyage'");
    $voyage = mysqli_fetch_assoc($checkVoyage);

    if ($voyage && $voyage['placesDisponibles'] >= $nbPlacesAjoutees) {
        
        // 2. On vérifie si le client a DEJÀ une réservation pour ce voyage
        $checkExist = mysqli_query($conn, "SELECT idReservation, nbPlacesReservees FROM reservations 
                                           WHERE idClient = '$idClient' AND idVoyage = '$idVoyage'");
        
        if (mysqli_num_rows($checkExist) > 0) {
            // CAS : MISE À JOUR (Le client ajoute des places à sa commande actuelle)
            $rowResa = mysqli_fetch_assoc($checkExist);
            
            $sqlAction = "UPDATE reservations 
                          SET nbPlacesReservees = nbPlacesReservees + $nbPlacesAjoutees 
                          WHERE idClient = '$idClient' AND idVoyage = '$idVoyage'";
            
            $message = "Votre réservation pour " . htmlspecialchars($voyage['destination']) . " a été mise à jour (+ $nbPlacesAjoutees places) !";
        } else {
            // CAS : NOUVELLE INSERTION
            $sqlAction = "INSERT INTO reservations (idClient, idVoyage, nbPlacesReservees, dateReservation) 
                          VALUES ('$idClient', '$idVoyage', '$nbPlacesAjoutees', NOW())";
            
            $message = "Réservation réussie pour " . htmlspecialchars($voyage['destination']) . " !";
        }

        // 3. Exécution de l'action (Update ou Insert) et mise à jour du stock global
        if (mysqli_query($conn, $sqlAction)) {
            mysqli_query($conn, "UPDATE voyages SET placesDisponibles = placesDisponibles - $nbPlacesAjoutees WHERE idVoyage = '$idVoyage'");
            echo $message;
        }

    } else {
        echo "Erreur : Il ne reste que " . ($voyage['placesDisponibles'] ?? 0) . " places disponibles.";
    }
}
?>