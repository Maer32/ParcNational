<?php 
   
    session_start();
// Vérifier si l'utilisateur veut se déconnecter
    if (isset($_POST['logout'])) {
    // Détruire toutes les données de session
    $_SESSION = array(); // Vide toutes les variables de session

    // supprimer le cookie de session
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"], $params["secure"], $params["httponly"]
        );
    }

    // Détruire la session
    session_destroy();

    // Rediriger vers la page principale ou une autre page
    header("Location: ../index.php"); 
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrateur</title>
    <link rel="stylesheet" href="Employ.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body>
    <section id="sec1">
        <div class="div1">
            <div class="div11">
                
                <div class="pdp">
                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path d="M12 2A10.13 10.13 0 0 0 2 12a10 10 0 0 0 4 7.92V20h.1a9.7 9.7 0 0 0 11.8 0h.1v-.08A10 10 0 0 0 22 12 10.13 10.13 0 0 0 12 2zM8.07 18.93A3 3 0 0 1 11 16.57h2a3 3 0 0 1 2.93 2.36 7.75 7.75 0 0 1-7.86 0zm9.54-1.29A5 5 0 0 0 13 14.57h-2a5 5 0 0 0-4.61 3.07A8 8 0 0 1 4 12a8.1 8.1 0 0 1 8-8 8.1 8.1 0 0 1 8 8 8 8 0 0 1-2.39 5.64z"/><path d="M12 6a3.91 3.91 0 0 0-4 4 3.91 3.91 0 0 0 4 4 3.91 3.91 0 0 0 4-4 3.91 3.91 0 0 0-4-4zm0 6a1.91 1.91 0 0 1-2-2 1.91 1.91 0 0 1 2-2 1.91 1.91 0 0 1 2 2 1.91 1.91 0 0 1-2 2z"/></svg>                        
                    <?php 
                               include "connexion.php";                                                                
                               
                            if (isset($_SESSION['prenom_age'])) {                              
                                echo "<span>" . $_SESSION['prenom_age'] . "</span>";
                            } else {
                                echo "<span>Se connecter</span>";
                            }
                      
                            
                        ?>
                        <form onsubmit="return deconnecter()" action="" method="POST">
                            <button id="out" name="logout" type="submit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M16 13v-2H7V8l-5 4 5 4v-3z"/><path d="M20 3h-9c-1.103 0-2 .897-2 2v4h2V5h9v14h-9v-4H9v4c0 1.103.897 2 2 2h9c1.103 0 2-.897 2-2V5c0-1.103-.897-2-2-2z"/></svg>
                            </button>
                        </form>
                </div>
                <div id="svg1">    
                    <svg  xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"/></svg>
                </div>
            </div>
            <div class="div12">
                <ul>
                    <li id="li1" >
                        <div class="div121"> 
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M8 12.052c1.995 0 3.5-1.505 3.5-3.5s-1.505-3.5-3.5-3.5-3.5 1.505-3.5 3.5 1.505 3.5 3.5 3.5zM9 13H7c-2.757 0-5 2.243-5 5v1h12v-1c0-2.757-2.243-5-5-5zm11.294-4.708-4.3 4.292-1.292-1.292-1.414 1.414 2.706 2.704 5.712-5.702z"/></svg>                       
                        </div>
                        <span>Agents</span>
                    </li>
                    <li id="li2" class="activeli">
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
        
                </ul>
            </div>
            
        </div>
        <div class="divcont">
            <div class="div2" id="cont1">
                <div class="c1">
                    <h1>GESTION DES EMPLOYERS</h1>
                </div>
                <div class="cont32">
                    <div class="divemp">
                       <div class="divemploye">
                       <?php 
                        $sql = "SELECT COUNT(*) AS total FROM agent";
                        $result = $conn->query($sql);
                        if ($result) {
                        $row = $result->fetch_assoc();
                        echo "Nombre total des agents : " . $row['total'];
                        } else {
                        echo "Erreur lors de la récupération des données : " . $conn->error;
                        }
                        echo"<br>";
                        $sql = "SELECT COUNT(*) AS total2 FROM agent WHERE role = 'admin'";
                        $result2 = $conn->query($sql);
                        if ($result2->num_rows > 0) {
                        $row = $result2->fetch_assoc();
                            echo "Nombre total des administrateurs : " . $row['total2'];
                        } else {
                            echo "Aucun administrateur trouvé.";
                        }
                        echo "<br>";
                        $sql = "SELECT COUNT(*) AS total2 FROM agent WHERE role = 'employe'";
                        $result2 = $conn->query($sql);
                        if ($result2->num_rows > 0) {
                        $row = $result2->fetch_assoc();
                            echo "Nombre total des employés : " . $row['total2'];
                        } else {
                            echo "Aucune employé trouvé.";
                        }
                        ?>
                       </div>


                
                    </div>
                    <h2>Liste de tous les employers</h2>
                    <div class="ajout">
                        <form action="ajouter.php" method="GET">
                            <input type="submit" value="Ajouter un employé" />
                        </form>
                    </div>
                    <table>
                        
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Numéro de téléphone</th>
                                <th>Date d'embauche</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Action</th>
                              
                            </tr>
                        </thead>
                        
                        <tbody>
                        <?php                

                            // Si le formulaire est soumis pour supprimer un agent
                            if (isset($_POST['id_age'])) {
                                $id_age = $_POST['id_age'];

                                // Requête de suppression de l'agent dans la base de données
                                $sql_delete = "DELETE FROM agent WHERE id_age = ?";
                                $stmt_delete = $conn->prepare($sql_delete);
                                $stmt_delete->bind_param("i", $id_age);

                                if ($stmt_delete->execute()) {
                                    echo "<p style='color:green;'>Agent supprimé avec succès : ID $id_age.</p>";
                                    // Redirection après suppression
                                    exit();
                                } else {
                                    echo "<p style='color:red;'>Erreur lors de la suppression : " . $conn->error . "</p>";
                                }
                                $stmt_delete->close();
                            }

                            // Requête pour afficher la table agent
                            $sql = "SELECT id_age, nom_age, prenom_age, email_age, num_age, dateEmbauche_age, statut_age, role FROM agent";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                // Boucle pour afficher les clients
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <th>" . $row['id_age'] . "</th>
                                            <td>" . $row['nom_age'] . "</td>
                                            <td>" . $row['prenom_age'] . "</td>
                                            <td>" . $row['email_age'] . "</td>
                                            <td>" . $row['num_age'] . "</td>
                                            <td>" . $row['dateEmbauche_age'] . "</td>
                                            <td>" . $row['role'] . "</td>
                                            <td>" . ($row['statut_age'] ? 'Actif' : 'Inactif') . "</td>
                                            
                                            <!-- Bouton de modification -->
                                            <td>
                                                <div class='diva'>
                                                    <form action='modifierEmployer.php' method='GET'>
                                                        <input type='hidden' name='id_age' value='" . $row['id_age'] . "' />
                                                        <input type='submit' value='Modifier' />
                                                    </form>
                                                    <form action='' method='POST' onsubmit='return confirm(\"Êtes-vous sûr de vouloir supprimer cet agent ?\");'>
                                                        <input type='hidden' name='id_age' value='" . $row['id_age'] . "' />
                                                        <input type='submit' value='Supprimer' />
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>";
                                }  
                            } else {
                                echo "Aucun client trouvé.";
                            }
                            ?>

                        </tbody>
                    </table>
                </div>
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
                        echo "Nombre total des réservations : " . $row['total'];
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
                    <a href="Reserva2.php"><button>Ajouter un réservation</button></a>
                    <div class="divbutt">
                        <button class="bu but" id="but2">EN ATTENTE</button>
                        <button class="bu" id="but3">CONFIRMEE</button>
                        <button class="bu" id="but4">ANNULEE</button>
                        <button class="bu" id="but1">TOUT</button>
                    </div>
                </div>
                <div class="div23 tab">
                    <h2>Liste des réservations en attente.</h2>
                    <div class="div231">
                        <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ID-Client</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>visite</th>
                                <th>effectif</th>
                                <th>hébergement</th>
                                <th>guide</th>
                                <th>Activités</th>
                                <th>Séjours</th>
                                <th>Statut</th>
                                <th>Modifier</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php
                                 $sql = "SELECT vue_reservations.*,                               
                                 client.prenom_cli AS nom_cli, 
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
                            WHERE vue_reservations.statut_res = 'En attente'
                          GROUP BY vue_reservations.id_res
                          ORDER BY vue_reservations.id_res DESC";
                 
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
                             <td>
                             <form action='modifier.php' method='get'>
                             <input type='hidden' name='id_res' value='" . $row['id_res'] . "' />
                             <input type='submit' value='Modifier' />
                             </form>
                             </td>
                        </tr>";
                 }


                            ?>

                        </tbody>
                    </table>
                    </div>
                </div>
                <div style="display: none" class="div25 tab">
                <h2>Liste des réservations confirmées.</h2>
                <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ID-Client</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>visite</th>
                                <th>effectif</th>
                                <th>hébergement</th>
                                <th>guide</th>
                                <th>Activités</th>
                                <th>Séjours</th>
                                <th>Statut</th>
                                <th>Modifier</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php
                                 $sql = "SELECT vue_reservations.*,                               
                                 client.prenom_cli AS nom_cli, 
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
                       WHERE vue_reservations.statut_res = 'Confirmée'
                          GROUP BY vue_reservations.id_res
                          ORDER BY vue_reservations.id_res DESC";
                 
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
                             <td>
                             <form action='modifier.php' method='get'>
                             <input type='hidden' name='id_res' value='" . $row['id_res'] . "' />
                             <input type='submit' value='Modifier' />
                             </form>
                             </td>
                        </tr>";
                 }


                            ?>

                        </tbody>
                    </table>
                </div>
                <div style="display: none" class="div26 tab">
                <h2>Liste des réservations annulées.</h2>
                <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ID-Client</th>
                                <th>Client</th>
                                <th>Date</th>
                                <th>visite</th>
                                <th>effectif</th>
                                <th>hébergement</th>
                                <th>guide</th>
                                <th>Activités</th>
                                <th>Séjours</th>
                                <th>Statut</th>
                                <th>Modifier</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                            
                            <?php
                                 $sql = "SELECT vue_reservations.*,                               
                                 client.prenom_cli AS nom_cli, 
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
                       WHERE vue_reservations.statut_res = 'Annulée'
                          GROUP BY vue_reservations.id_res
                          ORDER BY vue_reservations.id_res DESC";
                 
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
                             <td>
                             <form action='modifier.php' method='get'>
                             <input type='hidden' name='id_res' value='" . $row['id_res'] . "' />
                             <input type='submit' value='Modifier' />
                             </form>
                             </td>
                        </tr>";
                 }


                            ?>

                        </tbody>
                    </table>
                </div>
                <div style="display: none;" class="div24 tab">
                <h2>Liste de toutes les réservations.</h2>
                <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>ID-Client</th>
                                <th>Client</th>
                                <th>Date</th>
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
                                $sql = "SELECT vue_reservations.*,                               
                                client.prenom_cli AS nom_cli, 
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
                      
                         GROUP BY vue_reservations.id_res
                         ORDER BY vue_reservations.id_res DESC";
                 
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
            </div>
            <div class="div2" id="cont3">
                <div class="div21">
                    <h1>GESTION DES HEBERGEMENTS</h1>
                </div>
                <div class="cont31">
                    <div class="div">
                        <?php 
                        
                        ?>
                    
                    </div>
                </div>
                <div class="cont32">
                    <h2>Liste de tous les hébergements</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Capacité</th>
                                <th>Prix Nuitée</th>
                                <th>Type</th>
                                <th>Disponible</th>
                           
                                
                            </tr>
                        </thead>
                        <tbody>
                        <?php                          
                            // Vérifier si des données de mise à jour sont envoyées via POST
                            if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id_heb']) && isset($_POST['disponible_heb'])) {
                                $id_heb = $_POST['id_heb'];
                                $disponible_heb = $_POST['disponible_heb'];

                                // Requête de mise à jour de la quantité disponible
                                $sql = "UPDATE hebergement SET disponible_heb = ? WHERE id_heb = ?";
                                $stmt = $conn->prepare($sql);

                                if ($stmt) {
                                    // Lier les paramètres et exécuter la requête
                                    $stmt->bind_param("ii", $disponible_heb, $id_heb);
                                    if ($stmt->execute()) {
                                        // echo "<p style='color: green;'>Quantité mise à jour avec succès !</p>";
                                    } else {
                                        // echo "<p style='color: red;'>Erreur lors de la mise à jour : " . $stmt->error . "</p>";
                                    }
                                    $stmt->close();
                                } else {
                                    // echo "<p style='color: red;'>Erreur de préparation de la requête : " . $conn->error . "</p>";
                                }
                            }

                            // Récupérer les hébergements depuis la base de données
                            $sql = "SELECT id_heb, capacite_heb, prixNuitee_heb, type_heb, disponible_heb FROM hebergement";
                            $result = $conn->query($sql);


                            // Requête pour récupérer les données de la table hebergement
                            $sql = "SELECT id_heb, capacite_heb, prixNuitee_heb, type_heb, disponible_heb FROM hebergement";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <th>" . $row['id_heb'] . "</th>
                                            <td>" . $row['capacite_heb'] . "</td>
                                            <td>" . $row['prixNuitee_heb'] . "</td>
                                            <td>" . $row['type_heb'] . "</td>
                                        
                                            <td>
                                            <!-- Formulaire pour modifier la quantité disponible -->
                                            <form action='' method='POST'>
                                            <input type='hidden' name='id_heb' value='" . $row['id_heb'] . "' />
                                            <input type='number' name='disponible_heb' value='" . $row['disponible_heb'] . "' min='0' />
                                            <input type='submit' value='Modifier' />
                                            </form>
                                            </td>
                                        </tr>";
                                }

                                // Fin du tableau HTML
                                ;
                            } else {
                                echo "Aucun hébergement trouvé.";
                            }                             
                            ?>

                        </tbody>
                    </table>
                </div>
            </div>
            <div class="div2" id="cont4">
            <div class="div21">
                    <h1>GESTION DES GUIDES</h1>
                </div>
                <div class="cont31">
                <div class="div">
               
                    </div>
                </div>
                <div class="cont32">
                    <h2>Liste de tous les guides</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>nom</th>
                                <th>Prenom</th>
                                <th>Spécialité</th>
                                <th>disponibilite</th>
                                <th>Modifier</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php                
                           
                                                        
                            // Si le formulaire est soumis
                            if (isset($_POST['id_gui']) && isset($_POST['disponibilite_gui'])) {
                                $id_gui = $_POST['id_gui'];
                                $disponibilite_gui = $_POST['disponibilite_gui'];

                                // Requête de mise à jour de la disponibilité dans la base de données
                                $sql_update = "UPDATE guide SET disponibilite_gui = ? WHERE id_gui = ?";
                                $stmt_update = $conn->prepare($sql_update);
                                $stmt_update->bind_param("ii", $disponibilite_gui, $id_gui);

                                if ($stmt_update->execute()) {
                                    // echo "<p style='color:green;'>Disponibilité mise à jour avec succès pour le guide ID: $id_gui.</p>";
                                } else {
                                    // echo "<p style='color:red;'>Erreur lors de la mise à jour: " . $conn->error . "</p>";
                                }
                                $stmt_update->close();
                            }



                            // Requête pour récupérer les données de la table guide
                            $sql = "SELECT id_gui, nom_gui, prenom_gui, disponibilite_gui, specialite_gui FROM guide";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                               
                                // Boucle pour parcourir les résultats et les afficher dans le tableau
                                while ($row = $result->fetch_assoc()) {
                                    // Définir si la disponibilité est Oui ou Non en fonction du booléen
                                    $disponibilite = $row['disponibilite_gui'] ? 'Oui' : 'Non';

                                    echo "<tr>
                                            <th>" . $row['id_gui'] . "</th>
                                            <td>" . $row['nom_gui'] . "</td>
                                            <td>" . $row['prenom_gui'] . "</td>
                                            <td>" . $row['specialite_gui'] . "</td>
                                            <td>" . $disponibilite . "</td>
                                            <td>
                                                <!-- Formulaire pour modifier la disponibilité -->
                                                <form action='' method='POST'>
                                                    <input type='hidden' name='id_gui' value='" . $row['id_gui'] . "' />
                                                    <select name='disponibilite_gui'>
                                                        <option value='1'" . ($row['disponibilite_gui'] ? ' selected' : '') . ">Oui</option>
                                                        <option value='0'" . (!$row['disponibilite_gui'] ? ' selected' : '') . ">Non</option>
                                                    </select>
                                                    <input type='submit' value='Modifier' />
                                                </form>
                                            </td>
                                        </tr>";
                                }

                                
                            } else {
                                echo "Aucun guide trouvé.";
                            }

                         
                            ?>



                        </tbody>
                    </table>
                </div>
            </div>
            <div class="div2" id="cont5">
            <div class="div21">
                    <h1>GESTION DES ACTIVITES</h1>
                </div>
                <div class="cont31">
                    <div class="div">
                        <?php 
                        
                        ?>
                    
                    </div>
                </div>
                <div class="cont32">
                    <h2>Liste de toutes les activités</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Prix Unitaire</th>
                                <th>Type</th>
                                <th>Equipement disponible</th>
                                <th>Action</th>
                               
                            </tr>
                        </thead>
                        <tbody>
                        <?php                
                           
                                                            
                            // Si le formulaire est soumis pour modifier le nombre d'équipements
                            if (isset($_POST['id_act']) && isset($_POST['equi_act'])) {
                                $id_act = $_POST['id_act'];
                                $equi_act = $_POST['equi_act'];

                                // Requête de mise à jour du nombre d'équipements dans la base de données
                                $sql_update = "UPDATE activite SET equi_act = ? WHERE id_act = ?";
                                $stmt_update = $conn->prepare($sql_update);
                                $stmt_update->bind_param("ii", $equi_act, $id_act);

                                if ($stmt_update->execute()) {
                                    // echo "<p style='color:green;'>Nombre d'équipements mis à jour avec succès pour l'activité ID: $id_act.</p>";
                                } else {
                                    // echo "<p style='color:red;'>Erreur lors de la mise à jour: " . $conn->error . "</p>";
                                }
                                $stmt_update->close();
                            }

                            // Requête pour afficher la table activite
                            $sql = "SELECT id_act, prix_act, type_act, equi_act FROM activite";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                           
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <th>" . $row['id_act'] . "</th>
                                            <td>" . $row['prix_act'] . "</td>
                                            <td>" . $row['type_act'] . "</td>
                                            <td>" . $row['equi_act'] . "</td>
                                            <td>
                                                <form action='' method='POST'>
                                                    <input type='hidden' name='id_act' value='" . $row['id_act'] . "' />
                                                    <input type='number' name='equi_act' value='" . $row['equi_act'] . "' min='0' required />
                                                    <input type='submit' value='Modifier' />
                                                </form>
                                            </td>
                                        </tr>";
                                }

                                // Fin du tableau HTML
                               
                            } else {
                                echo "Aucune activité trouvée.";
                            }

                           
                            ?>



                        </tbody>
                    </table>
                </div>
            </div>
            <div class="div2" id="cont6">
            <div class="div21">
                    <h1>GESTION DES UTILISATEURS</h1>
                </div>
                <div class="cont31">
                <div class="div">
                    <?php 
                        $sql = "SELECT COUNT(*) AS total FROM client";
                        $result = $conn->query($sql);
                        if ($result) {
                        $row = $result->fetch_assoc();
                        echo "Nombre total des clients : " . $row['total'];
                        } else {
                        echo "Erreur lors de la récupération des données : " . $conn->error;
                        }
                        ?>
                    </div>
                    <input id="ajoutclient" value="Ajouter un client">
                    
                </div>
                <div class="cont32">
                    
                    <h2>Liste de tous les utilisateurs</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nom</th>
                                <th>Prenom</th>
                                <th>Email</th>
                                <th>Numero de téléphone</th>
                              
                               
                            </tr>
                        </thead>
                        <tbody>
                        <?php                
                           
                                                        
                            // Si le formulaire est soumis pour supprimer un client
                            if (isset($_POST['id_cli'])) {
                                $id_cli = $_POST['id_cli'];

                                // Requête de suppression du client dans la base de données
                                $sql_delete = "DELETE FROM client WHERE id_cli = ?";
                                $stmt_delete = $conn->prepare($sql_delete);
                                $stmt_delete->bind_param("i", $id_cli);

                                if ($stmt_delete->execute()) {
                                    // echo "<p style='color:green;'>Client supprimé avec succès : ID $id_cli.</p>";
                                } else {
                                    // echo "<p style='color:red;'>Erreur lors de la suppression : " . $conn->error . "</p>";
                                }
                                $stmt_delete->close();
                            }

                            // Requête pour afficher la table client
                            $sql = "SELECT id_cli, nom_cli, prenom_cli, email_cli, num_cli FROM client WHERE role = 'client'";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                            
                                // Boucle pour afficher les clients
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>
                                            <th>" . $row['id_cli'] . "</th>
                                            <td>" . $row['nom_cli'] . "</td>
                                            <td>" . $row['prenom_cli'] . "</td>
                                            <td>" . $row['email_cli'] . "</td>
                                            <td>" . $row['num_cli'] . "</td>
                                            
                                        </tr>";
                                }  
                            } else {
                                echo "Aucun client trouvé.";
                            }
                            ?>
                        </tbody>
                    </table>
                   

                    </div>
                </div>
            </div>
        </div>
            
        
    </section>
    <div id="client">
        <div class="aclient">
                    <div id="retour" class="cox">
                          <svg id="svg3" xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24"><path d="m16.192 6.344-4.243 4.242-4.242-4.242-1.414 1.414L10.535 12l-4.242 4.242 1.414 1.414 4.242-4.242 4.243 4.242 1.414-1.414L13.364 12l4.242-4.242z"/></svg>                   
                    </div>
            <form action="" method="POST">
            <?php
                    // Inclure la connexion à la base de données
                    include 'connexion.php';
                    $message = '';

                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        // Récupérer les données du formulaire
                        $nom = $_POST['nom_cli'];
                        $prenom = $_POST['prenom_cli'];
                        $email = $_POST['email_cli'];
                        $mdp = password_hash($_POST['mdp_cli'], PASSWORD_BCRYPT);  // Cryptage du mot de passe
                        $num = $_POST['num_cli'];
                        $date_inscription = date('Y-m-d');  // Date actuelle
                        $statut = "actif"; // Exemple de statut

                        // Vérifier si l'email existe déjà dans la base de données
                        $sql_check = "SELECT id_cli FROM client WHERE email_cli = ?";
                        $stmt_check = $conn->prepare($sql_check);
                        $stmt_check->bind_param("s", $email);
                        $stmt_check->execute();
                        $stmt_check->store_result(); // Stocker le résultat pour vérifier le nombre de lignes retournées

                        if ($stmt_check->num_rows > 0) {
                            // L'email existe déjà
                            $message = "Erreur : cet email est déjà utilisé.";
                        } else {
                            // Si l'email n'existe pas, on procède à l'insertion
                            $sql_insert = "INSERT INTO client (nom_cli, prenom_cli, email_cli, num_cli, mdp_cli, dateinscrit_cli) 
                                        VALUES (?, ?, ?, ?, ?, ?)";

                            $stmt_insert = $conn->prepare($sql_insert);
                            $stmt_insert->bind_param("ssssss", $nom, $prenom, $email, $num, $mdp, $date_inscription);

                            if ($stmt_insert->execute()) {
                                $message = "Le client a été ajouté avec succès.";
                            } else {
                                $message = "Erreur lors de l'ajout du client.";
                            }

                            $stmt_insert->close();
                        }

                        // Fermer la déclaration et la connexion
                        $stmt_check->close();
                        $conn->close();
                    }
                    ?>
                <label for="nom">Nom du client :</label>
                <input type="text" id="nom" name="nom_cli" required><br>
                
                <label for="prenom">Prénom du client :</label>
                <input type="text" id="prenom" name="prenom_cli" required><br>
                
                <label for="email">Email du client :</label>
                <input type="email" id="email" name="email_cli" required>
                <span style="color: red"> <?php echo $message ?></span><br>
                
                <label for="mdp">Créer son mot de pass :</label>
                <input type="password" id="mdp" name="mdp_cli" required><br>
                
                <label for="num">Son numéro de téléphone :</label>
                <input type="text" id="num" name="num_cli" required><br>
                
                <input id="ajout1" type="submit" value="Ajouter Client">
            </form>
            
            
          

        </div>
    </div>
    <script src="scriptAdmin.js"></script>
</body>
</html>