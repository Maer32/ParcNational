<?php
session_start();
include "connexion.php";
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit2'])) {
    
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $email = trim($_POST['email']);
    $num = trim($_POST['num']);
    $mdp = trim($_POST['mdp']);
    
    if ($conn->connect_error) {
        die("Échec de la connexion : " . $conn->connect_error);
    }

    $sql_check = "SELECT email_cli FROM client WHERE email_cli = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
      $message = "Email déjà utilisé!";
    } else {
        $mdp_hache = password_hash($mdp, PASSWORD_DEFAULT);
        $date_inscription = date('Y-m-d H:i:s');
        $sql_insert = "INSERT INTO client (nom_cli, prenom_cli, email_cli, 
                                            num_cli, mdp_cli, dateinscrit_cli) 
                       VALUES (?, ?, ?, ?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("ssssss", $nom, $prenom,
                                 $email, $num, $mdp_hache, $date_inscription);

        if ($stmt_insert->execute()) {
            $_SESSION['success_message'] = 'Inscription réussie! Vous pouvez 
                                            maintenant vous connecter.';
            header("Location: seconnecter.php");
        } else {
            echo "Erreur : " . $stmt_insert->error;
        }
        $stmt_insert->close();
    }
    $stmt_check->close();
    $conn->close();
}
?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <link rel="stylesheet" href="co.css">
    <script src="jQ/jquery-3.7.1.js"></script>
</head>
<body>
     
   
    <div class="co1"><img src="Image/parc2.jpg" alt=""></div>
    <div class="co2">
        <div class="co21">
            <h1>S'inscrire</h1>
            
            <form action="" method="post">
                <div class="i111">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="i111">
                    <label for="prenom">Prenom</label>
                    <input type="text" name="prenom" required>
                </div>
                <div class="i111">
                    <label for="email">Email</label>
                    <input type="email" name="email" required>
                    <span style="color: red"><?php echo $message ?></span>
                </div>
                <div class="i111">
                    <label for="num">Numéro de téléphone</label>
                    <input type="text" name="num" required>
                </div>
                <div class="i111">
                    <label for="mdp">Mot de passe</label>
                    <input type="password" name="mdp" required>
                </div>
                <div class="i112">
                    <input type="submit" name="submit2" value="S'inscrire">
                    <div class="i1121">
                        <p>Déjà inscrit?   </p><a href="seconnecter.php"><span id="connexion2" style="color:  rgb(0, 193, 0);">Se connecter</span></a>
                    </div>
                </div>

            </form>


        </div>
        <div id="retour" class="cox">
        <a href="../index.php">            
                <svg id="svg3" xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24"><path d="m16.192 6.344-4.243 4.242-4.242-4.242-1.414 1.414L10.535 12l-4.242 4.242 1.414 1.414 4.242-4.242 4.243 4.242 1.414-1.414L13.364 12l4.242-4.242z"/></svg>
            </a>        </div>
        <div class="co22">
            

            <h2>Bienvenue !</h2>
            <p>Inscrivez-vous dès maintenant pour découvrir la beauté de notre parc national ! Profitez d'un accès rapide aux informations, réservez vos visites à l'avance, et bénéficiez d'offres exclusives. Créez votre compte et commencez votre aventure dès aujourd'hui !</p>

        </div>
    </div>
   




    <script src="1/script.js"></script>
</body>
</html>