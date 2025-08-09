<?php
// Inclure la connexion à la base de données
include 'connexion.php';

// Vérifiez si le formulaire est soumis
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Récupérer les données du formulaire
    $id_age = $_POST['id_age'];
    $nom_age = $_POST['nom_age'];
    $prenom_age = $_POST['prenom_age'];
    $email_age = $_POST['email_age'];
    $num_age = $_POST['num_age'];
    $statut_age = $_POST['statut_age'];
    $role = $_POST['role'];

    // Requête de mise à jour de l'agent dans la base de données
    $sql_update = "UPDATE agent SET nom_age = ?, prenom_age = ?, email_age = ?, num_age = ?, role = ?, statut_age = ? WHERE id_age = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("sssssii", $nom_age, $prenom_age, $email_age, $num_age, $role,$statut_age, $id_age);

    if ($stmt_update->execute()) {
        header("Location: admin.php");
        exit(); // Terminer le script après redirection
    } else {
        echo "<p style='color:red;'>Erreur lors de la modification : " . $conn->error . "</p>";
    }

    $stmt_update->close();
}

// Code pour récupérer les informations de l'agent va ici...
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Employé</title>
    <link rel="stylesheet" href="modifier.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body id="body">
    <h2>Modifier l'employé</h2>
    <?php
    // Vérifiez si l'ID de l'agent a été fourni
    if (isset($_GET['id_age'])) {
        $id_age = $_GET['id_age'];

        // Récupérer les informations de l'agent depuis la base de données
        $sql = "SELECT * FROM agent WHERE id_age = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_age);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
        } else {
            die("Employé introuvable !");
        }
    } else {
        die("ID d'employé non fourni !");
    }
    ?>

    <form action="" method="POST">
        <input type="hidden" name="id_age" value="<?php echo $row['id_age']; ?>" />

        <label for="nom_age">Nom :</label>
        <input type="text" id="nom_age" name="nom_age" value="<?php echo $row['nom_age']; ?>" required>

        <label for="prenom_age">Prénom :</label>
        <input type="text" id="prenom_age" name="prenom_age" value="<?php echo $row['prenom_age']; ?>" required>

        <label for="email_age">Email :</label>
        <input type="email" id="email_age" name="email_age" value="<?php echo $row['email_age']; ?>" required>

        <label for="num_age">Numéro :</label>
        <input type="text" id="num_age" name="num_age" value="<?php echo $row['num_age']; ?>" required>

        <label for="role">Rôle :</label>
        <select id="role" name="role" required>
            <option value="admin" <?php if ($row['role'] == 'admin') echo 'selected'; ?>>Admin</option>
            <option value="employe" <?php if ($row['role'] == 'employe') echo 'selected'; ?>>Employé</option>
        </select>
        <label for="statut_age">Statut :</label>
        <select id="statut" name="statut_age" required>
            <option value="1" <?php if ($row['statut_age'] == '1') echo 'selected'; ?>>Actif</option>
            <option value="0" <?php if ($row['statut_age'] == '0') echo 'selected'; ?>>Inactif</option>
        </select>

        <input type="submit" value="Modifier">
    </form>

</body>
</html>
