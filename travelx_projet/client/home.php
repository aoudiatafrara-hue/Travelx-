<?php
session_start();
include("../config.php");

// sécurité client
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'client'){
    header("Location: ../indexL.html");
    exit();
}

$sql = "SELECT * FROM voyages ORDER BY idVoyage DESC";
$result = mysqli_query($conn, $sql);
?> 



<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Utilisateur - TravelX</title>

<link rel="stylesheet" href="home.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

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
       
        <a href="mes_reservations.php">Mes Réservations</a>
        <a href="contact.php">Contact</a>
        <a href="logout.php">Déconnexion</a>
    </nav>
</header>

<!-- HERO -->
<section class="hero">
    <div>
        <h1>Bienvenue </h1>
        <p>Prêt à explorer et réserver vos voyages ?</p>
    </div>
</section>

<!-- VOYAGES -->
<section class="voyages">

    <h2>Voyages Disponibles</h2>

    <div class="cards">

        <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <div class="card">

            <img src="../uploads/<?php echo $row['photo']; ?>">

            <div class="card-content">

                <h3>
                    <?php echo $row['destination']; ?>
                </h3>

                <p>
                     Prix :
                    <?php echo $row['prix']; ?> DA
                </p>

                <p>
                     Départ :
                    <?php echo $row['dateDepart']; ?>
                </p>

                <p>
                     Heure :
                    <?php echo $row['heureDepart']; ?>
                </p>

                <p>
                     Places :
                    <?php echo $row['placesDisponibles']; ?>
                </p>

                <?php
                if($row['placesDisponibles'] <= 0){
                ?>

                    <div class="complet">
                        COMPLET
                    </div>

                <?php
                } else {
                ?>

                <form action="savoir.php" method="POST">

                    <input type="hidden"
                           name="idVoyage"
                           value="<?php echo $row['idVoyage']; ?>">

                    <button type="submit" class="btn">
                        savoir plus
                    </button>

                </form>

                <?php } ?>

            </div>
        </div>

        <?php } ?>

    </div>

</section>

<footer>
    <p>© 2026 TravelX</p>
</footer>



</body>
</html>