
<?php
session_start();
include("config.php");

$email = mysqli_real_escape_string($conn, $_POST['email']);
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) == 1){

    $user = mysqli_fetch_assoc($result);

    if(password_verify($password, $user['motDePasse'])){

        // Check verification ONLY for clients
        if($user['role'] == 'client' && $user['verified'] == 0){
            header("Location: indexL.html?error=verify");
            exit();
        }

        //  Store session data
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nom'] = $user['nom'];

        // Redirect
        if($user['role'] == 'admin'){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: client/home.php");
        }
        exit();

    } else {
        header("Location: indexL.html?error=wrong_password");
        exit();
    }

} else {
    header("Location: indexL.html?error=user_not_found");
    exit();
}
?>