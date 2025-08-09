<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TABLE</title>
</head>
<body>
    <div class="tab1">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOM</th>
                    <th>PRENOM</th>
                    <th>EMAIL</th>
                </tr>
            </thead>
            <tbody>
                <?php  
                    include "connexion.php";
                    $sql = "SELECT * FROM CLIENT";
                    $result = $conn->query($sql);
                    if(!$result){
                        die("Invalide");
                    }
                    while($row = $result->fetch_assoc()){
                        echo"
                        <tr>
                            <th>$row[id_cli]</th>
                            <td>$row[nom_cli]</td>
                            <td>$row[prenom_cli]</td>
                            <td>$row[email_cli]</td>
                        </tr>
                        ";
                    }

                
                ?>
            </tbody>
        </table>
    </div>

    <div class="tab2">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ID-CLIENT</th>
                    <th>Date du réservation</th>
                    <th>Date de visite</th>
                    <th>Nombre d'adulte</th>
                    <th>Nombre d'enfant</th>
                    <th>ID-hébergement</th>
                    <th>ID-guide</th>
                    <th>ID-activite</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    <div class="tab3">
        <table>
            <thead>
                <tr>
                    <th>ID-agent</th>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Date d'embauche</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    <div class="tab4">
        <table>
            <thead>
                <tr>
                    <th>ID-hébergement</th>
                    <th>Type</th>
                    <th>Capacité</th>
                    <th>Prix nuitée</th>
                    <th>Disponibilité</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    <div class="tab5">
        <table>
            <thead>
                <tr>
                    <th>ID-activité</th>
                    <th>Type</th>
                    <th>Prix</th>
                    <th>Disponibilité</th>
                </tr>
            </thead>
            <tbody>

            </tbody>
        </table>
    </div>

    <div class="tab6">
        <table>
            <thead>
                <tr>
                    <th>ID-guide</th>
                    <th>Nom</th>
                    <th>Prenom</th>
                    <th>Specialité</th>
                    <th>Disponibilité</th>
                </tr>
            </thead>
        </table>
    </div>
</body>
</html>