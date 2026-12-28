<?php
session_start();
require_once 'database.php';
require_once __DIR__ . '/config.php';

$ip = $_SERVER['REMOTE_ADDR']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = $_POST['pseudo'];
    $mot_de_passe = $_POST['password'];

    if (connexion($pdo, $pseudo, $mot_de_passe)) {
        header('Location: index.php');
    } else {
        echo "Erreur lors de la connexion.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Sportdle</title>
</head>

<body>
    <header>
        <button type="button">☰</button>
        <a href="index.php" id="connexion">
            <h1>Sportdle</h1>
        </a>
        <button type="button">⚙</button>
    </header>
    <main>
        <h2>Connexion</h2>
        <form action="login.php" method="post" id="loginForm">
            <div>
                <label for="pseudo" class="important-text" id="idmp">Pseudo :</label>
                <input type="pseudo" id="pseudo" name="pseudo" required>
            </div>
            <div>
                <label for="password" class="important-text" id="idmp">Mot de passe :</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="widget-login">
                <label>
                    <input type="checkbox" name="remember-me" value="remember-me">
                    Se souvenir de moi
                </label>
                <label class="important-text">
                    <a href="#">Mot de passe oublié ?</a>
                </label>
            </div>
            <div>
                <button class="button-connection" type="submit">Se connecter</button>

            </div>
        </form>
        <a href="creation.php">
            <button class="button">Créer un compte</button>
        </a>

    </main>
</body>

</html>