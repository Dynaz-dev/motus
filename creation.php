<?php
require_once 'database.php';
require_once __DIR__ . '/config.php';

$hash = password_hash($MotDePasse, PASSWORD_DEFAULT);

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
            <form action="creation.php" method="post" id="loginForm">
                <ul>
                    <li>
                        <label for="lastname" class="important-text">Nom</label>
                        <input type="text" id="lastname" name="lastname" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="firstname" class="important-text">Prénom</label>
                        <input type="text" id="firstname" name="firstname" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="pseudo" class="important-text">Pseudo</label>
                        <input type="text" id="pseudo" name="pseudo" value="<?= htmlspecialchars($_POST['pseudo'] ?? '') ?>" required>
                    </li>
                    <li>
                        <label for="mail" class="important-text">Email</label>
                        <input type="email" id="mail" name="mail" value="<?= htmlspecialchars($_POST['mail'] ?? '') ?>" required>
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