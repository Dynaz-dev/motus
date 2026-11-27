<?php
session_start();

$mots = [
    "BALLON", "PANIER", "JOUEUR", "TENNIS",
    "BASKET", "VOLLEY", "HOCKEY", "KARATE",
    "AVIRON", "SQUASH", "SPRINT", "COURSE",
    "PELOTE", "DRIBLE", "TACLES", "MATCHS",
    "BUTEUR", "FAUTES", "REVERS", "PLAQUE",
    "MUSCLE", "CARDIO", "RAPPEL", "EQUIPE",
    "GAGNER", "FINALE", "ARENES", "POTEAU",
    "FILETS", "DEPART", "RELAIS", "CRAMPE"
];

if (!isset($_SESSION['motMystere'])) {

    $_SESSION['motMystere'] = $mots[array_rand($mots)];
    $_SESSION['proposition'] = "";
    $_SESSION['essais'] = 0;
    $_SESSION['termine'] = false;
}
if (!isset($_SESSION['motMystere'])) {

    $_SESSION['motMystere'] = $mots[array_rand($mots)];
    $_SESSION['try'] = "";
    $_SESSION['essais'] = 0;
    $_SESSION['termine'] = false;
    
}
$try = strtoupper($_POST['try'] ?? '');

for($i = 0; $i < strlen($try); $i++) {
    $lettre = $try[$i];
    for ($j = 0; $j < strlen($_SESSION['motMystere']); $j++) {
        if ($lettre === $_SESSION['motMystere'][$j]) {
            if ($i === $j) {
                echo "La lettre $lettre est à la bonne position.<br>";
            } else {
                echo "La lettre $lettre est dans le mot mais à la mauvaise position.<br>";
            }
        }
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
        <button>☰</button>
        <h1>Sportdle</h1>
        <button>⚙</button>
    </header>

    <main>
        <h2>Bienvenue sur Sportdle</h2>
        <p>Trouve le mot de 6 lettres en 6 tentatives.</p>

        <form method="POST" action="game.php" id="formJeu">
        <input type="hidden" name="try" id="tryInput">
            <div id="grille">
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>

                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>

                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>

                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>

                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>

                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
                <div class="case"></div>
            </div>
            <button type="submit" name="valider" id="valider">
                    Valider
            </button>

         </form>

        <div class="clavier">
            <button>A</button>
            <button>Z</button>
            <button>E</button>
            <button>R</button>
            <button>T</button>
            <button>Y</button>
            <button>U</button>
            <button>I</button>
            <button>O</button>
            <button>P</button>

            <button>Q</button>
            <button>S</button>
            <button>D</button>
            <button>F</button>
            <button>G</button>
            <button>H</button>
            <button>J</button>
            <button>K</button>
            <button>L</button>
            <button>M</button>

            <button type="button" class="special" id="toucheEntree">Entrée</button>
            <button>W</button>
            <button>X</button>
            <button>C</button>
            <button>V</button>
            <button>B</button>
            <button>N</button>
            <button type="button" class="special" id="effacer">⌫</button>
        </div>

    </main>
    <script src="script.js"></script>
</body>
</html>