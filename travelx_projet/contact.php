<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Contact - TravelX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body {
            margin: 0;
            padding-top: 100px;
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            justify-content: center;
        }

        /* Réutilisation de ton Header */
        header {
            position: fixed;
            top: 0; left: 0;
            width: 100%;
            height: 70px;
            background-color: #1a4a72;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 5%;
            box-sizing: border-box;
            color: white;
        }

        .contact-card {
            background: white;
            width: 400px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            text-align: center;
        }

        .contact-card h2 {
            color: #333;
            font-size: 20px;
            margin-bottom: 25px;
            font-weight: 600;
        }

        .contact-item {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            text-align: left;
            transition: transform 0.2s;
        }

        .contact-item:hover {
            transform: translateY(-3px);
        }

        .contact-item i {
            color: #1a4a72; /* Ton bleu marine */
            font-size: 18px;
            margin-right: 10px;
        }

        .label {
            font-weight: bold;
            color: #666;
            display: inline-block;
            margin-bottom: 5px;
        }

        .value {
            display: block;
            color: #333;
            font-size: 16px;
            text-decoration: none;
        }

        .logo { font-size: 24px; font-weight: bold; }
        nav a { color: white; text-decoration: none; margin-left: 20px; }
       /* --- AJUSTEMENT POUR TÉLÉPHONE --- */
@media screen and (max-width: 768px) {
    /* 1. On ajuste le header pour que le menu ne dépasse pas */
    header {
        height: auto;
        flex-direction: column;
        padding: 10px;
    }

    header nav {
        margin-top: 10px;
        display: flex;
        gap: 10px;
        flex-wrap: wrap; /* Permet aux liens de passer à la ligne si besoin */
        justify-content: center;
    }

    header nav a {
        font-size: 14px;
        margin-left: 0;
    }

    /* 2. On rend la carte adaptative (elle prend la largeur de l'écran) */
    .contact-card {
        width: 90% !important; /* Force la largeur à 90% du téléphone */
        padding: 20px;
        margin-top: 40px; /* Espace pour ne pas coller au header */
    }

    /* 3. On aligne les icônes et le texte proprement */
    .contact-item {
        flex-direction: column;
        text-align: center;
        gap: 5px;
    }

    .contact-item i {
        margin-bottom: 5px;
    }
}
    </style>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <a href="index.html">Accueil</a>
        <a href="indexL.html">Connexion</a>
    </nav>
</header>

<div class="contact-card">
    <h2>Contactez-nous</h2>

    <div class="contact-item">
        <i class="fa-solid fa-phone"></i>
        <span class="label">Téléphone</span>
        <span class="value">+213 (0) 555 12 34 56</span>
    </div>

    <div class="contact-item">
        <i class="fa-solid fa-envelope"></i>
        <span class="label">Courriel</span>
        <a href="mailto:voyagea67@gmail.com" class="value">voyagea67@gmail.com</a>
    </div>

    <div class="contact-item">
        <i class="fa-solid fa-location-dot"></i>
        <span class="label">Emplacement</span>
        <span class="value">06, Boulevard de la Liberté, Béjaïa, Algérie</span>
    </div>
</div>

</body>
</html>