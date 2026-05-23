<?php
include("config.php");

if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($conn, $_GET['token']);
    $result = mysqli_query($conn, "SELECT * FROM users WHERE token='$token'");

    if (mysqli_num_rows($result) == 0) {
        die("Lien invalide ou expiré.");
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $newToken = $_POST['token'];
    $newPassword = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Mettre à jour le mot de passe et vider le token
    $update = "UPDATE users SET motDePasse='$newPassword', token=NULL WHERE token='$newToken'";
    
    if (mysqli_query($conn, $update)) {
        echo "<script>alert('Mot de passe changé avec succès !'); window.location.href='indexL.html';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="styleL.css">
    <title>Nouveau mot de passe</title>
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <div class="container" style="height:auto; padding:40px;">
        <h2>Nouveau mot de passe</h2>
        <form method="POST">
            <input type="hidden" name="token" value="<?php echo $_GET['token']; ?>">
            <input type="password" name="password" placeholder="Nouveau mot de passe" required 
                   style="width:100%; padding:10px; margin:20px 0; border-radius:5px;">
            <button type="submit" class="btn">Enregistrer</button>
        </form>
    </div>
</body>
</html>