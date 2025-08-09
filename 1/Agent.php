<?php 
    include "connexion.php";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agent</title>
    <link rel="stylesheet" href="styleAdmin.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body>
    <section id="sec1">
        <div class="div1">
            <div class="div11">
                
                <div class="pdp">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path d="M12 2A10.13 10.13 0 0 0 2 12a10 10 0 0 0 4 7.92V20h.1a9.7 9.7 0 0 0 11.8 0h.1v-.08A10 10 0 0 0 22 12 10.13 10.13 0 0 0 12 2zM8.07 18.93A3 3 0 0 1 11 16.57h2a3 3 0 0 1 2.93 2.36 7.75 7.75 0 0 1-7.86 0zm9.54-1.29A5 5 0 0 0 13 14.57h-2a5 5 0 0 0-4.61 3.07A8 8 0 0 1 4 12a8.1 8.1 0 0 1 8-8 8.1 8.1 0 0 1 8 8 8 8 0 0 1-2.39 5.64z"/><path d="M12 6a3.91 3.91 0 0 0-4 4 3.91 3.91 0 0 0 4 4 3.91 3.91 0 0 0 4-4 3.91 3.91 0 0 0-4-4zm0 6a1.91 1.91 0 0 1-2-2 1.91 1.91 0 0 1 2-2 1.91 1.91 0 0 1 2 2 1.91 1.91 0 0 1-2 2z"/></svg>                        
                    <span>compte</span>
                </div>
                <div id="svg1">    
                    <svg  xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"/></svg>
                </div>
            </div>
            <div class="div12">
                <ul>
                    <li id="li1" class="activeli">
                        <div class="div121"> 
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M3 13h1v7c0 1.103.897 2 2 2h12c1.103 0 2-.897 2-2v-7h1a1 1 0 0 0 .707-1.707l-9-9a.999.999 0 0 0-1.414 0l-9 9A1 1 0 0 0 3 13zm7 7v-5h4v5h-4zm2-15.586 6 6V15l.001 5H16v-5c0-1.103-.897-2-2-2h-4c-1.103 0-2 .897-2 2v5H6v-9.586l6-6z"/></svg>
                        </div>
                        <span>Accueil</span>
                    </li>
                    <li id="li2">
                        <div class="div121">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M19 4h-2V2h-2v2H9V2H7v2H5c-1.103 0-2 .897-2 2v14c0 1.103.897 2 2 2h14c1.103 0 2-.897 2-2V6c0-1.103-.897-2-2-2zm.002 16H5V8h14l.002 12z"/><path d="m11 17.414 5.707-5.707-1.414-1.414L11 14.586l-2.293-2.293-1.414 1.414z"/></svg>
                        </div>
                        <span>Réservations</span>
                    </li>
                    <li id="li3">
                        <div class="div121">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><circle cx="7.5" cy="11.5" r="2.5"/><path d="M17.205 7H12a1 1 0 0 0-1 1v7H4V6H2v14h2v-3h16v3h2v-8.205A4.8 4.8 0 0 0 17.205 7zM13 15V9h4.205A2.798 2.798 0 0 1 20 11.795V15h-7z"/></svg>
                        </div>
                        <span>Hébergements</span>
                    </li>
                    <li id="li4">
                        <div class="div121">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M20.29 8.29 16 12.58l-1.3-1.29-1.41 1.42 2.7 2.7 5.72-5.7zM4 8a3.91 3.91 0 0 0 4 4 3.91 3.91 0 0 0 4-4 3.91 3.91 0 0 0-4-4 3.91 3.91 0 0 0-4 4zm6 0a1.91 1.91 0 0 1-2 2 1.91 1.91 0 0 1-2-2 1.91 1.91 0 0 1 2-2 1.91 1.91 0 0 1 2 2zM4 18a3 3 0 0 1 3-3h2a3 3 0 0 1 3 3v1h2v-1a5 5 0 0 0-5-5H7a5 5 0 0 0-5 5v1h2z"/></svg>
                        </div>
                        <span>Guides</span>
                    </li>
                    <li id="li5">
                        <div class="div121">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M11 15.414V20h2v-4.586c0-.526-.214-1.042-.586-1.414l-2-2L13 9.414l2 2c.372.372.888.586 1.414.586H20v-2h-3.586l-3.707-3.707a.999.999 0 0 0-1.414 0L8 9.586c-.378.378-.586.88-.586 1.414s.208 1.036.586 1.414l3 3z"/><circle cx="16" cy="5" r="2"/><path d="M18 14c-2.206 0-4 1.794-4 4s1.794 4 4 4 4-1.794 4-4-1.794-4-4-4zm0 6c-1.103 0-2-.897-2-2s.897-2 2-2 2 .897 2 2-.897 2-2 2zM6 22c2.206 0 4-1.794 4-4s-1.794-4-4-4-4 1.794-4 4 1.794 4 4 4zm0-6c1.103 0 2 .897 2 2s-.897 2-2 2-2-.897-2-2 .897-2 2-2z"/></svg>
                        </div>
                        <span>Activités</span>
                    </li>
                    <li id="li6">
                        <div class="div121">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M15 11h7v2h-7zm1 4h6v2h-6zm-2-8h8v2h-8zM4 19h10v-1c0-2.757-2.243-5-5-5H7c-2.757 0-5 2.243-5 5v1h2zm4-7c1.995 0 3.5-1.505 3.5-3.5S9.995 5 8 5 4.5 6.505 4.5 8.5 6.005 12 8 12z"/></svg>
                        </div>
                        <span>Utilisateurs</span>
                    </li>
                    <li id="li7">
                        <div class="div121">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M15 11h7v2h-7zm1 4h6v2h-6zm-2-8h8v2h-8zM4 19h10v-1c0-2.757-2.243-5-5-5H7c-2.757 0-5 2.243-5 5v1h2zm4-7c1.995 0 3.5-1.505 3.5-3.5S9.995 5 8 5 4.5 6.505 4.5 8.5 6.005 12 8 12z"/></svg>
                        </div>
                        <span>Agents</span>
                    </li>
        
                </ul>
            </div>
            
        </div>
        <div class="divcont">
            <div class="div2" id="cont1">

            </div>
            <div class="div2" id="cont2">
                <div class="div21">
                    <h1>GESTION DES RESERVATIONS</h1>
                </div>
                <div class="div22">
                    <div class="div">
                    <?php 
                        $sql = "SELECT COUNT(*) AS total FROM vue_reservations";
                        $result = $conn->query($sql);
                        if ($result) {
                        $row = $result->fetch_assoc();
                        echo "Nombre total de réservations : " . $row['total'];
                        } else {
                        echo "Erreur lors de la récupération des données : " . $conn->error;
                        }
                        echo"<br>";
                        $sql = "SELECT COUNT(*) AS total2 FROM vue_reservations WHERE statut_res = 'En attente'";
                        $result2 = $conn->query($sql);
                        if ($result2->num_rows > 0) {
                        $row = $result2->fetch_assoc();
                            echo "Réservations en attente : " . $row['total2'];
                        } else {
                            echo "Aucune réservation en attente trouvée.";
                        }
                    ?>
                    </div>
                    <div class="divbutt">
                        <button class="bu" id="but1">TOUT</button>
                        <button class="bu but" id="but2">EN ATTENTE</button>
                    </div>
                </div>
                <div class="div23">
                    <h2>Liste des réservations en attente.</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ID-Client</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>visite</th>
                                <th>adultes</th>
                                <th>enfants</th>
                                <th>hébergement</th>
                                <th>guide</th>
                                <th>Activités</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php
                                
                                $sql = "SELECT vue_reservations.*, client.nom_cli AS nom_cli, hebergement.type_heb AS type_heb, activite.type_act AS type_act, guide.specialite_gui AS specialite_gui
                                        FROM reservation
                                        JOIN client ON reservation.id_client = client.id_cli
                                        JOIN hebergement ON reservation.id_hebergement = hebergement.id_heb
                                        JOIN activite ON reservation.id_activite = activite.id_act
                                        JOIN guide ON reservation.id_guide = guide.id_gui
                                        WHERE reservation.statut_res = 'En attente'";
        
                                $result = $conn->query($sql);

                                if (!$result) {                                   
                                    die("Invalide query!");
                                }

                                while ($row = $result->fetch_assoc()) {
                                    // Initialiser la variable pour la classe CSS
                                    $class = '';
                                
                                    // Vérifier le statut et définir la classe correspondante
                                    if ($row['statut_res'] == 'En attente') {
                                        $class = 'statut-attente';
                                    } elseif ($row['statut_res'] == 'Confirmée') {
                                        $class = 'statut-confirmee';
                                    } elseif ($row['statut_res'] == 'Annulée') {
                                        $class = 'statut-annulee';
                                    }
                                
                                    
                                    echo "
                                        <tr>
                                            <th>$row[id_res]</th>
                                            <td>$row[id_client]</td>
                                            <td>$row[nom_cli]</td>
                                            <td>$row[date_res]</td>
                                            <td>$row[dateVisite_res]</td>
                                            <td>$row[nbrAdult_res]</td>
                                            <td>$row[nbrEnfant_res]</td>
                                            <td>$row[type_heb]</td> 
                                            <td>$row[specialite_gui]</td>
                                            <td>$row[type_act]</td>
                                            <td class='$class'>$row[statut_res]</td>
                                        </tr>";
                                    }

                            ?>

                        </tbody>
                    </table>
                </div>
                <div style="display: none;" class="div24">
                <h2>Liste de toutes les réservations.</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ID-Client</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>visite</th>
                                <th>adultes</th>
                                <th>enfants</th>
                                <th>hébergement</th>
                                <th>guide</th>
                                <th>Activités</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php
                                
                                $sql = "SELECT vue_reservations.*, client.nom_cli AS nom_cli, hebergement.type_heb AS type_heb, activite.type_act AS type_act, guide.specialite_gui AS specialite_gui
                                        FROM reservation
                                        JOIN client ON reservation.id_client = client.id_cli
                                        JOIN hebergement ON reservation.id_hebergement = hebergement.id_heb
                                        JOIN activite ON reservation.id_activite = activite.id_act
                                        JOIN guide ON reservation.id_guide = guide.id_gui";
        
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
                                
                                    
                                    echo "
                                        <tr>
                                            <th>$row[id_res]</th>
                                            <td>$row[id_client]</td>
                                            <td>$row[nom_cli]</td>
                                            <td>$row[date_res]</td>
                                            <td>$row[dateVisite_res]</td>
                                            <td>$row[nbrAdult_res]</td>
                                            <td>$row[nbrEnfant_res]</td>
                                            <td>$row[type_heb]</td> 
                                            <td>$row[specialite_gui]</td>
                                            <td>$row[type_act]</td>
                                            <td class='$class'>$row[statut_res]</td>
                                        </tr>";
                                    }

                            ?>

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="div2" id="cont3">
                <div class="div3">
                <h1>GESTION DES RESERVATIONS</h1>
                </div>
            </div>
            <div class="div2" id="cont4"></div>
            <div class="div2" id="cont5"></div>
            <div class="div2" id="cont6"></div>
            <div class="div2" id="cont7"></div>
        </div>
        
    </section>



    
    <script src="scriptAdmin.js"></script>
</body>
</html>