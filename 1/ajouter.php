<?php
include 'connexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom_age'];
    $prenom = $_POST['prenom_age'];
    $email = $_POST['email_age'];
    $num = $_POST['num_age'];
    $role = $_POST['role'];
    $mdp = password_hash($_POST['mdp_age'], PASSWORD_DEFAULT); 
    $statut = isset($_POST['statut_age']) ? 1 : 0;

    $sql_insert = "INSERT INTO agent (nom_age, prenom_age, email_age, num_age, mdp_age,
                     dateEmbauche_age, role, statut_age) 
                   VALUES (?, ?, ?, ?, ?, CURRENT_DATE, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);
    $stmt_insert->bind_param("ssssssi", $nom, $prenom, $email, $num, $mdp, $role, $statut);

    if ($stmt_insert->execute()) {
        header("Location: admin.php");
        exit();
    } else {
    }
    $stmt_insert->close();
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier l'employer</title>
    <link rel="stylesheet" href="modifier.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body id="body">
    <h2>Ajouter l'employé</h2>

    <form action="" method="POST">
    <label for="nom_age">Nom :</label>
        <input type="text" id="nom_age" name="nom_age" required>
        
        <label for="prenom_age">Prénom :</label>
        <input type="text" id="prenom_age" name="prenom_age" required>
        
        <label for="email_age">Email :</label>
        <input type="email" id="email_age" name="email_age" required>
        
        <label for="num_age">Numéro de téléphone :</label>
        <input type="text" id="num_age" name="num_age" required>
        
        <label for="mdp_age">Mot de passe :</label>
        <input type="password" id="mdp_age" name="mdp_age" required>
        
        <label for="role">Rôle :</label>
        <select id="role" name="role" required>
            <option value="admin">Admin</option>
            <option value="employe">Employé</option>
        </select>

        <label for="statut_age">Statut :</label>
        <input type="checkbox" id="statut_age" name="statut_age" checked> Actif
        
        <input type="submit" value="Ajouter">
        
</form>

</body>
</html>