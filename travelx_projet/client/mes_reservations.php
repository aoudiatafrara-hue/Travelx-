<?php
session_start();
include("../config.php");

if(!isset($_SESSION['user_id'])){
    header("Location: ../indexL.html");
    exit();
}

$idClient = $_SESSION['user_id'];

// On ajoute r.idVoyage pour pouvoir l'identifier lors de l'annulation
$sql = "SELECT r.idVoyage, r.nbPlacesReservees, r.dateReservation, v.destination, v.prix, v.photo, v.dateDepart 
        FROM reservations r 
        JOIN voyages v ON r.idVoyage = v.idVoyage 
        WHERE r.idClient = '$idClient' 
        ORDER BY r.dateReservation DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Réservations - TravelX</title>
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            padding-top: 90px;
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        header {
            position: fixed; top: 0; left: 0; width: 100%; height: 70px;
            background-color: #1a4a72; display: flex;
            justify-content: space-between; align-items: center;
            padding: 0 5%; box-sizing: border-box; z-index: 1000;
        }

        .container {
    max-width: 1000px;
    margin: 0 auto;
    padding: 10px; /* Réduit pour gagner de la place sur mobile */
}

        h1 { color: #1a4a72; border-bottom: 2px solid #1a4a72; padding-bottom: 10px; }

        .resa-card {
    display: flex;
    background: white;
    margin-bottom: 20px;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    transition: 0.3s;
    width: 100%; /* Prend tout l'espace du container */
}

        .resa-card:hover { transform: translateY(-5px); }

        .resa-img {
            width: 200px;
            height: 150px;
            object-fit: cover;
        }

        .resa-info {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .dest-name { font-size: 22px; font-weight: bold; color: #1a4a72; margin: 0; }
        
        .badge-qty {
            background: #4b5563;
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 14px;
        }

        .price-info { text-align: right; }
        .total-price { font-size: 20px; color: #27ae60; font-weight: bold; }
        
        /* Style du nouveau bouton Annuler */
        .btn-annuler {
            display: block;
            margin-top: 10px;
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: background 0.2s;
        }

        .btn-annuler:hover {
            background-color: #c0392b;
        }
        
        .no-resa {
            text-align: center;
            padding: 50px;
            background: white;
            border-radius: 10px;
        }
        @media (max-width: 768px) {
    body {
        padding-top: 80px;
    }

    .resa-card {
        flex-direction: column; /* Empile l'image et les infos verticalement */
    }

    .resa-img {
        width: 100%; /* L'image prend toute la largeur */
        height: 200px;
    }

    .resa-info {
        flex-direction: column; /* Empile le texte et le prix/bouton */
        align-items: flex-start;
        padding: 15px;
    }

    .price-info {
        text-align: left;
        width: 100%;
        margin-top: 15px;
        border-top: 1px solid #eee;
        padding-top: 10px;
    }

    .btn-annuler {
        width: 100%; /* Le bouton prend toute la largeur pour être facile à cliquer */
        padding: 12px;
        font-size: 15px;
    }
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
        <a href="contact.php">Contact</a>
        <a href="logout.php" style="color:white; text-decoration:none;">Déconnexion</a>
    </nav>
</header>

<div class="container">
    <h1>Mes Réservations</h1>

    <?php if(mysqli_num_rows($result) > 0): ?>
        <?php while($row = mysqli_fetch_assoc($result)): ?>
            <div class="resa-card">
                <img src="../uploads/<?php echo $row['photo']; ?>" class="resa-img">
                <div class="resa-info">
                    <div>
                        <p class="dest-name"><?php echo $row['destination']; ?></p>
                        <p style="color: #666; margin: 5px 0;">Départ le : <strong><?php echo $row['dateDepart']; ?></strong></p>
                        <span class="badge-qty"><?php echo $row['nbPlacesReservees']; ?> place(s) réservée(s)</span>
                    </div>
                    <div class="price-info">
                        <p style="margin:0; color:#888;">Total payé</p>
                        <p class="total-price"><?php echo ($row['prix'] * $row['nbPlacesReservees']); ?> DA</p>
                        <small>Réservé le <?php echo date('d/m/Y', strtotime($row['dateReservation'])); ?></small>
                        
                        <!-- Bouton d'annulation intégré ici -->
                        <button type="button" class="btn-annuler" 
                                onclick="supprimerResa(<?php echo $row['idVoyage']; ?>, <?php echo $row['nbPlacesReservees']; ?>, this)">
                            Annuler la réservation
                        </button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="no-resa">
            <h3>Vous n'avez pas encore de réservations.</h3>
            <p>Partez à l'aventure dès maintenant !</p>
            <a href="home.php" class="btn" style="display:inline-block; margin-top:10px; background:#1a4a72; color:white; padding:10px 20px; text-decoration:none; border-radius:5px;">Voir les voyages</a>
        </div>
    <?php endif; ?>
</div>

<script>
function supprimerResa(idVoyage, nbPlaces, bouton) {
    if (confirm("⚠️ Voulez-vous vraiment annuler cette réservation ? Les places seront libérées.")) {
        const xhr = new XMLHttpRequest();
        xhr.open("POST", "annuler_resa.php", true);
        xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

        xhr.onreadystatechange = function() {
            if (this.readyState === XMLHttpRequest.DONE && this.status === 200) {
                alert("✅ " + this.responseText);
                
                // On fait disparaître la carte avec une petite animation
                const card = bouton.closest('.resa-card');
                card.style.opacity = '0';
                card.style.transform = 'translateX(20px)';
                setTimeout(() => { 
                    card.remove(); 
                    // Si c'était la dernière carte, on recharge pour afficher le message "Aucune réservation"
                    if(document.querySelectorAll('.resa-card').length === 0) {
                        location.reload();
                    }
                }, 400);
            }
        };
        xhr.send("idVoyage=" + idVoyage + "&nbPlaces=" + nbPlaces);
    }
}
</script>

</body>
</html>