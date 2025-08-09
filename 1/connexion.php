<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "parc";
    $conn = new mysqli($servername, $username, $password, $dbname, 3306);
    if ($conn->connect_error) {
        die("Erreur de connection". $conn->connect_error);
    }
    
