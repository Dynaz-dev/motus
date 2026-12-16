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

# recupérer les mots de la base de données

function getMotMystere($pdo)
{
    $sql = "SELECT mot FROM mots ORDER BY RAND() LIMIT 1";
    $requete = $pdo->query($sql);

    return $requete->fetchColumn();
}

# Partie utilisateurs 

function creerUser($pdo, $nom, $prenom, $pseudo, $mail, $mot_de_passe)
{
    $hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);
    $sql = "INSERT INTO utilisateurs (nom, prenom, pseudo, mail, mot_de_passe) VALUES (:nom, :prenom, :pseudo, :mail, :mot_de_passe)";

    $requete = $pdo->prepare($sql);

    return $requete->execute([
        'nom' => $nom,
        'prenom' => $prenom,
        'mail' => $mail,
        'pseudo' => $pseudo,
        'mot_de_passe' => $hash
    ]);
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

    $_SESSION['pseudo'] = $user['pseudo'];

    return true;
}
