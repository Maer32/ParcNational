<?php 
   session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique de réservation</title>
    <link rel="stylesheet" href="Employ.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body id="histo">
    <div class="histo1">
        <h1>Historique de réservations</h1>
    </div>
    <div class="histo2" >
        <table>
            <thead>
                            <tr>
                                <th>Réf</th>
                                <th>Votre ID</th>
                                <th>Prenom</th>
                                <th>Réservation du</th>
                                <th>visite</th>
                                <th>effectif</th>
                                <th>hébergement</th>
                                <th>guide</th>
                                <th>Activités</th>
                                <th>Séjours</th>
                                <th>Statut</th>
                                
                                
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php
                            include "connexion.php";
                            $sql = "SELECT vue_reservations.*,                               
                            client.nom_cli AS nom_cli, 
                            GROUP_CONCAT(DISTINCT CONCAT(IFNULL(hebergement.type_heb, 'Aucun hébergement'), ' (', IFNULL(louer.qtt_heb, 0), ')') SEPARATOR ', ') AS type_heb, 
                            GROUP_CONCAT(DISTINCT CONCAT(IFNULL(activite.type_act, 'Aucune activité'), ' (', IFNULL(reserver.qtt_act, 0), ')') SEPARATOR ', ') AS type_act, 
                            IFNULL(guide.specialite_gui, 'Aucun guide') AS specialite_gui
                            FROM vue_reservations
                            -- Jointure avec la table client
                            JOIN client ON vue_reservations.id_client = client.id_cli
                            -- Jointure avec la table de liaison pour les hébergements
                            LEFT JOIN louer ON vue_reservations.id_res = louer.id_resHeb
                            LEFT JOIN hebergement ON louer.id_hebergement = hebergement.id_heb
                            -- Jointure avec la table de liaison pour les activités
                            LEFT JOIN reserver ON vue_reservations.id_res = reserver.id_resAct
                            LEFT JOIN activite ON reserver.id_activite = activite.id_act
                            -- Jointure avec la table guide
                            LEFT JOIN guide ON vue_reservations.id_guide = guide.id_gui
                            WHERE vue_reservations.id_client = '".$_SESSION['id_client']."'

                            GROUP BY vue_reservations.id_res";


             
                 $result = $conn->query($sql);
                 
                 if (!$result) {                                   
                     die("Invalide query!");
                    }
                 
                    while ($row = $result->fetch_assoc()) {                                   
                     $class = '';                                                             
                     if ($row['statut_res'] == 'En attente') {
                         $class = 'statut-attente';
                        } elseif ($row['statut_res'] == 'Confirmée') {
                            $class = 'statut-confirmee';
                        } elseif ($row['statut_res'] == 'Annulée') {
                            $class = 'statut-annulee';
                        }
                        
                        $effectif = "adulte(" . $row['nbrAdult_res'] . "), enfant(" . $row['nbrEnfant_res'] . ")";
                        
                        echo "
                        <tr>
                        <th>$row[id_res]</th>
                             <td>$row[id_client]</td>
                             <td>$row[nom_cli]</td>
                             <td>$row[date_res]</td>
                             <td>$row[dateVisite_res]</td>
                             <td>$effectif</td>  <!-- Hébergements avec quantités -->
                             <td>$row[type_heb]</td>
                             <td>$row[specialite_gui]</td>
                             <td>$row[type_act]</td> 
                             <td>$row[duree_res] jour(s)</td>
                             <td class='$class'>$row[statut_res]</td> 
                             
                             </tr>";
                 }
                 
                 
                 ?>

                        </tbody>
                    </table>
              
    </div>
    <div class="x">
            <button  onclick="history.back()">            
                <svg id="svg3" xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24"><path d="m16.192 6.344-4.243 4.242-4.242-4.242-1.414 1.414L10.535 12l-4.242 4.242 1.414 1.414 4.242-4.242 4.243 4.242 1.414-1.414L13.364 12l4.242-4.242z"/></svg>
            </button>
        </div>
    <script src="scriptAdmin.js"></script>
  
</body>
</html>
