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
    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
    $sql = "INSERT INTO utilisateurs (nom, prenom, pseudo, mail, mot_de_passe) VALUES (:nom, :prenom, :pseudo, :mail, :mot_de_passe)";
        
    $requete = $pdo->prepare($sql);

    return $requete->execute([
        'pseudo' => $pseudo,
        'mot_de_passe' => $hash
    ]);
}

function connexionUser($pdo, $pseudo, $password) {}
