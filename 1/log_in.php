<?php
session_start(); // Démarrer une session

// Connexion à la base de données
include "1/connexion.php";


// Récupérer les données du formulaire de connexion
$email = $_POST['email'];
$mdp = $_POST['mdp'];
$message_erreur = '';


// Requête pour trouver l'utilisateur correspondant avec son ID, mot de passe, nom, et prénom
$sql = "SELECT id_cli, mdp_cli, nom_cli, prenom_cli FROM client WHERE email_cli = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    
    // Vérifier le mot de passe
    if ($mdp === $row['mdp_cli']) {
        // Stocker l'ID, le nom et le prénom dans la session
        $_SESSION['id_client'] = $row['id_cli'];
        $_SESSION['nom_client'] = $row['nom_cli'];
        $_SESSION['prenom_client'] = $row['prenom_cli'];

        // Rediriger vers la page de réservation ou une page d'accueil
        header("Location: utilisateur.php");
        exit();  // Assurez-vous que le script s'arrête après la redirection
    } else {
        $message_erreur = "Mot de passe incorrect.";
        header("Location: ../index.php#co");
  
    }
} else {
    $message_erreur = "Utilisateur non trouvé.";
    header("Location: ../index.php");
}


$stmt->close();
$conn->close();

