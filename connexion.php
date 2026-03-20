<?php

try {
    $db= "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
    $username = "root";
    $password="";
    $conn = new PDO($db,$username,$password);
    echo "Connexion réussie !";

}catch(PDOException $e){
    echo $e->getMessage();
    $conn=null;
}
?>