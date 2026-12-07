<?php
session_start();

$mots = [
    "BALLON",
    "PANIER",
    "JOUEUR",
    "TENNIS",
    "BASKET",
    "VOLLEY",
    "HOCKEY",
    "KARATE",
    "AVIRON",
    "SQUASH",
    "SPRINT",
    "COURSE",
    "PELOTE",
    "DRIBLE",
    "TACLES",
    "MATCHS",
    "BUTEUR",
    "FAUTES",
    "REVERS",
    "PLAQUE",
    "MUSCLE",
    "CARDIO",
    "RAPPEL",
    "EQUIPE",
    "GAGNER",
    "FINALE",
    "ARENES",
    "POTEAU",
    "FILETS",
    "DEPART",
    "RELAIS",
    "CRAMPE"
];

if (!isset($_SESSION['motMystere'])) {
    $_SESSION['motMystere'] = $mots[array_rand($mots)];
    $_SESSION['tentatives'] = [];
    $_SESSION['essais'] = 0;
    $_SESSION['termine'] = false;
}

if (isset($_POST['retry'])) {
    session_destroy();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$_SESSION['tentatives'] = $_SESSION['tentatives'] ?? [];
$_SESSION['essais'] = $_SESSION['essais'] ?? 0;
$_SESSION['termine'] = $_SESSION['termine'] ?? false;

if (isset($_POST['valider']) && !$_SESSION['termine']) {

    $try = strtoupper(trim($_POST['try'] ?? ''));

    if (strlen($try) === 6 && ctype_alpha($try)) {
        # lettres bien placées
        $propLettres = str_split($try);
        $secretLettres = str_split($_SESSION['motMystere']);

        $longueur = 6;

        $resultat = array_fill(0, $longueur, 'absente');

        for ($i = 0; $i < $longueur; $i++) {
            if ($propLettres[$i] === $secretLettres[$i]) {
                $resultat[$i] = 'bien-placee';
            }
        }

        # lettres mal placées
        for ($i = 0; $i < $longueur; $i++) {
            if ($resultat[$i] === 'absente') {
                $indexTrouve = array_search($propLettres[$i], $secretLettres);

                if ($indexTrouve !== false) {
                    $resultat[$i] = 'mal-placee';
                }
            }
        }

        $_SESSION['tentatives'][] = [
            'mot' => $try,
            'resultat' => $resultat
        ];

        $_SESSION['essais']++;

        if ($try === $_SESSION['motMystere']) {

            $_SESSION['message'] = "Bravo ! Tu as trouvé le mot !";
            $_SESSION['termine'] = true;
        } elseif ($_SESSION['essais'] >= 6) {

            $_SESSION['message'] = "Perdu ! Le mot était " . $_SESSION['motMystere'];
            $_SESSION['termine'] = true;
        } else {

            $_SESSION['message'] = "Ce n'est pas le bon mot, essaie encore !";
        }
    } else {

        $_SESSION['message'] = "Tu dois saisir exactement 6 lettres.";
    }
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
        <a href="index.php" id="connexion">
            <h1>Sportdle</h1>
        </a>
        <div>
            <a href="login.php" class="btn-connexion" id="connexion">Connexion</a>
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

        <form method="post">
            <button type="submit" name="retry">"Retry"</button>
        </form>

        <form method="POST" id="formJeu">

            <!-- Champ caché contenant le mot proposé -->
            <input
                type="hidden"
                name="try"
                id="tryInput"
                value="">
            <input type="hidden" name="nb_tentatives" id="nb_tentatives" value="<?= $_POST["nb_tentatives"] ?? 0 ?>">
            <div id="grille">

                <?php for ($ligne = 0; $ligne < 6; $ligne++): ?>

                    <?php
                    $tentative = $_SESSION['tentatives'][$ligne] ?? null;

                    $lettres = $tentative ? str_split($tentative['mot']) : [];
                    $resultats = $tentative['resultat'] ?? [];
                    ?>

                    <?php for ($colonne = 0; $colonne < 6; $colonne++): ?>

                        <div class="case">
                            <?= htmlspecialchars($lettres[$colonne] ?? '') ?>
                        </div>

                    <?php endfor; ?>

                <?php endfor; ?>

            </div>

            <!-- Bouton de validation masqué -->
            <button
                type="submit"
                name="valider"
                id="valider"
                style="display:none;">
                Valider
            </button>

        </form>

        <!-- Clavier virtuel -->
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

    </main>

    <script src="script.js"></script>

</body>

</html>