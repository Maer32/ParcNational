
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
    <title>Accueil</title>
    <link rel="stylesheet" href="style.css">
    <script src="jQ/jquery-3.7.1.js"></script>
    <script src="jQ/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

</head>
<body>
    <?php
        $message = isset($_SESSION['message']) ? $_SESSION['message'] : null;

        unset($_SESSION['message']); // Clear the session message
    ?>
    <script>
        $(document).ready(function() {
            // Output the PHP session variable as a JavaScript string
            var Message = <?php echo json_encode($message); ?>; // Use json_encode for safe output
            
            if (Message) {
                // Show SweetAlert notification with the message
                Swal.fire({
                    title: 'Succès!',
                    text: Message,
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            }
        });
        </script>
    <section id="sec1">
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
                                echo "<span>Se connecter</span>";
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
                                <li><a href="Reserva.php">Réservation</a></li>
                                
                            </ul>
                        </div>
                        <div class="div1323">
                            <h2><a href="Hebergement.php"><span>HEBERGEMENTS</span></a></h2>
                            <ul>
                                <li><a href="Hebergement.php#camp">Camping</a></li>
                                <li><a href="Hebergement.php#aube">Auberges</a></li>
                                <li><a href="Hebergement.php#hot">Hôtels</a></li>
                                <li><a href="Hebergement.php#glamp">Glamping</a></li>
                            </ul>
                        </div>
                        <div class="div1323">
                            <h2><a href="Droit.php"><span>GUIDES</span></a></h2>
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
                            <h2><a id="cont" href="#footer"><span>À propos de nous</span></a></h2>
                            <ul>
                                <li><a id="cont" href="#footer">Contact</a></li>
                                <li><a id="cont" href="#footer">Aides</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
        <div class="div2">
            <div class="div21">
                <img src="Image/parc3.jpg" alt="">
            </div>
        </div>
    
        <div class="div3">
            <ul class="u1">
                <li id="Onglet1" class="liactive">Explorer tout</li>
                <li id="Onglet2">Hébergements</li>
                <li id="Onglet3">Guides</li>
                <li id="Onglet4">Activités</li>
            </ul>
    
            <div class="div31">
                <div id="o1" class="div311 active" >
                    <div class="d311">
                        <a href="Hebergement.php">
                            <div class="div3111">
                                <img src="Image/camping.jpg" alt="">
                                <div class="black">
                                    <p>Logement</p>
                                </div>
                            </div>
                        </a>
                        <a href="Droit.php">
                            <div class="div3111">
                                <img src="Image/Droit.jpg" alt="">
                                <div class="black">
                                    <p>Droit de visite</p>
                                </div>
                            </div>
                        </a>
                        <a href="#">
                            <div class="div3111">
                                <img src="Image/faune.jpg" alt="">
                                <div class="black">
                                    <p>Faune & Paysages</p>
                                </div>
                            </div>
                        </a>
                        <a href="Activites.php">
                            <div class="div3111">
                                <img src="Image/Activite.jpg" alt="">
                                <div class="black">
                                    <p>Activités</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div id="o2" class="div311" >
                    <div class="d311">
                        <a href="Hebergement.php#camp">
                            <div class="div3111">
                                <img src="Image/Camping2.jpg" alt="">
                                <div class="black">
                                    <p>Camping</p>
                                </div>
                            </div>
                        </a>
                        <a href="Hebergement.php#aube">
                            <div class="div3111">
                                <img src="Image/Auberge.jpg" alt="">
                                <div class="black">
                                    <p>Auberge</p>
                                </div>
                            </div>
                        </a>
                        <a href="Hebergement.php#hot">
                            <div class="div3111">
                                <img src="Image/Hotel.jpg" alt="">
                                <div class="black">
                                    <p>Hôtels</p>
                                </div>
                            </div>
                        </a>
                        <a href="Hebergement.php#glamp">
                            <div class="div3111">
                                <img src="Image/Glamping.jpeg" alt="">
                                <div class="black">
                                    <p>Glamping</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div id="o3" class="div311" >
                    <div class="d311">
                        <a href="Droit.php#tarif">
                            <div class="div3111">
                                <img src="Image/Pro.jpg" alt="">
                                <div class="black">
                                    <p>Professionnel</p>
                                </div>
                            </div>
                        </a>
                        <a href="Droit.php#tarif">
                            <div class="div3111">
                                <img src="Image/Groupe.jpg" alt="">
                                <div class="black">
                                    <p>En groupe</p>
                                </div>
                            </div>
                        </a>
                        <a href="Droit.php#tarif">
                            <div class="div3111">
                                <img src="Image/VisiteVehicul.jpg" alt="">
                                <div class="black">
                                    <p>En véhicule</p>
                                </div>
                            </div>
                        </a>
                        <a href="Droit.php#tarif">
                            <div class="div3111">
                                <img src="Image/special.jpg" alt="">
                                <div class="black">
                                    <p>Spécialisés</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                <div id="o4" class="div311" >
                    <div class="d311">
                        <a href="Activites.php#kayak">
                            <div class="div3111">
                                <img src="Image/Kayak.jpg" alt="">
                                <div class="black">
                                    <p>Sports nautiques</p>
                                </div>
                            </div>
                        </a>
                        <a href="Activites.php#vtt">
                            <div class="div3111">
                                <img src="Image/VTT.jpg" alt="">
                                <div class="black">
                                    <p>Vélo tout-terrain</p>
                                </div>
                            </div>
                        </a>
                        <a href="Activites.php#peche">
                            <div class="div3111">
                                <img src="Image/Pêche.jpg" alt="">
                                <div class="black">
                                    <p>Pêche</p>
                                </div>
                            </div>
                        </a>
                        <a href="Activites.php#astro">
                            <div class="div3111">
                                <img src="Image/Etoile.jpg" alt="">
                                <div class="black">
                                    <p>astrotourisme</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="div4">
            <h1>Planifier votre visite</h1>
            <div class="div41">
                <a href="Droit.php">
                <div class="div411">
                    <img src="Image/Activite.jpg" alt="">
                    <div class="black">
                        <p>Ticket</p>
                    </div>
                </div>
                </a>
                <a href="Reserva.php">
                <div class="div412">
                    <img src="Image/Reservation.jpg" alt="">
                    <div class="black">
                        <p>Réservation</p>
                    </div>
                </div>
                </a>
               
            </div>
        </div>
        
    </section>
    <section class="carte">
        <div class="carte1">
            <h2>Carte du parc</h2>
            <p>Découvrez les merveilles du parc national ! Utilisez la carte interactive pour explorer les différents sentiers, les points de vue panoramiques, les aires de camping, et les zones d'observation de la faune. Planifiez votre visite en toute simplicité et profitez pleinement de votre expérience en pleine nature.</p>
            <div class="but">
                <button class="mapbut activebut" id="car">Vue carte</button>
                <button class="mapbut" id="sat">Vue satellite</button>
            </div>
        </div>
        <div class="carte2">
            <div class="cartes">
                <svg class="x" id="svg5" xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24"><path d="m16.192 6.344-4.243 4.242-4.242-4.242-1.414 1.414L10.535 12l-4.242 4.242 1.414 1.414 4.242-4.242 4.243 4.242 1.414-1.414L13.364 12l4.242-4.242z"/></svg>
                <div class="cache">
                    <p>Appuyer pour naviguer</p>
                </div>
                
                <div class="mapcar activecart">
                    <div id="map1" class="divc"></div>
                </div>
                <div class="mapsat">
                    <div id="map2" class="divc"></div>
                </div>
            </div>
        </div>
    </section>
    <section id="info">
        <div class="info">
            <div class="inf"></div>
            <div class="inf"></div>
            <div class="inf"></div>      
        </div>
    </section>
    <footer id="footer">

        <div class="foot">
            <div class="foot1">
                <div class="footer-section">
                    <h4>À propos de nous</h4>
                    <p>Parc National</p>
                    <p>District de Ranohira, Région d'Ihorombe, Madagascar</p>
                    <p>Email : Parc@nationale.com</p>
                </div>
                
                <div class="footer-section">
                    <h4>Navigation</h4>
                    <ul>
                        <li><a href="/about">À propos</a></li>
                        <li><a href="/contact">Contact</a></li>
                        <li><a href="/services">Services</a></li>
                        <li><a href="/privacy">Politique de confidentialité</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="foot2">   
                <div class="footer-section">
                    <h4>Suivez-nous</h4>
                    <a href="https://facebook.com"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M13.397 20.997v-8.196h2.765l.411-3.209h-3.176V7.548c0-.926.258-1.56 1.587-1.56h1.684V3.127A22.336 22.336 0 0 0 14.201 3c-2.444 0-4.122 1.492-4.122 4.231v2.355H7.332v3.209h2.753v8.202h3.312z"/></svg></i></a>
                    <a href="https://twitter.com"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M19.633 7.997c.013.175.013.349.013.523 0 5.325-4.053 11.461-11.46 11.461-2.282 0-4.402-.661-6.186-1.809.324.037.636.05.973.05a8.07 8.07 0 0 0 5.001-1.721 4.036 4.036 0 0 1-3.767-2.793c.249.037.499.062.761.062.361 0 .724-.05 1.061-.137a4.027 4.027 0 0 1-3.23-3.953v-.05c.537.299 1.16.486 1.82.511a4.022 4.022 0 0 1-1.796-3.354c0-.748.199-1.434.548-2.032a11.457 11.457 0 0 0 8.306 4.215c-.062-.3-.1-.611-.1-.923a4.026 4.026 0 0 1 4.028-4.028c1.16 0 2.207.486 2.943 1.272a7.957 7.957 0 0 0 2.556-.973 4.02 4.02 0 0 1-1.771 2.22 8.073 8.073 0 0 0 2.319-.624 8.645 8.645 0 0 1-2.019 2.083z"/></svg></i></a>
                    <a href="https://instagram.com"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"><path d="M20.947 8.305a6.53 6.53 0 0 0-.419-2.216 4.61 4.61 0 0 0-2.633-2.633 6.606 6.606 0 0 0-2.186-.42c-.962-.043-1.267-.055-3.709-.055s-2.755 0-3.71.055a6.606 6.606 0 0 0-2.185.42 4.607 4.607 0 0 0-2.633 2.633 6.554 6.554 0 0 0-.419 2.185c-.043.963-.056 1.268-.056 3.71s0 2.754.056 3.71c.015.748.156 1.486.419 2.187a4.61 4.61 0 0 0 2.634 2.632 6.584 6.584 0 0 0 2.185.45c.963.043 1.268.056 3.71.056s2.755 0 3.71-.056a6.59 6.59 0 0 0 2.186-.419 4.615 4.615 0 0 0 2.633-2.633c.263-.7.404-1.438.419-2.187.043-.962.056-1.267.056-3.71-.002-2.442-.002-2.752-.058-3.709zm-8.953 8.297c-2.554 0-4.623-2.069-4.623-4.623s2.069-4.623 4.623-4.623a4.623 4.623 0 0 1 0 9.246zm4.807-8.339a1.077 1.077 0 0 1-1.078-1.078 1.077 1.077 0 1 1 2.155 0c0 .596-.482 1.078-1.077 1.078z"/><circle cx="11.994" cy="11.979" r="3.003"/></svg></a>
                </div>
                
                <div class="footer-section">
                    <h4>Newsletter</h4>
                    <form action="/newsletter" method="POST">
                        <input type="email" name="email" placeholder="Entrez votre email" required>
                        <button type="submit">S'inscrire</button>
                    </form>
                </div>
            </div>
        </div>
        
        
        <div id="last" class="footer-section">
            <p>&copy; 2024 Parc National. Tous droits réservés.</p>
            <a href="/terms">Conditions d'utilisation</a> | <a href="/privacy">Politique de confidentialité</a>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>

