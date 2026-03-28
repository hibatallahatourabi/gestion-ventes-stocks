<?php 
class Utilisateur {
     protected $id ;
   protected $nom ;
    protected  $email ;
     protected $mdp ;
    protected $telephone ;
    protected $adresse ;
    protected $dateCreation ;

public function __construct($nom ,$email ,$mdp,$telephone=null,$adresse=null){

$this->nom=$nom;
$this->email=$email;
$this->mdp=$mdp;
$this->telephone=$telephone;
$this->adresse=$adresse; }



    public  function getId()   
           { return $this->id; }
    public function getNom()  
           { return $this->nom; }
    public function getEmail() 
          { return $this->email; }
    public function getTelephone() 
      { return $this->telephone; }
    public function getAdresse()  
       { return $this->adresse; }



// pour se connecter :

public static function seConnecter($email ,$mdp ){
try{
    $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
$conn = new PDO($db, "root", "");
$requete = "SELECT * FROM utilisateur WHERE email =?";
$requeteprep = $conn->prepare($requete);

$requeteprep->bindValue(1,$email,PDO::PARAM_STR);
$requeteprep->execute();
 $ligne = $requeteprep->fetch();

            // if ($ligne && password_verify($mdp, $ligne['motDePasse'])) {
            //     return $ligne; 
            // } else {
            //     return false;
            // }
            if ($ligne && $mdp === $ligne['motDePasse']) {
                return $ligne; 
            } else {
                return false;
            }
 } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
}

// pour se deconnecter 

public static function seDeconnecter(){
    session_destroy();
}

// modier le compte 

public function modifierCompte($id){
try{
     $db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
     $comm = new PDO($db,"root","");

     $requete= "UPDATE utilisateur SET nom =?,email=? , telephone=?,adresse=? WHERE id =?";
     $requeteprep =$comm->prepare($requete);

     $requeteprep->bindValue(1,$this->nom,PDO::PARAM_STR);
     $requeteprep->bindValue(2,$this->email,PDO::PARAM_STR);
     $requeteprep->bindValue(3,$this->telephone,PDO::PARAM_STR);
     $requeteprep->bindValue(4,$this->adresse,PDO::PARAM_STR);
     $requeteprep->bindValue(5,$id,PDO::PARAM_INT);

     return $requeteprep->execute();
}catch (PDOException $e){
  echo  $e->getMessage();
  return false; 

}

}

}

























































