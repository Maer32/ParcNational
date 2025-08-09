<?php
session_start(); // Démarrer la session pour accéder aux variables de session

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['id_client'])) {
    die("Vous devez être connecté pour faire une réservation.");
}

// Connexion à la base de données
include "connexion.php";

// Récupérer l'ID de l'utilisateur depuis la session
$id_cli = $_SESSION['id_client'];

// Récupérer les données de réservation depuis le formulaire
$dateVisite_res = $_POST['dateVisite_res'];
$nbrAdult_res = $_POST['nbrAdult_res'];
$nbrEnfant_res = $_POST['nbrEnfant_res'];
$id_hebergement = $_POST['id_hebergement'];
$id_guide = $_POST['id_guide'];
$id_activite = $_POST['id_activite'];
$duree_res = $_POST['duree_res'];

// Insérer la nouvelle réservation dans la base de données
$sql = "INSERT INTO reservation (id_cli, dateVisite_res, nbrAdult_res, nbrEnfant_res, id_hebergement, id_guide, id_activite, duree_res)
        VALUES ('$id_cli', '$dateVisite_res', '$nbrAdult_res', '$nbrEnfant', '$id_hebergement', '$id_guide', '$id_activite', '$duree_res')";

if ($conn->query($sql) === TRUE) {
    
} else {
    echo "Erreur : " . $sql . "<br>" . $conn->error;
}

$conn->close();

