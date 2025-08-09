<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Droits de visites</title>
    <link rel="stylesheet" href="style.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body id="droit">
    <script>
        $(document).ready(function(){
            $("#menu").load("Menu.php");
        });
    </script>
    <div id="menu"></div>

    <div class="DIv1">
        <h2>Droits de Visites</h2>
        <p>Les droits de visite sont des dispositions essentielles qui garantissent aux visiteurs l'accès à des services de qualité et à des expériences enrichissantes lors de leur séjour dans notre parc national, tout en préservant l'intégrité des ressources naturelles et culturelles que nous avons à cœur de protéger.</p>
        <div class="DIv11"><img src="Image/droit1.jpg" alt=""></div>
        <div class="DIv11" style="background: rgb(0, 0, 0, .3);"></div>
        <div class="D1">
            <h2>Tarif d'entrer :</h2>
            <p><span class="span1">60 000 Ar</span> pour adulte.</p>
            <p><span class="span1">25 000 Ar</span> pour enfant.</p>
        </div>
        <h2>Tarif pour guide :</h2>
        <div id="tarif" class="DIv12">
            <div class="DIv121">
                <div class="DIv1211">
                    <img src="Image/Pro.jpg" alt="">
                    <div class="black"></div>
                    <h1>Professionnel</h1>
                </div>   
                <div class="DIv1212">
                    <span>Un expert inestimable, offrant des connaissances approfondies et un accompagnement essentiel pour les chercheurs en quête de découvertes.</span>
                    <div class="D1212">
                        <p><span>600 000 AR</span> / jour</p>
                        
                        <a href="Reserva.php"><button>Choisir</button></a>
                    </div>
                </div>
            </div>
            <div class="DIv121">
                <div class="DIv1211">
                    <img src="Image/Groupe.jpg" alt="">
                    <div class="black"></div>
                    <h1>En groupe</h1>
                </div>   
                <div class="DIv1212">
                    <span>Un guide en groupe pour un parc national, capable de diriger les visiteurs à travers les sentiers tout en partageant des connaissances fascinantes sur la faune, la flore, et l'histoire du lieu.</span>
                    <div class="D1212">
                        <p><span>350 000 AR</span> / jour</p>
                        
                        <a href="Reserva.php"><button>Choisir</button></a>
                    </div>
                </div>
            </div>
            <div class="DIv121">
                <div class="DIv1211">
                    <img src="Image/VisiteVehicul.jpg" alt="">
                    <div class="black"></div>
                    <h1>En véhicul</h1>
                </div>   
                <div class="DIv1212">
                    <span>Le guide en véhicule vous fait découvrir le parc national avec des explications captivantes tout au long du trajet en vous assurant une expérience confortable et complète.</span>
                    <div class="D1212">
                        <p><span>700 000 AR</span> / jour</p>
                        
                        <a href="Reserva.php"><button>Choisir</button></a>
                    </div>
                </div>
            </div>
            <div class="DIv121">
                <div class="DIv1211">
                    <img src="Image/special.jpg" alt="">
                    <div class="black"></div>
                    <h1>Specialisé</h1>
                </div>   
                <div class="DIv1212">
                    <span>Un guide spécialisé ou personnalisé offre une expérience sur mesure du parc national, adaptée à vos intérêts spécifiques, garantissant une exploration approfondie et enrichissante.</span>
                    <div class="D1212">
                        <p><span>800 000 AR</span> / jour</p>
                    
                        <a href="Reserva.php"><button>Choisir</button></a>
                    </div>
                </div>
            </div>
            <div class="DIv121">
                <div class="DIv1211">
                    <img src="Image/sansguide.webp" alt="">
                    <div class="black"></div>
                    <h1>Sans guide</h1>
                </div>   
                <div class="DIv1212">
                    <span>Explorez le parc national en toute liberté à votre propre rythme, en découvrant les merveilles naturelles et les paysages à votre façon, sans guide.</span>
                    <div class="D1212">
                        <p>Droits de visite seulement</p>
                        <p><span>60 000 AR</span> / adulte</p>
                        <p><span>25 000 AR</span> / enfant</p>
                        <a href="Reserva.php"><button>Choisir</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <script src="script.js"></script>
</body>
</html>