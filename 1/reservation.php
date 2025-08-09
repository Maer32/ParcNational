<?php
// Connexion à la base de données
$conn = new mysqli('localhost', 'votre_nom_utilisateur', 'votre_mot_de_passe', 'votre_base_de_donnees');

// Vérifiez la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $dateVisite_res = $_POST['dateVisite_res'];
    $nbrAdult_res = $_POST['nbrAdult_res'];
    $nbrEnfant_res = $_POST['nbrEnfant_res'];
    $id_hebergement = $_POST['id_hebergement'];
    $id_activite = $_POST['id_activite'];
    $id_guide = $_POST['id_guide'];
    
    // Insérez les données dans la table reservation
    $sql = "INSERT INTO reservation (id_client, dateVisite_res, nbrAdult_res, nbrEnfant_res, id_hebergement, id_activite, id_guide, statut_res, date_res) 
            VALUES (1, ?, ?, ?, ?, ?, ?, 'En attente', CURDATE())";

    // Remplacez '1' par l'ID du client réel (peut-être à partir de la session utilisateur)
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siiiis", $dateVisite_res, $nbrAdult_res, $nbrEnfant_res, $id_hebergement, $id_activite, $id_guide);

    if ($stmt->execute()) {
        // Redirection vers la page de confirmation
        header("Location: confirmation.php?success=true");
        exit();
    } else {
        // Gérer les erreurs
        echo "Erreur : " . $stmt->error;
    }

    $stmt->close();
}
$conn->close();