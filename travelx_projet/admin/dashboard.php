<?php
session_start();

// 🔒 Protect page
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: ../indexL.html");
    exit();
}
?>

<?php if(isset($_GET['success'])){ ?>
    <p style="color:green;">Voyage ajouté avec succès </p>
<?php } ?>




<?php if(isset($_GET['deleted'])){ ?>
    <p style="color:red;">Voyage supprimé avec succès </p>
<?php } ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Agence Voyage</title>
    <link rel="stylesheet" href="dash.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <div class="sidebar">
        <div class="logo" style="padding: 25px 10px; text-align: center; background: rgba(0,0,0,0.2);">
        <h2 style="color: #ffffff !important; font-weight: 800; font-size: 22px; text-transform: uppercase; margin: 0; display: block;">
            <i class="fa-solid fa-plane-departure" style="color: #f1c40f; margin-right: 8px;"></i>
            Travel<span style="color: #f1c40f;">X</span>
        </h2>
    </div>
        <nav>
            <ul>
                <li><a href="#" onclick="showSection('ajouter')"><i class="fa-solid fa-plus"></i> Ajouter Voyage</a></li>
                <li><a href="#" onclick="showSection('gerer')"><i class="fa-solid fa-plane"></i> Gérer Voyages</a></li>
                <li><a href="#" onclick="showSection('reservations')"><i class="fa-solid fa-list-check"></i> Réservations</a></li>
                <li class="logout"><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a></li>
            </ul>
        </nav>
    </div>

    <div class="main-content">
        
        <section id="ajouter" class="admin-section">
            <div class="card">
                <h2><i class="fa-solid fa-circle-plus"></i> Ajouter un nouveau voyage</h2>
                <form action="process_voyage.php" method="POST" enctype="multipart/form-data" class="grid-form">
                    <div class="input-group">
                        <label>Destination</label>
                        <input type="text" name="destination" placeholder="Ex: Paris, France" required>
                    </div>
                    <div class="input-group">
                        <label>Prix (DA)</label>
                        <input type="number" step="0.01" name="prix" placeholder="0.00" required>
                    </div>
                    <div class="input-group">
                        <label>Date de Départ</label>
                        <input type="date" name="dateDepart" required>
                    </div>
                    <div class="input-group">
                        <label>Heure de Départ</label>
                        <input type="time" name="heureDepart" required>
                    </div>
                    <div class="input-group">
                        <label>Date de Retour</label>
                        <input type="date" name="dateRetour" required>
                    </div>
                    <div class="input-group">
                        <label>Heure de Retour</label>
                        <input type="time" name="heureRetour" required>
                    </div>
                    <div class="input-group">
                        <label>Places Disponibles</label>
                        <input type="number" name="places" placeholder="Ex: 50" required>
                    </div>
                    <div class="input-group">
                        <label>Photo de la destination</label>
                        <input type="file" name="photo" accept="image/*" required>
                    </div>
                    <button type="submit" name="submit" class="btn-primary">Enregistrer le Voyage</button>
                </form>
            </div>
        </section>

        

       <section id="gerer" class="admin-section" style="display:none;">
    <div class="card">
        <h2><i class="fa-solid fa-list-check"></i> Liste des Voyages</h2>
        
        <div class="table-responsive">
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Destination</th>
                        <th>Prix</th>
                        <th>Départ</th>
                        <th>Places</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include("../config.php");
                    $sql = "SELECT * FROM voyages ORDER BY idVoyage DESC";
                    $result = mysqli_query($conn, $sql);

                    if(mysqli_num_rows($result) > 0){
                        while($row = mysqli_fetch_assoc($result)){
                    ?>
                    <tr>
                       <td style="width:130px;">
    <img src="../uploads/<?php echo $row['photo']; ?>" class="table-img">
</td>

                        <td class="dest"><?php echo $row['destination']; ?></td>

                        <td><?php echo $row['prix']; ?> DA</td>

                        <td>
                            <?php echo $row['dateDepart']; ?><br>
                            <small><?php echo $row['heureDepart']; ?></small>
                        </td>

                        <td>
                            <span class="badge">
                                <?php echo $row['placesDisponibles']; ?>
                            </span>
                        </td>

                        <td>
                            <div class="action-buttons">
                               

                                <a href="delete_voyage.php?id=<?php echo $row['idVoyage']; ?>" 
                                   onclick="return confirm('Supprimer ce voyage ?');"
                                   class="btn-delete-link">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align:center;'>Aucun voyage trouvé</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!--reservation-->


<section id="reservations" class="admin-section" style="display:none;">
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-list-check"></i> Liste des Réservations</h2>
            
          
        </div>

        <div class="table-container">
            <?php
include("../config.php");



$sqlRes = "SELECT r.idReservation, r.idVoyage, r.nbPlacesReservees, r.dateReservation, 
           u.nom as nomClient, v.destination 
           FROM reservations r
           JOIN users u ON r.idClient = u.id
           JOIN voyages v ON r.idVoyage = v.idVoyage
           
           ORDER BY r.dateReservation DESC";
// ... reste du code pour afficher le tableau
?>
            <table class="styled-table">
                <thead>
                    <tr>
                        <th>ID Res.</th>
                        <th>ID Voyage</th> <th>Nom du Client</th>
                        <th>Destination</th>
                        <th>Places</th>
                        <th>Date Réservation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    include("../config.php");
                    
                    // Gestion du filtre
                    $filterQuery = "";
                    if(isset($_GET['filter_id']) && !empty($_GET['filter_id'])) {
                        $idF = mysqli_real_escape_string($conn, $_GET['filter_id']);
                        $filterQuery = " WHERE r.idVoyage = '$idF' ";
                    }

                    $sqlRes = "SELECT r.idReservation, r.idVoyage, r.nbPlacesReservees, r.dateReservation, 
                               u.nom as nomClient, v.destination 
                               FROM reservations r
                               JOIN users u ON r.idClient = u.id
                               JOIN voyages v ON r.idVoyage = v.idVoyage
                               $filterQuery
                               ORDER BY r.dateReservation DESC";
                    
                    $resultRes = mysqli_query($conn, $sqlRes);

                    if(mysqli_num_rows($resultRes) > 0){
                        while($row = mysqli_fetch_assoc($resultRes)){
                    ?>
                    <tr>
                        <td>#<?php echo $row['idReservation']; ?></td>
                        <td style="font-weight: bold; color: #04619e;">
                            Voyage #<?php echo $row['idVoyage']; ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($row['nomClient']); ?></strong></td>
                        <td><?php echo htmlspecialchars($row['destination']); ?></td>
                        <td style="text-align:center;"><?php echo $row['nbPlacesReservees']; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($row['dateReservation'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="annuler_reservation_admin.php?id=<?php echo $row['idReservation']; ?>&idVoyage=<?php echo $row['idVoyage']; ?>&nbPlaces=<?php echo $row['nbPlacesReservees']; ?>" 
                                   onclick="return confirm('Voulez-vous vraiment annuler cette réservation ?')"
                                   class="btn-delete-link">
                                    <i class="fa-solid fa-trash-can"></i> Annuler
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align:center;'>Aucune réservation trouvée.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</section>





    </div>

    <script>
        function showSection(id) {
            // Hide all sections
            document.querySelectorAll('.admin-section').forEach(section => {
                section.style.display = 'none';
            });
            // Show the selected one
            document.getElementById(id).style.display = 'block';
        }


        window.onload = function() {
    const urlParams = new URLSearchParams(window.location.search);
    const section = urlParams.get('section');
    
    // Si l'URL contient ?section=reservations, on affiche cette section directement
    if (section) {
        showSection(section);
    }
};
    </script>
</body>
</html>