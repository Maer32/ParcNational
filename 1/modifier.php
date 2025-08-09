<?php
// Inclure la connexion à la base de données
include 'connexion.php';

if (isset($_GET['id_res'])) {
    $id_reservation = $_GET['id_res'];

    // Récupérer les informations de réservation depuis la base de données
    $sql = "SELECT * FROM vue_reservations WHERE id_res = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_reservation);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        header("Employe.php");
    } else {
        die("Réservation introuvable !");
    }
} else {
    die("ID de réservation non fourni !");
}


// mise a jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupérer les données du formulaire
    $id_reservation = $_POST['id_res'];
    $dateVisite_res = $_POST['dateVisite_res'];
    $nbrAdult_res = $_POST['nbrAdult_res'];
    $nbrEnfant_res = $_POST['nbrEnfant_res'];
    $statut_res = $_POST['statut_res'];
    
    // Récupérer les IDs d'hébergement et d'activité
    $id_hebergement = isset($_POST['id_hebergement']) ? $_POST['id_hebergement'] : [];
    $nbr_heb = isset($_POST['nbr_heb']) ? $_POST['nbr_heb'] : [];
    
    $id_activite = isset($_POST['id_activite']) ? $_POST['id_activite'] : [];
    $nbr_act = isset($_POST['nbr_act']) ? $_POST['nbr_act'] : [];
    
    // Mettre à jour la réservation
    $sql = "UPDATE reservation SET dateVisite_res = ?, nbrAdult_res = ?, nbrEnfant_res = ?, statut_res = ? WHERE id_res = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siisi", $dateVisite_res, $nbrAdult_res, $nbrEnfant_res, $statut_res, $id_reservation);
    
    if ($stmt->execute()) {
        echo "Réservation mise à jour avec succès !";
        
        // Mettre à jour les hébergements
        foreach ($id_hebergement as $index => $id) {
            $nombre = $nbr_heb[$id];
            // Mettez à jour la table de liaison avec les hébergements
            if ($nombre > 0) {
                // Vérifiez si l'hébergement existe déjà dans la table de liaison
                $checkSql = "SELECT * FROM louer WHERE id_resHeb = ? AND id_hebergement = ?";
                $checkStmt = $conn->prepare($checkSql);
                $checkStmt->bind_param("ii", $id_reservation, $id);
                $checkStmt->execute();
                $checkResult = $checkStmt->get_result();

                if ($checkResult->num_rows > 0) {
                    // Si l'enregistrement existe, mettez à jour
                    $updateLouerSql = "UPDATE louer SET qtt_heb = ? WHERE id_resHeb = ? AND id_hebergement = ?";
                    $updateLouerStmt = $conn->prepare($updateLouerSql);
                    $updateLouerStmt->bind_param("iii", $nombre, $id_reservation, $id);
                    $updateLouerStmt->execute();
                } else {
                    // Sinon, insérez un nouvel enregistrement
                    $insertLouerSql = "INSERT INTO louer (id_resHeb, id_hebergement, qtt_heb) VALUES (?, ?, ?)";
                    $insertLouerStmt = $conn->prepare($insertLouerSql);
                    $insertLouerStmt->bind_param("iii", $id_reservation, $id, $nombre);
                    $insertLouerStmt->execute();
                }
            }
        }

        // Mettre à jour les activités
        foreach ($id_activite as $index => $id) {
            $nombre = $nbr_act[$id];
            // Mettez à jour la table de liaison avec les activités
            if ($nombre > 0) {
                // Vérifiez si l'activité existe déjà dans la table de liaison
                $checkActiviteSql = "SELECT * FROM reserver WHERE id_resAct = ? AND id_activite = ?";
                $checkActiviteStmt = $conn->prepare($checkActiviteSql);
                $checkActiviteStmt->bind_param("ii", $id_reservation, $id);
                $checkActiviteStmt->execute();
                $checkActiviteResult = $checkActiviteStmt->get_result();

                if ($checkActiviteResult->num_rows > 0) {
                    // Si l'enregistrement existe, mettez à jour
                    $updateReserverSql = "UPDATE reserver SET qtt_act = ? WHERE id_resAct = ? AND id_activite = ?";
                    $updateReserverStmt = $conn->prepare($updateReserverSql);
                    $updateReserverStmt->bind_param("iii", $nombre, $id_reservation, $id);
                    $updateReserverStmt->execute();
                } else {
                    // Sinon, insérez un nouvel enregistrement
                    $insertReserverSql = "INSERT INTO reserver (id_resAct, id_activite, qtt_act) VALUES (?, ?, ?)";
                    $insertReserverStmt = $conn->prepare($insertReserverSql);
                    $insertReserverStmt->bind_param("iii", $id_reservation, $id, $nombre);
                    $insertReserverStmt->execute();
                }
            }
        }

        // Rediriger ou afficher un message de succès
        header("Location: Employe.php"); // Rediriger vers une page de succès
        exit();
    } else {
        echo "Erreur lors de la mise à jour de la réservation : " . $stmt->error;
    }

    $stmt->close();
}

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modification</title>
    <link rel="stylesheet" href="modifier.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body>
    <h1>Modifier la Réservation</h1>
    <form action="" method="POST">
    <div class="div2">
        <input type="hidden" name="id_res" value="<?php echo $row['id_res']; ?>" />

        <label for="dateVisite_res">Date de Visite :</label>
        <input type="date" id="dateVisite_res" name="dateVisite_res" value="<?php echo $row['dateVisite_res']; ?>" required>

        <label for="nbrAdult_res">Nombre d'Adultes :</label>
        <input type="number" id="nbrAdult_res" name="nbrAdult_res" value="<?php echo $row['nbrAdult_res']; ?>" min="1" required>

        <label for="nbrEnfant_res">Nombre d'Enfants :</label>
        <input type="number" id="nbrEnfant_res" name="nbrEnfant_res" value="<?php echo $row['nbrEnfant_res']; ?>" min="0">
    </div>

    <div class="div7">
        <div class="div3">
            <?php 
            // Tableau associatif pour les hébergements
            $hebergements = [
                1 => 'Camping Moyen',
                2 => 'Camping Grand',
                3 => 'Camping Petit',
                8 => 'Auberge Petite',
                9 => 'Auberge Grande',
                4 => 'Hôtel Petit',
                5 => 'Hôtel Grand',
                6 => 'Glamping Moyen',
                7 => 'Glamping Grand'
            ];

            // Récupération des hébergements déjà réservés
            $louer_sql = "SELECT * FROM louer WHERE id_resHeb = ?";
            $louer_stmt = $conn->prepare($louer_sql);
            $louer_stmt->bind_param("i", $row['id_res']);
            $louer_stmt->execute();
            $louer_result = $louer_stmt->get_result();

            // Créer un tableau pour stocker les quantités d'hébergements
            $quantites_hebergements = [];
            while ($louer_row = $louer_result->fetch_assoc()) {
                $quantites_hebergements[$louer_row['id_hebergement']] = $louer_row['qtt_heb'];
            }

            // Affichage des cases à cocher avec les quantités
            foreach ($hebergements as $id => $type) {
                $checked = isset($quantites_hebergements[$id]) ? 'checked' : '';
                $quantite = isset($quantites_hebergements[$id]) ? $quantites_hebergements[$id] : 0;
                echo "
                    <div class='div22'>
                        <input type='checkbox' id='camping_$id' name='id_hebergement[]' value='$id' $checked>
                        <label for='camping_$id'>$type | Nombre : </label>
                        <input min='0' id='inp' name='nbr_heb[$id]' type='number' value='$quantite'>
                    </div>
                ";
            }
            ?>
        </div>
        <div class="div6">
        <div class="div4">
            <?php 
            // Tableau associatif pour les activités
            $activites = [
                1 => 'Pêche',
                2 => 'VTT',
                3 => 'Astrotourisme',
                4 => 'Kayak'
            ];

            // Récupération des activités déjà réservées
            $reserver_sql = "SELECT * FROM reserver WHERE id_resAct = ?";
            $reserver_stmt = $conn->prepare($reserver_sql);
            $reserver_stmt->bind_param("i", $row['id_res']);
            $reserver_stmt->execute();
            $reserver_result = $reserver_stmt->get_result();

            // Créer un tableau pour stocker les quantités d'activités
            $quantites_activites = [];
            while ($reserver_row = $reserver_result->fetch_assoc()) {
                $quantites_activites[$reserver_row['id_activite']] = $reserver_row['qtt_act'];
            }

            // Affichage des cases à cocher pour les activités avec les quantités
            foreach ($activites as $id => $type) {
                $checked = isset($quantites_activites[$id]) ? 'checked' : '';
                $quantite = isset($quantites_activites[$id]) ? $quantites_activites[$id] : 0;
                echo "
                    <div class='div31'>
                        <input type='checkbox' id='activite_$id' name='id_activite[]' value='$id' $checked>
                        <label for='activite_$id'>$type | Nombre : </label>
                        <input min='0' id='inp' name='nbr_act[$id]' type='number' value='$quantite'>
                    </div>
                ";
            }
            $conn->close();
            ?>
             <div class="div5">
            <label for="id_guide"><p>Guide</p></label><br>
            <select id="id_guide" name="id_guide">
                <option value="" <?php if ($row['id_guide'] == NULL) echo 'selected'; ?>>Sans</option>
                <option value="1" <?php if ($row['id_guide'] == 1) echo 'selected'; ?>>Véhicule</option>
                <option value="2" <?php if ($row['id_guide'] == 2) echo 'selected'; ?>>Professionel</option>
                <option value="3" <?php if ($row['id_guide'] == 3) echo 'selected'; ?>>En groupe</option>
                <option value="4" <?php if ($row['id_guide'] == 4) echo 'selected'; ?>>Spécial</option>
            </select>
        </div>
        </div>
    </div>

    

       
    </div>

    <div class="div8">
        <label for="statut_res">Statut :</label>
        <select id="statut_res" name="statut_res">
            <option value="En attente" <?php if ($row['statut_res'] == 'En attente') echo 'selected'; ?>>En attente</option>
            <option value="Confirmée" <?php if ($row['statut_res'] == 'Confirmée') echo 'selected'; ?>>Confirmée</option>
            <option value="Annulée" <?php if ($row['statut_res'] == 'Annulée') echo 'selected'; ?>>Annulée</option>
        </select>
    </div>

    <div class="div9">
        <input id="sub" type="submit" value="Modifier">
        <a href="Employe.php">Retour</a>
    </div>
    <script src="scriptAdmin.js"></script>
</form>

</body>
</html>