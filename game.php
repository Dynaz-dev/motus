$motMystere : "BAlLON"
$Mot: Sprint

Mettre en Maj
Pour $i allant de 0 a taille du mot -1 
$lettre = $Mot[$i]
Pour $j allant de 0 a taille du mot mystere -1
    Si $lettre est égal à $motMystere[$j]
        Si $i est égal à $j
            Afficher "La lettre $lettre est à la bonne position."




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
    $_SESSION['try'] = "";
    $_SESSION['essais'] = 0;
    $_SESSION['termine'] = false;
    
}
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