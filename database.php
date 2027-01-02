<?php
require_once __DIR__ . '/config.php';

try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {

    die("Erreur de connexion : " . $e->getMessage());
}

//recupérer les mots de la base de données

function getMotMystere($pdo)
{
    $sql = "SELECT mot FROM mots ORDER BY RAND() LIMIT 1";
    $requete = $pdo->query($sql);

    return $requete->fetchColumn();
}

// Partie utilisateurs 

function creerUser($pdo, $nom, $prenom, $pseudo, $mot_de_passe, $ip)
{
    $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
    $sql = "INSERT INTO utilisateurs (nom, prenom, pseudo, mot_de_passe,ip) VALUES (:nom, :prenom, :pseudo, :mot_de_passe, :ip)";

    $requete = $pdo->prepare($sql);

    return $requete->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'pseudo' => $pseudo,
        'mot_de_passe' => $hash,
        'ip' => $ip 
    ]);
}
function pseudoExiste(PDO $pdo, $pseudo)
{
    $sql = "SELECT COUNT(*) FROM utilisateurs WHERE pseudo = :pseudo";

    $requete = $pdo->prepare($sql);
    $requete->execute(['pseudo' => $pseudo]);

    return $requete->fetchColumn() > 0;
}

function get_user_by_pseudo(PDO $pdo, $pseudo)
{
    $sql = "SELECT * FROM utilisateurs WHERE pseudo = :pseudo";

    $requete = $pdo->prepare($sql);
    $requete->execute(['pseudo' => $pseudo]);

    return $requete->fetch(PDO::FETCH_ASSOC);
}

function connexion(PDO $pdo, string $pseudo, string $mot_de_passe)
{

    $user = get_user_by_pseudo($pdo, $pseudo);

    if (!$user) {
        return false;
    }
    if (!password_verify($mot_de_passe, $user['mot_de_passe'])) {
        return false;
    }
    session_regenerate_id(true);
    $sql = "UPDATE utilisateurs
        SET derniere_connexion = CURRENT_TIMESTAMP
        WHERE pseudo = :pseudo";

    $_SESSION['pseudo'] = $user['pseudo'];

    return true;
}

function enregistrerPartie($pdo, $pseudo, $resultat, $duree)
{
    $requete = $pdo->prepare(
        "SELECT Id_utilisateurs FROM utilisateurs WHERE pseudo = :pseudo"
    );

    $requete->execute([
        'pseudo' => $pseudo
    ]);

    $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

    if ($utilisateur) {

        $requete = $pdo->prepare(
            "INSERT INTO parties (utilisateur_id, resultat, duree_secondes)
             VALUES (:utilisateur_id, :resultat, :duree)"
        );

        $requete->execute([
            'utilisateur_id' => $utilisateur['Id_utilisateurs'],
            'resultat' => $resultat,
            'duree' => $duree
        ]);
    }
}

// Page compte.php

function getIdUtilisateur($pdo, $pseudo){
    $requete = $pdo->prepare(
    "SELECT Id_utilisateurs FROM utilisateurs WHERE pseudo = :pseudo"
);
$requete->execute([
    'pseudo' => $pseudo
]);
return $requete->fetchColumn();
}

function getStatistique($pdo, $idUtilisateur){
    $requete = $pdo->prepare(
    "SELECT 
        COUNT(CASE WHEN resultat = 'victoire' THEN 1 END) AS victoires, 
        COUNT(CASE WHEN resultat = 'echec' THEN 1 END) AS defaites, 
        COUNT(CASE WHEN resultat = 'abandon' THEN 1 END ) AS abandons, 
        AVG(duree_secondes) AS temps_moyen 
    FROM parties 
    WHERE utilisateur_id = :id"
); 
$requete->execute(['id'=> $idUtilisateur]);

return $requete->fetch(PDO::FETCH_ASSOC);
}

function getClassement($pdo, $victoires, $tempsMoyen)
{
    $requete = $pdo->prepare(
        "SELECT COUNT(*) + 1 AS classement
        FROM (
            SELECT
                u.Id_utilisateurs,
                COUNT(CASE WHEN p.resultat = 'victoire' THEN 1 END) AS victoires,
                COALESCE(AVG(p.duree_secondes), 999999999) AS temps_moyen
            FROM utilisateurs u
            LEFT JOIN parties p ON p.utilisateur_id = u.Id_utilisateurs
            GROUP BY u.Id_utilisateurs
        ) AS classement_joueurs
        WHERE victoires > :victoires
        OR (
            victoires = :victoires
            AND temps_moyen < :temps_moyen
        )"
    );

    $requete->execute([
        'victoires' => $victoires,
        'temps_moyen' => $tempsMoyen ?? 999999999
    ]);

    return $requete->fetchColumn();
}

