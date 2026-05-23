<?php
session_start();
include("../config.php");

// Sécurité : Vérifier si l'utilisateur est bien un client
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'client'){
    header("Location: ../indexL.html");
    exit();
}

// Vérifier si on a bien reçu un ID de voyage
if(isset($_POST['idVoyage'])){
    $idVoyage = mysqli_real_escape_string($conn, $_POST['idVoyage']);
    
    // Requête pour récupérer toutes les infos du voyage
    $sql = "SELECT * FROM voyages WHERE idVoyage = '$idVoyage'";
    $result = mysqli_query($conn, $sql);
    $voyage = mysqli_fetch_assoc($result);

    if(!$voyage){
        echo "Voyage introuvable.";
        exit();
    }
} else {
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails - <?php echo $voyage['destination']; ?></title>
    <link rel="stylesheet" href="home.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        /* 1. STRUCTURE GLOBALE */
        body {
            margin: 0;
            padding-top: 90px;
            background-color: #f4f7f6;
            font-family: Arial, sans-serif;
        }

        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 70px;
            background-color: #1a4a72;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 5%;
            box-sizing: border-box;
        }

        /* 2. CONTENEUR PRINCIPAL */
         .details-container { 
    max-width: 800px; 
    width: 95%; /* Prend presque tout l'espace sur petit écran */
    margin: 20px auto 50px auto;
    padding: 15px; 
    background: #fff; 
    border-radius: 10px; 
    box-shadow: 0 4px 15px rgba(0,0,0,0.1); 
    box-sizing: border-box; /* Évite que le padding ne fasse déborder le conteneur */
}

        .details-img { 
            width: 100%; 
            height: auto;
            max-height: 450px;
            border-radius: 10px; 
            object-fit: cover; 
        }

        .price-tag { 
            display: block;
            font-size: 32px; 
            color: #27ae60; 
            font-weight: bold; 
            margin: 15px 0;
        }

        /* 3. BLOC TECHNIQUE */
        .technical-details {
            background: #f8f9fa;
            padding: 20px;
            border-left: 5px solid #1a4a72;
            margin-top: 25px;
            border-radius: 8px;
        }

        .technical-details h4 {
            margin-top: 0;
            color: #1a4a72;
            text-transform: uppercase;
            font-size: 16px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }

        .technical-details ul {
            list-style: none;
            padding: 0;
            margin: 15px 0 0 0;
        }

        .technical-details li {
            padding: 8px 0;
            border-bottom: 1px dotted #ccc;
            font-size: 15px;
            color: #333;
        }

        .technical-details strong {
            color: #1a4a72;
            display: inline-block;
            width: 180px; 
        }

        /* 4. SÉLECTEUR DE PLACES (Style Capture d'écran 2026-05-08 225839.png) */
        .reservation-selector {
            margin-top: 30px;
            text-align: center;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #eee;
            border-radius: 10px;
        }

        .quantity-control {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 25px;
            margin-top: 15px;
        }

        .qty-btn {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            border: none;
            background-color: #4b5563; /* Gris foncé de la capture */
            color: white;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .qty-btn:hover {
            background-color: #1f2937;
        }

        #displayQty {
            font-size: 28px;
            font-weight: bold;
            min-width: 40px;
        }

        .btn-reserver {
            width: 100%;
            background: #1a4a72;
            color: white;
            border: none;
            padding: 15px;
            font-size: 18px;
            border-radius: 8px;
            margin-top: 20px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>

<header>
    <div class="logo"  text-align: center; background: rgba(0,0,0,0.2);">
        <h2 style="color: #ffffff !important; font-weight: 800; font-size: 22px; text-transform: uppercase; margin: 0; display: block;">
            <i class="fa-solid fa-plane-departure" style="color: #f1c40f; margin-right: 8px;"></i>
            Travel<span style="color: #f1c40f;">X</span>
        </h2>
    </div>
    <nav>
        <a href="home.php" style="color:white; text-decoration:none; margin-right:20px;">Accueil</a>
        <a href="mes_reservations.php">Mes Réservations</a>
        <a href="contact.php">Contact</a>
        <a href="logout.php" style="color:white; text-decoration:none;">Déconnexion</a>
    </nav>
</header>

<div class="details-container">
    <img src="../uploads/<?php echo $voyage['photo']; ?>" class="details-img">
    
    <h1><?php echo $voyage['destination']; ?></h1>
    <p class="price-tag"><?php echo $voyage['prix']; ?> DA</p>
    
    <hr>
    
    <div class="technical-details">
        <h4>PLANNING DU VOYAGE</h4>
        <ul>
            <li><strong>Départ :</strong> Le <?php echo $voyage['dateDepart']; ?> à <?php echo $voyage['heureDepart']; ?></li>
            <li><strong>Retour :</strong> Le <?php echo $voyage['dateRetour']; ?> à <?php echo $voyage['heureRetour']; ?></li>
            <li><strong>Places restantes :</strong> <?php echo $voyage['placesDisponibles']; ?></li>
            
        </ul>
    </div>

    <!-- SÉLECTEUR DE PLACES -->
    <div class="reservation-selector">
        <p><strong>Combien de places souhaitez-vous réserver ?</strong></p>
        <div class="quantity-control">
            <button type="button" class="qty-btn" onclick="updateQty(-1)">-</button>
            <span id="displayQty">1</span>
            <button type="button" class="qty-btn" onclick="updateQty(1)">+</button>
        </div>
    </div>

    <!-- Formulaire de réservation -->
    <form action="confirmer_resa.php" method="POST" id="formResa">
        <input type="hidden" name="idVoyage" value="<?php echo $voyage['idVoyage']; ?>">
        <!-- Ce champ caché envoie le nombre de places à PHP -->
        <input type="hidden" name="nbPlaces" id="nbPlacesInput" value="1">

        
      <button type="button" onclick="reserverVoyage()" class="btn-reserver">
         Réserver maintenant
      </button>
    </form>
</div>

<script>
    let currentQty = 1;
    const maxPlaces = <?php echo $voyage['placesDisponibles']; ?>;

    function updateQty(change) {
        currentQty += change;

        // Empêcher d'aller en dessous de 1 ou au dessus du stock
        if (currentQty < 1) currentQty = 1;
        if (currentQty > maxPlaces) currentQty = maxPlaces;

        // Mise à jour de l'affichage et du formulaire
        document.getElementById('displayQty').innerText = currentQty;
        document.getElementById('nbPlacesInput').value = currentQty;
    }
</script>
<script>
function reserverVoyage() {
    const idVoyage = document.getElementsByName('idVoyage')[0].value;
    const nbPlaces = document.getElementById('nbPlacesInput').value;

    // Création de l'envoi AJAX
    const xhr = new XMLHttpRequest();
    xhr.open("POST", "confirmer_resa.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function() {
        if (this.readyState === XMLHttpRequest.DONE && this.status === 200) {
            // Affiche le message de réussite sans quitter la page de détails
            alert("✅ " + this.responseText);
            // Redirection seulement après avoir cliqué sur OK
            window.location.href = 'home.php';
        }
    };

    xhr.send("idVoyage=" + idVoyage + "&nbPlaces=" + nbPlaces);
}
</script>
</body>
</html>