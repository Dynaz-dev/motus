<?php
require_once 'database.php';
require_once __DIR__ . '/config.php';

$ip = $_SERVER['REMOTE_ADDR']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $pseudo = $_POST['pseudo'];
    $mot_de_passe = $_POST['password'];

    $ip = $_SERVER['REMOTE_ADDR'];

    if (pseudoExiste($pdo, $pseudo)) {

        echo "Ce pseudo est déjà utilisé.";

    } else {

        if (creerUser($pdo, $nom, $prenom, $pseudo, $mot_de_passe, $ip)) {
            header('Location: login.php');
            exit;
        } else {
            echo "Erreur lors de la création du compte.";
        }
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
        <div class="form-label">
            <form action="creation.php" method="POST" id="loginForm">
                <ul>
                    <li>
                        <label for="nom" class="important-text">Nom</label>
                        <input type="text" id="nom" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="prenom" class="important-text">Prénom</label>
                        <input type="text" id="prenom" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="pseudo" class="important-text">Pseudo</label>
                        <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($_POST['pseudo'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="password" class="important-text">Mot de passe</label>
                        <input type="password" id="password" name="password" minlength="8" required>
                    </li>
                </ul>
                <div class="connection">
                    <button class="button-connection" type="submit">Créer</button>
                </div>
            </form>
        </div>
    </main>
</body>