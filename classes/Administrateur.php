<?php

require_once 'Utilisateur.php';
class Administrateur extends Utilisateur {


  public function __construct($nom, $email, $mdp, $telephone = null, $adresse = null)
  {
   parent::__construct($nom, $email, $mdp, $telephone, $adresse);
  }
  // pour lister les suers
public function Listeruser(){
    try{
    $db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
    $conn= new PDO ($db ,"root","");
    $res = $conn->query("SELECT * FROM utilisateur");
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

// gerer les us
public function ajouteruser($nom, $email, $mdp, $role, $telephone = null, $adresse = null){
try{
$db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
$conn =new PDO($db,"root","");
$requete="INSERT INTO utilisateur (nom, email, motDePasse, role, telephone, adresse) VALUES (?, ?, ?, ?, ?, ?)";

$requeteprep = $conn->prepare($requete);
$requeteprep->bindValue(1,$nom, PDO::PARAM_STR);
$requeteprep->bindValue(2,$email, PDO::PARAM_STR);
$requeteprep->bindValue(3,password_hash($mdp,PASSWORD_DEFAULT), PDO::PARAM_STR);
$requeteprep->bindValue(4,$role, PDO::PARAM_STR);
$requeteprep->bindValue(5,$telephone, PDO::PARAM_STR);
$requeteprep->bindValue(6,$adresse, PDO::PARAM_STR);



return $requeteprep->execute();



}catch(PDOException $e){
    echo $e->getMessage();
    return false;

}

}
//suprimer usre
public function suprimeruser($id){
try{
$db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
$conn = new PDO($db,"root", "");
$requetePrep = $conn->prepare("DELETE FROM utilisateur WHERE id = ?");
$requetePrep->bindValue(1,$id,PDO::PARAM_INT);
return $requetePrep->execute();


}catch(PDOException $e){
    echo $e->getMessage();
    return false;
}
}
// fct gere les produits 
public function listerprod(){
 try{
    $db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
$conn = new PDO($db, "root", "");
$res  = $conn->query("SELECT p.*, c.nom AS categorie_name, u.nom AS fournisseur_name 
        FROM produit p JOIN categorie c
        ON p.categorie_id = c.id 
        JOIN utilisateur u
        ON p.fournisseur_id = u.id
        ");
       $produits = [];
 while ($ligne = $res->fetch()) {
                $produits[] = $ligne;
            }
            return $produits;

 }catch(PDOException $e){
    echo $e->getMessage();
    return [];

 }

}
//sup prodcut
  public function supprimerProduit($id) {
        try {
            $db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare("DELETE FROM produit WHERE id = ?");
            $requetePrep->bindValue(1, $id, PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
// gere le stock 
public function listerstock(){
try{
  $db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
  $conn = new PDO($db, "root", "");

  $res= $conn->query(
    "SELECT s.* ,p.nom AS product_name 
    FROM stock s
    JOIN produit p
    ON s.produit_id = p.id 
    
    "
  );
    $stocks = [];
    while ($ligne= $res->fetch()){
        $stocks[]=$ligne;
    }
    return $stocks;


}catch(PDOException $e){
    echo $e->getMessage();
    return [];
}

}

  // Modifier qtit et seuil alerte de stock
  public function modifierStock($produit_id, $quantite, $seuilAlerte) {
        try {
            $db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requete= "UPDATE stock SET quantite = ?, seuilAlerte = ? WHERE produit_id = ?";
            $requetePrep = $conn->prepare($requete);
            $requetePrep->bindValue(1, $quantite,    PDO::PARAM_INT);
            $requetePrep->bindValue(2, $seuilAlerte, PDO::PARAM_INT);
            $requetePrep->bindValue(3, $produit_id,  PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
    // gere vente 
  public function listerVentes() {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res    = $conn->query(
                "SELECT v.*, u.nom AS vendeur_nom 
                 FROM vente v 
                 JOIN utilisateur u ON v.vendeur_id = u.id 
                 ORDER BY v.dateVente DESC"
            );
            $ventes = [];
            while ($ligne = $res->fetch()) {
                $ventes[] = $ligne;
            }
            return $ventes;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }
    // calcul de CA 
    public function CA(){
        try {
            $db= "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res = $conn->query("SELECT SUM(montantTotal) AS total FROM vente");
            $ligne = $res->fetch();
            return $ligne['total'] ?? 0;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return 0;
        }  
    }
}



































