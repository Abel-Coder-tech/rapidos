<?php
$host = "localhost";
$username = "root";
$dbname = "rapidos";
$password = "";


$connexion = mysqli_connect(hostname: $host, username: $username, database: $dbname, password: $password);


if(!$connexion){
    die( "Connexion échouée" .mysqli_connect_errno());
}
?>