<?php
session_start();

require_once __DIR__ . '/config.php';
require_once 'database.php';

// Vérifie que le joueur est connecté
if (!isset($_SESSION['pseudo'])) {
    header("Location: login.php");
    exit();
}

$dateAujourdHui = date('Y-m-d');

// Nouvelle journée : on réinitialise les données du jeu
if (
    !isset($_SESSION['date_partie']) ||
    $_SESSION['date_partie'] !== $dateAujourdHui
) {
    unset(
        $_SESSION['motMystere'],
        $_SESSION['tentatives'],
        $_SESSION['essais'],
        $_SESSION['termine'],
        $_SESSION['debut_partie'],
        $_SESSION['partie_deja_jouee']
    );

    $_SESSION['date_partie'] = $dateAujourdHui;

    // Vérifie si le joueur peut commencer une partie
    $partieAutorisee = commencerPartie($pdo, $_SESSION['pseudo']);

    if ($partieAutorisee) {
        $_SESSION['motMystere'] = getMotDuJour($pdo);
        $_SESSION['tentatives'] = [];
        $_SESSION['essais'] = 0;
        $_SESSION['termine'] = false;
        $_SESSION['debut_partie'] = time();
    } else {
        $_SESSION['partie_deja_jouee'] = true;
    }
}

// Valeurs par défaut
$_SESSION['tentatives'] = $_SESSION['tentatives'] ?? [];
$_SESSION['essais'] = $_SESSION['essais'] ?? 0;
$_SESSION['termine'] = $_SESSION['termine'] ?? false;


// On accepte les propositions uniquement si une partie existe
if (
    isset($_POST['valider']) &&
    isset($_SESSION['motMystere']) &&
    !$_SESSION['termine']
) {
    $try = strtoupper(trim($_POST['try'] ?? ''));

    if (strlen($try) === 6 && ctype_alpha($try)) {

        $propLettres = str_split($try);
        $secretLettres = str_split($_SESSION['motMystere']);

        $longueur = 6;
        $resultat = array_fill(0, $longueur, 'absente');
        $lettresRestantes = $secretLettres;

        // Lettres bien placées
        for ($i = 0; $i < $longueur; $i++) {
            if ($propLettres[$i] === $secretLettres[$i]) {
                $resultat[$i] = 'bien-placee';
                $lettresRestantes[$i] = null;
            }
        }

        // Lettres mal placées
        for ($i = 0; $i < $longueur; $i++) {
            if ($resultat[$i] === 'absente') {

                $indexTrouve = array_search(
                    $propLettres[$i],
                    $lettresRestantes,
                    true
                );

                if ($indexTrouve !== false) {
                    $resultat[$i] = 'mal-placee';
                    $lettresRestantes[$indexTrouve] = null;
                }
            }
        }

        $_SESSION['tentatives'][] = [
            'mot' => $try,
            'resultat' => $resultat
        ];

        $_SESSION['essais']++;

        // Victoire
        if ($try === $_SESSION['motMystere']) {

            $_SESSION['message'] = "Bravo ! Tu as trouvé le mot !";
            $_SESSION['termine'] = true;

            $duree = time() - $_SESSION['debut_partie'];

            enregistrerPartie(
                $pdo,
                $_SESSION['pseudo'],
                'victoire',
                $duree
            );

        // Défaite
        } elseif ($_SESSION['essais'] >= 6) {

            $_SESSION['message'] =
                "Perdu ! Le mot était " . $_SESSION['motMystere'];

            $_SESSION['termine'] = true;

            $duree = time() - $_SESSION['debut_partie'];

            enregistrerPartie(
                $pdo,
                $_SESSION['pseudo'],
                'echec',
                $duree
            );

        } else {
            $_SESSION['message'] =
                "Ce n'est pas le bon mot, essaie encore !";
        }

    } else {
        $_SESSION['message'] = "Tu dois saisir exactement 6 lettres.";
    }
}
// Évite de renvoyer le formulaire lorsqu'on actualise la page
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Location: index.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sportdle</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <button type="button">☰</button>

        <a href="index.php" class="h1">
            <h1>Sportdle</h1>
        </a>

        <div>
            <?php if (isset($_SESSION['pseudo'])): ?>

                <a href="compte.php" class="btn-connexion">Mon compte</a>

            <?php else: ?>

                <a href="login.php" class="btn-connexion">Connexion</a>

            <?php endif; ?>

            <button type="button">⚙</button>
        </div>
    </header>

    <main>

        <?php if (isset($_SESSION['message'])): ?>

            <p>
                <?= htmlspecialchars($_SESSION['message']) ?>
            </p>

            <?php unset($_SESSION['message']); ?>

        <?php endif; ?>

        <h2>Bienvenue sur Sportdle</h2>

        <p>Trouve le mot de 6 lettres en 6 tentatives.</p>
        <?php if (isset($_SESSION['partie_deja_jouee'])): ?>

            <p>Tu as déjà joué aujourd'hui. Reviens demain pour découvrir le prochain mot !</p>

        <?php else: ?>
        <form method="POST" id="formJeu">

                <input
                    type="hidden"
                    name="nb_tentatives"
                    id="nb_tentatives"
                    value="<?= (int) $_SESSION['essais'] ?>"
                >

                <input
                    type="hidden"
                    name="try"
                    id="tryInput"
                    value=""
                >

            <div id="grille">

                <?php for ($ligne = 0; $ligne < 6; $ligne++): ?>

                    <?php
                    $tentative = $_SESSION['tentatives'][$ligne] ?? null;

                    $lettres = $tentative ? str_split($tentative['mot']) : [];
                    $resultats = $tentative['resultat'] ?? [];
                    ?>
                    <?php for ($colonne = 0; $colonne < 6; $colonne++): ?>

                        <div class="case <?= $resultats[$colonne] ?? '' ?>">
                            <?= htmlspecialchars($lettres[$colonne] ?? '') ?>
                        </div>

                    <?php endfor; ?>

                <?php endfor; ?>

            </div>

            <button
                type="submit"
                name="valider"
                id="valider"
                style="display:none;">
                Valider
            </button>

        </form>

        <div class="clavier">

            <button type="button">A</button>
            <button type="button">Z</button>
            <button type="button">E</button>
            <button type="button">R</button>
            <button type="button">T</button>
            <button type="button">Y</button>
            <button type="button">U</button>
            <button type="button">I</button>
            <button type="button">O</button>
            <button type="button">P</button>

            <button type="button">Q</button>
            <button type="button">S</button>
            <button type="button">D</button>
            <button type="button">F</button>
            <button type="button">G</button>
            <button type="button">H</button>
            <button type="button">J</button>
            <button type="button">K</button>
            <button type="button">L</button>
            <button type="button">M</button>

            <button
                type="button"
                class="special"
                id="toucheEntree">
                Entrée
            </button>

            <button type="button">W</button>
            <button type="button">X</button>
            <button type="button">C</button>
            <button type="button">V</button>
            <button type="button">B</button>
            <button type="button">N</button>

            <button
                type="button"
                class="special"
                id="effacer">
                ⌫
            </button>

        </div>
        <?php endif; ?>

    </main>

    <script src="script.js"></script>

</body>

</html>