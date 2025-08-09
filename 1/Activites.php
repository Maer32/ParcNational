<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Activités</title>
    <link rel="stylesheet" href="style.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body>
    <script>
        $(document).ready(function(){
            $("#menu").load("Menu.php");
        });
    </script>
    <div id="menu"></div>

    <div class="Div1">
        <div id="peche" class="Div11">
            <div class="Div111">
                <img src="Image/pêche1.jpg" alt="">
            </div>
            <div class="Div112">
                <div class="Div1121">
                    <div class="h2">
                        <img src="Image/iconepeche.png" alt="">
                        <h2>PÊCHE</h2>
                    </div>
                    <div class="p">
                        <p><strong> Equipements fournis :</strong> Canne à pêche et moulinet | Ligne de pêche | Hameçons | Appâts | Flotteurs | Flotteurs.</p>
                        <p>Venez pêcher dans les eaux paisibles du parc national, un cadre naturel idéal pour se détendre et profiter de la faune locale.</p>
                    </div>
                </div>
                <div class="Div1122">
                <a href="Reserva.php"><button>Réserver</button></a>
                    <p><span>10 000 Ar</span> / jour / canne</p>
                </div>
            </div>
        </div>
        <div id="kayak" class="Div11">
            <div class="Div111">
                <img src="Image/kayak1.jpg" alt="">
            </div>
            <div class="Div112">
                <div class="Div1121">
                    <div class="h2">
                        <img src="Image/iconkayak.png" alt="">
                        <h2>KAYAK</h2>
                    </div>
                    <div class="p">
                        <p><strong> Equipements fournis :</strong> Kayak | Pagaie | Gilet de sauvetage | Casque.</p>
                        <p>Parcourez les rivières et lacs du parc national en kayak et découvrez des paysages naturels exceptionnels.</p>
                    </div>
                </div>
                <div class="Div1122">
                <a href="Reserva.php"><button>Réserver</button></a>
                    <p><span>20 000 Ar</span> / jour / kayak</p>
                </div>
            </div>
        </div>
        <div id="astro" class="Div11">
            <div class="Div111">
                <img src="Image/astro.webp" alt="">
            </div>
            <div class="Div112">
                <div class="Div1121">
                    <div class="h2">
                        <img src="Image/iconeastro.png" alt="">
                        <h2>ASTROTOURISME</h2>
                    </div>
                    <div class="p">
                        <p><strong> Equipements fournis :</strong> Télescope.</p>
                      
                        <p>Plongez dans l'immensité du ciel étoilé avec nos activités d'astrotourisme, et explorez l'univers sous un ciel pur, loin de toute pollution lumineuse.</p>
                    </div>
                </div>
                <div class="Div1122">
                <a href="Reserva.php"><button>Réserver</button></a>
                    <p><span>20 000 Ar</span> / nuit / télescope</p>
                </div>
            </div>
        </div>
        <div id="vtt" class="Div11">
            <div class="Div111">
                <img src="Image/vtt1.jpg" alt="">
            </div>
            <div class="Div112">
                <div class="Div1121">
                    <div class="h2">
                        <img src="Image/vtticone.png" alt="">
                        <h2>Vélo tout-terrain</h2>
                    </div>
                    <div class="p">
                        <p><strong> Equipements inclus :</strong> Vélo tout-terrain (VTT) | Casque | Gants | Genouillères et coudières | Carte des sentiers.</p>
                        <p>Parcourez les sentiers pittoresques du parc national en VTT et vivez une aventure exaltante au cœur de la nature.</p>
                    </div>
                </div>
                <div class="Div1122">
                <a href="Reserva.php"><button>Réserver</button></a>
                    <p><span>50 000 Ar</span> / jour / VTT</p>
                </div>
            </div>
        </div>
        <div id="visite" class="Div11">
            <div class="Div111">
                <img src="Image/visite.jpg" alt="">
            </div>
            <div class="Div112">
                <div class="Div1121">
                    <div class="h2">
                        <img src="Image/iconevisiteur.png" alt="">
                        <h2>VISITE SEULEMENT</h2>
                    </div>
                    <div class="p">
                        <p><strong> Equipements inclus :</strong> Carte.</p>
                        <p>Découvrez la beauté naturelle du parc national à travers nos visites guidées. Explorez des paysages à couper le souffle et apprenez-en davantage sur la faune et la flore uniques qui y habitent.</p>
                    </div>
                </div>
                <div class="Div1122">
                    <p><span><a href="Droit.php"><button>Droit de visite</button></a></span></p>
                </div>
            </div>
        </div>
    </div>
    


    <script src="script.js"></script>
</body>
</html>