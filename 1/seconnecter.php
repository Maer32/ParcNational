<?php
session_start();
include "connexion.php";

$message_erreur = ''; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $mdp = isset($_POST['mdp']) ? $_POST['mdp'] : '';

    if (!empty($email) && !empty($mdp)) {
        $sql_agent = "SELECT id_age, mdp_age, nom_age, prenom_age, role FROM 
                        agent WHERE email_age = ?";
        $stmt_agent = $conn->prepare($sql_agent);
        $stmt_agent->bind_param("s", $email);
        $stmt_agent->execute();
        $result_agent = $stmt_agent->get_result();

        if ($result_agent->num_rows > 0) {
            $row_agent = $result_agent->fetch_assoc();

            if (password_verify($mdp, $row_agent['mdp_age'])) {             
                    $_SESSION['prenom_age'] = $row_agent['prenom_age'];
                    $_SESSION['role'] = $row_agent['role'];

                if ($row_agent['role'] === 'admin') {
                    header("Location: Admin.php");
                } else if ($row_agent['role'] === 'employe') {
                    header("Location: Employe.php");
                }
                exit(); 
            } else {
                $message_erreur = "Mot de passe incorrect.";
            }
        } else {
            $sql_client = "SELECT id_cli, mdp_cli, nom_cli, prenom_cli FROM 
                            client WHERE email_cli = ?";
            $stmt_client = $conn->prepare($sql_client);
            $stmt_client->bind_param("s", $email);
            $stmt_client->execute();
            $result_client = $stmt_client->get_result();

            if ($result_client->num_rows > 0) {
                $row_client = $result_client->fetch_assoc();

                if (password_verify($mdp, $row_client['mdp_cli'])) {
                    $_SESSION['id_client'] = $row_client['id_cli'];
                    $_SESSION['nom_client'] = $row_client['nom_cli'];
                    $_SESSION['prenom_client'] = $row_client['prenom_cli'];
                    header("Location: utilisateur.php");
                    exit(); 
                } else {
                    $message_erreur = "Mot de passe incorrect.";
                }
            } else {
                $message_erreur = "Utilisateur non trouvé.";
            }
            $stmt_client->close();
        }
        $stmt_agent->close();   
    } else {
        $message_erreur = "Veuillez remplir tous les champs.";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="co.css">
    <script src="jQ/jquery-3.7.1.js"></script>
    <script src="jQ/sweetalert2.all.min.js"></script>

        
</head>
<body>
    <?php

  
        $successMessage = isset($_SESSION['success_message']) ? $_SESSION['success_message'] : null;
        unset($_SESSION['success_message']); 
    ?>
    <script>
        $(document).ready(function() {
            var successMessage = <?php echo json_encode($successMessage); ?>;
            
            if (successMessage) {
              
                Swal.fire({
                    title: 'Succès!',
                    text: successMessage,
                    icon: 'success',
                    confirmButtonText: 'OK'
                });
            }
        });
        console.log(navigator.userAgent);

    </script>


    <div class="co1"><img src="Image/parc2.jpg" alt=""></div>
    <div class="co2">
        <div class="co21">
            <h1>Se connecter</h1>
            
            <form action="" method="post">
               
                <div class="i111">
                    <label for="email">Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="i111">
                    <label for="mdp">Mot de passe</label>
                    <input type="password" name="mdp" required>
                    <?php if (!empty($message_erreur)): ?>
                        <p style="color: red;"><?php echo $message_erreur; ?></p>
                    <?php endif; ?> 
                   
                </div>
                

                <div class="i112">
                    <input type="submit" name="submit1" value="Se connecter">
                    
                    <div class="i1121">
                        <p>Pas encore inscrit?   </p><a href="sinscrire.php"><span id="inscription2" style="color:  rgb(0, 193, 0);">S'inscrire</span></a>
                    </div>
                </div>

            </form>

        </div>
        <div id="retour" class="cox">
            <a href="../index.php">            
                <svg id="svg3" xmlns="http://www.w3.org/2000/svg" width="45" height="45" viewBox="0 0 24 24"><path d="m16.192 6.344-4.243 4.242-4.242-4.242-1.414 1.414L10.535 12l-4.242 4.242 1.414 1.414 4.242-4.242 4.243 4.242 1.414-1.414L13.364 12l4.242-4.242z"/></svg>
            </a>
        </div>
        <div class="co22">
            

            <h2>Bienvenue !</h2>
            <p>Connectez-vous pour accéder à votre compte et découvrir toutes les fonctionnalités de notre parc national. Réservez vos visites, trouvez un guide, et planifiez votre séjour en toute simplicité.</p>

        </div>
    </div>
   




    <script src="1/script.js"></script>
</body>
</html>