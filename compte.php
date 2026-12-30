<?php
session_start();

if(!isset($_SESSION['pseudo'])){
    header('Location: login.php');
    exit;
}

$pseudo = $_SESSION['pseudo'];

?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Mon compte - Sportdle</title>
</head>

<body>

    <header>
        <button type="button">☰</button>

        <a href="index.php" class="h1">
            <h1>Sportdle</h1>
        </a>

        <div>
            <a href="index.php" class="btn-connexion">Retour au jeu</a>
            <button type="button">⚙</button>
        </div>
    </header>
    <main>
        <h2>Mon compte</h2>

        <p>Bienvenue <?php echo htmlspecialchars($pseudo); ?> !</p>

        <section>
            <h3>Mes statistiques</h3>

        </section>
    </main>

</body>
</html>
