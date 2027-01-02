<?php
session_start();
require_once 'database.php';

if (isset($_POST['deconnexion'])) {
    $_SESSION = [];
    session_destroy();

    header("Location: login.php");
    exit();
}


if(!isset($_SESSION['pseudo'])){
    header('Location: login.php');
    exit;
}

$pseudo = $_SESSION['pseudo'];

$idUtilisateur = getIdUtilisateur($pdo, $pseudo);
$stats = getStatistique($pdo, $idUtilisateur); 
$classement = getClassement($pdo, $stats['victoires'], $stats['temps_moyen']);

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
        <div>
            <a href="index.php" class="btn-connexion">Retour au jeu</a>
            
        </div>

        <a href="index.php" class="h1">
            <h1>Sportdle</h1>
        </a>
        <div>
            <form method="POST">
                <button type="submit" name="deconnexion" class="btn-deconnexion">
                    Déconnexion
                </button>
            </form>
        </div>
        
    </header>
    
<main class="compte-container">

    <div class="compte-intro">
        <p class="compte-sous-titre">ESPACE JOUEUR</p>

        <h2>Mon compte</h2>

        <p class="compte-bienvenue">
            Content de te revoir,
         <strong><?= htmlspecialchars($pseudo) ?></strong> !
        </p>
    </div>

    <section class="statistiques">

        <h3>Mes statistiques</h3>

        <div class="stats-grid">

            <div class="stat-card">
                <p class="stat-valeur"><?= $stats['victoires'] ?></p>
                <p>Victoires</p>
            </div>

            <div class="stat-card">
                <p class="stat-valeur"><?= $stats['defaites'] ?></p>
                <p>Défaites</p>
            </div>

            <div class="stat-card">
                <p class="stat-valeur"><?= $stats['abandons'] ?></p>
                <p>Abandons</p>
            </div>

            <div class="stat-card">
                <p class="stat-valeur">
                    <?= $stats['temps_moyen'] !== null
                        ? round($stats['temps_moyen']) . ' s'
                        : '--' ?>
                </p>
                <p>Temps moyen</p>
            </div>

        </div>

        <div class="classement-card">
            <p>Classement mondial</p>
            <strong>#<?= $classement ?></strong>
        </div>

    </section>

</main>


</body>
</html>
