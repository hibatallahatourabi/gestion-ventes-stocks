<?php
class Administrateur extends Utilisateur {


  public function __construct($nom, $email, $mdp, $telephone = null, $adresse = null)
  {
   parent::__construct($nom, $email, $mdp, $telephone, $adresse);
  }
public function Lister(){
    try{
    $db = "mysql:host=localhost;dbname=dbname=gestion_ventes_stocks;port=3306";
    $conn= new PDO ($db ,"root","");
    $res = $conn->query("SELECT *FROM utilisateur");
      $utilisateurs = [];

            while ($ligne = $res->fetch()) {
                $utilisateurs[] = $ligne;
            }
            return $utilisateurs;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }


}































}