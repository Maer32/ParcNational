<?php
session_start(); 
$message = ""; $success = ""; $date_error = ""; 

if (!isset($_SESSION['id_client'])) {
    die("Vous devez être connecté pour faire une réservation.");
}
include "connexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_cli = $_SESSION['id_client'];
    $dateVisite_res = $_POST['dateVisite_res'];
    $nbrAdult_res = $_POST['nbrAdult_res'];
    $nbrEnfant_res = $_POST['nbrEnfant_res'];
    $id_guide = $_POST['id_guide'];
    $duree_res = $_POST['duree_res'];
    $sql_check = "SELECT * FROM reservation WHERE id_client = ?
                     AND dateVisite_res = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("is", $id_cli, $dateVisite_res);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        $date_error = "Vous avez déjà une réservation pour cette date.";
    } else {
        $sql = "INSERT INTO reservation (id_client, dateVisite_res, nbrAdult_res,
                             nbrEnfant_res, id_guide, duree_res)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($sql);
        $stmt_insert->bind_param("issssi", $id_cli, $dateVisite_res,
                                     $nbrAdult_res, $nbrEnfant_res, $id_guide, $duree_res);

        if ($stmt_insert->execute()) {
            $id_res = $conn->insert_id;
            $id_hebergements = isset($_POST['id_hebergement']) ? $_POST['id_hebergement'] : [];
            $qtt_heb = isset($_POST['nbr_heb']) ? $_POST['nbr_heb'] : [];

            foreach ($id_hebergements as $id_hebergement) {
                $quantite_heb = $qtt_heb[$id_hebergement]; 
                if ($quantite_heb > 0) {
                    $sql = "INSERT INTO louer (id_hebergement, id_resHeb, qtt_heb) 
                            VALUES (?, ?, ?)";
                    $stmt_louer = $conn->prepare($sql);
                    $stmt_louer->bind_param("iii", $id_hebergement,
                                             $id_res, $quantite_heb);
                    if (!$stmt_louer->execute()) {
                        die("Erreur lors de l'insertion dans la table louer : " . $conn->error);
                    } $stmt_louer->close();
                }
            }
            $id_activites = isset($_POST['id_activite']) ? $_POST['id_activite'] : [];
            $qtt_act = isset($_POST['nbr_act']) ? $_POST['nbr_act'] : [];
        
            foreach ($id_activites as $id_activite) {
                $quantite_act = $qtt_act[$id_activite];
                if ($quantite_act > 0) {
                    $sql = "INSERT INTO reserver (id_activite, id_resAct, qtt_act) 
                            VALUES (?, ?, ?)";
                    $stmt_reserver = $conn->prepare($sql);
                    $stmt_reserver->bind_param("iii", $id_activite,
                                         $id_res, $quantite_act);
                    if (!$stmt_reserver->execute()) {
                        die("Erreur lors de l'insertion dans la table reserver : " . $conn->error);
                    } $stmt_reserver->close();
                }
            }
            $_SESSION['message'] = 'Réservation réussie.';
            $stmt_insert->close(); $conn->close();
            header("Location: utilisateur.php"); exit();
        } else {
            die("Erreur lors de l'insertion de la réservation : " . $conn->error);
        }
    } $stmt_check->close();  $conn->close();
}?>





<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation</title>
    <link rel="stylesheet" href="reserve.css">
    <script src="jQ/jquery-3.7.1.js"></script>
    <script src="jQ/sweetalert2.all.min.js"></script>
</head>
<body>
   
        
     
    <div id="menu"></div>
   
    <div class="div0">
        <h2>Réservez votre expérience dès aujourd'hui</h2>
        <form action="" method="POST">
            <div class="div1">
                <p>Votre séjour</p>
                <div class="date2">
                <div class="date">
                    <label for="dateVisite_res">Date de Visite :</label>
                    <input type="date" id="dateVisite_res" name="dateVisite_res" required>
                    <span style="color:red;"><?php echo $date_error; ?></span>
                    <label for="duree_res">Durée de la visite (jour)</label>
                    <input min="0" type="number" id="duree_res" name="duree_res" value="1" required>
                </div>               
                <div class="nbr">
                    <label for="nbrAdult_res">Nombre d'Adultes :</label>
                    <input type="number" id="nbrAdult_res" name="nbrAdult_res" min="1" value="1" required>
                    
                    <label for="nbrEnfant_res">Nombre d'Enfants :</label>
                    <input type="number" id="nbrEnfant_res" name="nbrEnfant_res" min="0" value="0">
                </div>
                </div>
                
            </div>
            
            <div class="div2">
                <p>Votre(vos) type de logement(s)</p>
                <div class="div22">
                    <input type="checkbox" id="camping_moyen" name="id_hebergement[]" value="1">
                    <label for="camping_moyen">Camping Moyen | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[1]" type="number" value="1">
                </div>
                
                <div class="div22">
                    <input type="checkbox" id="camping_grand" name="id_hebergement[]" value="2">
                    <label for="camping_grand">Camping Grand | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[2]" type="number" value="1">
                </div>
                
                <div class="div22">
                    <input type="checkbox" id="camping_petit" name="id_hebergement[]" value="3">
                    <label for="camping_petit">Camping Petit | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[3]" type="number" value="1">
                </div>
                
                <div class="div22">    
                    <input type="checkbox" id="auberge_petite" name="id_hebergement[]" value="8">
                    <label for="auberge_petite">Aubèrge Petite | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[8]" type="number" value="1">
                </div>
                
                <div class="div22">   
                    <input type="checkbox" id="auberge_grande" name="id_hebergement[]" value="9">
                    <label for="auberge_grande">Aubèrge Grande | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[9]" type="number" value="1">
                </div> 
                
                <div class="div22">
                    <input type="checkbox" id="hotel_petit" name="id_hebergement[]" value="4">
                    <label for="hotel_petit">Hôtel Petit | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[4]" type="number" value="1">
                </div>
                
                <div class="div22">
                    <input type="checkbox" id="hotel_grand" name="id_hebergement[]" value="5">
                    <label for="hotel_grand">Hôtel Grand | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[5]" type="number" value="1">
                </div>
                
                <div class="div22">         
                    <input type="checkbox" id="glamping_moyen" name="id_hebergement[]" value="6">
                    <label for="glamping_moyen">Glamping Moyen | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[6]" type="number" value="1">
                </div>
                
                <div class="div22">   
                    <input type="checkbox" id="glamping_petit" name="id_hebergement[]" value="7">
                    <label for="glamping_petit">Glamping Grand | Nombre : </label>
                    <input min="0" id="inp" name="nbr_heb[7]" type="number" value="1">
                </div>
                <a href="Hebergement.php">Voir</a>
            </div>    
            <div class="div3">
                
                   
                    <div class="div30">
                        <p>Vos activites</p>
                        <div class="div31">
                            <input type="checkbox" id="activite_pêche" name="id_activite[]" value="1">
                            <label for="activite_pêche">Pêche | Nombre de canne</label>
                            <input min="0" id="inp" name="nbr_act[1]" type="number" value="1">
                        </div>
                        
                        <div class="div31">
                            <input type="checkbox" id="activite_vtt" name="id_activite[]" value="2">
                            <label for="activite_vtt">VTT | Nombre de vélo</label>
                            <input min="0" id="inp" name="nbr_act[2]" type="number" value="1">
                        </div>
                        
                        <div class="div31">
                            <input type="checkbox" id="activite_astrotourisme" name="id_activite[]" value="3">
                            <label for="activite_astrotourisme">Astrotourisme | Téléscope</label>
                            <input min="0" id="inp" name="nbr_act[3]" type="number" value="1">
                        </div>
                        
                        <div class="div">
                            <input type="checkbox" id="activite_kayak" name="id_activite[]" value="4">
                            <label for="activite_kayak">Kayak | Nombre de kayak</label>
                            <input min="0" id="inp" name="nbr_act[4]" type="number" value="1">
                        </div>
                        
                        <a href="Activites.php">Voir</a>
                    </div>
                
                    
                    <div class="div32">
                        <label for="id_guide"><p>Guide</p></label><br>
                        <select id="id_guide" name="id_guide">
                            <option value="">Sans</option>
                            <option value="1">Véhicule</option>
                            <option value="2">Professionel</option>
                            <option value="3">En groupe</option>
                            <option value="4">Spécial</option>
                        </select>
                        <a href="Droit.php#tarif">Voir</a>
                    </div>
                <div class="divb">
                <button id="reservation" onclick="return confirm('Êtes-vous sûr de vouloir effectuer cette réservation ?');"
                 type="submit">Réserver</button>
                <a href="utilisateur.php">Retour</a>
                    <a href="Historique.php">Historique</a>
                </div>
            </div>
        </form>
        
        
        
    </div>

    <script src="scriptAdmin.js"></script>
    
    
    </html>
</body>