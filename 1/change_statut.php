<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Statut</title>
</head>
<body>
    <?php

include "connexion.php";

$maj = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_res = $_POST['id_res'];  
    $statut_res = $_POST['statut_res']; 

   
    $sql = "UPDATE reservation SET statut_res = ? WHERE id_res = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $statut_res, $id_res); 
    $stmt->execute();


    if ($stmt->affected_rows > 0) {
       $maj = "Statut mis à jour avec succès.";
    } else {
        $maj = "Erreur lors de la mise à jour du statut.";
    }

    $stmt->close();
    $conn->close();
}
header("Location: Employe.php"); 

?>
    </body>
</html>