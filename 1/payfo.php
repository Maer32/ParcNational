<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Parc National</title>
    <link rel="stylesheet" href="payfo.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body>
    
    
    <script>
        $(document).ready(function(){
            $("#menu").load("Menu.php");
        });
    </script>
    <div id="menu"></div>
    
    


    <header>
        <br>
    </header>

    <section class="paysages">
        <h2>Paysages</h2>
        <p>Découvrez les paysages variés, des montagnes majestueuses aux rivières scintillantes.</p>
        <div class="images">
            <img src="Image/montagne.jpg" alt="Montagnes majestueuses">
            <img src="Image/foret.jpg" alt="Forêt denses">
            <img src="Image/paysage3.jpg" alt="Lac au lever du soleil">
        </div>
    </section>

    <section class="flore">
        <h2>Flore</h2>
        <p>Explorez la riche biodiversité de notre flore, des arbres emblématiques aux fleurs sauvages.</p>
        <div class="images">
            <img src="Image\fleure1.jpg" alt="Arbre emblématique">
            <img src="Image\pirana.jpg" alt="Plante rare">
            <img src="Image\sakura.jpg" alt="Fleurs colorées">
        </div>
    </section>

    <section class="faune">
        <h2>Faune</h2>
        <p>Rencontrez les habitants du parc, des mammifères aux oiseaux majestueux.</p>
        <div class="images">
            <img src="Image\poisson.jpg" alt="Cerf dans le parc">
            <img src="Image\kinglouis.jpg" alt="Aigle en vol">
            <img src="Image\frog.webp" alt="Ours dans son habitat naturel">
        </div>
    </section>

    <section class="activites">
        <h2>Activités et Conservation</h2>
        <p>Participez à des activités de plein air tout en soutenant les efforts de conservation.</p>
        <ul>
            <li>Randonnée</li>
            <li>Camping</li>
            <li>Observation des oiseaux</li>
        </ul>
        <p>Nos efforts de conservation protègent la biodiversité et les écosystèmes locaux.</p>
    </section>

    <footer>
        <p>© 2024 Parc National. Tous droits réservés.</p>
    </footer>

    <script src="script.js"></script>
</body>
</html>
