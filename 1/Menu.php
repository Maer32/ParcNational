
<?php
session_start(); // Démarrer la session

// Vérifier si l'utilisateur veut se déconnecter
if (isset($_POST['logout'])) {
    // Détruire toutes les données de session
    $_SESSION = array(); // Vide toutes les variables de session

    // Si vous souhaitez supprimer le cookie de session
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"], $params["secure"], $params["httponly"]
        );
    }

    // Détruire la session
    session_destroy();

    // Rediriger vers la page principale ou une autre page
    header("Location: ../index.php"); // Remplacez index.php par la page vers laquelle vous souhaitez rediriger
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
    <link rel="stylesheet" href="style.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body>
 
        <div class="div1 blur">
            <div class="div11">
                <h1>ParcNational</h1>
            </div>
            <div class="div12">
                <div class="div121">
                   
                    <div id="compte" class="div1211">
                        <div class="pdp">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 2A10.13 10.13 0 0 0 2 12a10 10 0 0 0 4 7.92V20h.1a9.7 9.7 0 0 0 11.8 0h.1v-.08A10 10 0 0 0 22 12 10.13 10.13 0 0 0 12 2zM8.07 18.93A3 3 0 0 1 11 16.57h2a3 3 0 0 1 2.93 2.36 7.75 7.75 0 0 1-7.86 0zm9.54-1.29A5 5 0 0 0 13 14.57h-2a5 5 0 0 0-4.61 3.07A8 8 0 0 1 4 12a8.1 8.1 0 0 1 8-8 8.1 8.1 0 0 1 8 8 8 8 0 0 1-2.39 5.64z"/><path d="M12 6a3.91 3.91 0 0 0-4 4 3.91 3.91 0 0 0 4 4 3.91 3.91 0 0 0 4-4 3.91 3.91 0 0 0-4-4zm0 6a1.91 1.91 0 0 1-2-2 1.91 1.91 0 0 1 2-2 1.91 1.91 0 0 1 2 2 1.91 1.91 0 0 1-2 2z"/></svg>                        </div>
                            <?php 
                            include "connexion.php";                                                                    
                            
                            if (isset($_SESSION['id_client'])) {                              
                                echo "<span>" . $_SESSION['nom_client']  . " " . $_SESSION['prenom_client'] . "</span>";
                            } else {
                                echo '<span><a href="seconnecter.php">Se connecter   </a> <a href="sinscrire.php">S\'inscrire</a></span>';
                            }
                      
                            
                        ?>
                        
                    </div>
                    <div id="svg1" class="div1211b">    
                        <svg  xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 24 24"><path d="M4 6h16v2H4zm0 5h16v2H4zm0 5h16v2H4z"/></svg>
                    </div>
                </div>
            </div>
            <div id="div13" class="div13">
                <div class="div131">
                    <div id="svg2" class="div1311">
                        <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 24 24"><path d="m9 19 8-7-8-7z"/></svg>
                    </div>
                    <div class="div132">
                    <div class="div1321">
                            
                            <div id="span">
                            <div class="pdp">                   
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M12 2A10.13 10.13 0 0 0 2 12a10 10 0 0 0 4 7.92V20h.1a9.7 9.7 0 0 0 11.8 0h.1v-.08A10 10 0 0 0 22 12 10.13 10.13 0 0 0 12 2zM8.07 18.93A3 3 0 0 1 11 16.57h2a3 3 0 0 1 2.93 2.36 7.75 7.75 0 0 1-7.86 0zm9.54-1.29A5 5 0 0 0 13 14.57h-2a5 5 0 0 0-4.61 3.07A8 8 0 0 1 4 12a8.1 8.1 0 0 1 8-8 8.1 8.1 0 0 1 8 8 8 8 0 0 1-2.39 5.64z"/><path d="M12 6a3.91 3.91 0 0 0-4 4 3.91 3.91 0 0 0 4 4 3.91 3.91 0 0 0 4-4 3.91 3.91 0 0 0-4-4zm0 6a1.91 1.91 0 0 1-2-2 1.91 1.91 0 0 1 2-2 1.91 1.91 0 0 1 2 2 1.91 1.91 0 0 1-2 2z"/></svg>                            
                            </div >
                                <?php 
                                include "connexion.php";                                                                    
                                
                                if (isset($_SESSION['id_client'])) {                              
                                    echo "<span>" . $_SESSION['nom_client']  . " " . $_SESSION['prenom_client'] . "</span>";
                                    
                                  
                                    
                                } else {
                                    echo "<span><a href='seconnecter.php'>Se connecter</a></span>";
                                }
                        
                                
                                    ?>
                            </div>
                            <div>
                            <?php 

                            if (isset($_SESSION['id_client'])) {                              
                                    echo "
                                    <form onsubmit='return deconnecter()' action='' method='POST'>
                                    <button name='logout' type='submit'>Se déconnecter</button>
                                    </form>
                                    ";
                                    
                                }
                                ?>
                            </div>
                            
                        </div>
                        <div class="div1322">
                            <ul>
                                <li><a href="utilisateur.php">Accueil</a></li>
                                <li><a href="Reserva.php">Réservation</a></li>
                            </ul>
                        </div>
                        <div class="div1323">
                            <h2><a href="hebergement.php"><span>HEBERGEMENTS</span></a></h2>
                            <ul>
                                <li><a href="Hebergement.php#camp">Camping</a></li>
                                <li><a href="Hebergement.php#aube">Auberges</a></li>
                                <li><a href="Hebergement.php#hot">Hôtels</a></li>
                                <li><a href="Hebergement.php#glamp">Glamping</a></li>
                            </ul>
                        </div>
                        <div class="div1323">
                            <h2><a href="Droit.php#tarif"><span>GUIDES</span></a></h2>
                            <ul>
                                <li><a href="Droit.php#tarif">Professionnel</a></li>
                                <li><a href="Droit.php#tarif">En groupe</a></li>
                                <li><a href="Droit.php#tarif">En véhicule</a></li>
                                <li><a href="Droit.php#tarif">Spécialisés</a></li>
                            </ul>
                        </div>
                        <div class="div1323">
                            <h2><a href="Activites.php"><span>ACTIVITES</span></a></h2>
                            <ul>
                                <li><a href="Activites.php#kayak">Kayak/Canoë</a></li>
                                <li><a href="Activites.php#vtt">Vélo tout-terrain</a></li>
                                <li><a href="Activites.php#peche">Pêche</a></li>
                                <li><a href="Activites.php#astro">Observation des étoiles</a></li>
                            </ul>
                        </div>
                        <div class="div1323">
                            <h2><a href="#"><span>À propos de nous</span></a></h2>
                            <ul>
                                <li><a href="#">Contact</a></li>
                                <li><a href="#">Aides</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
    

        <script src="script.js"></script>

</body>
</html>