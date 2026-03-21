<?php
require_once 'Utilisateur.php';

class Vendeur extends Utilisateur {

    public function __construct($nom, $email, $mdp, $telephone = null, $adresse = null) {
        parent::__construct($nom, $email, $mdp, $telephone, $adresse);
    }

    // rechercherProduits() soit nom , soit categorie 
    public function rechercherProduits($terme) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");
            $requete = "SELECT p.*, c.nom AS categorie_nom 
                        FROM produit p 
                        JOIN categorie c ON p.categorie_id = c.id
                        WHERE p.nom LIKE ? OR c.nom LIKE ?";

            $requetePrep = $conn->prepare($requete);
            $like = "%" . $terme . "%";
            $requetePrep->bindValue(1, $like, PDO::PARAM_STR);
            $requetePrep->bindValue(2, $like, PDO::PARAM_STR);
            $requetePrep->execute();

            $produits = [];
            while ($ligne = $requetePrep->fetch()) {
                $produits[] = $ligne;
            }
            return $produits;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }

    // enregistrerVente() : la vente + lignes + decremente stock
    public function enregistrerVente($vendeur_id, $client_id, $panier) {
        try {
            $db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            // TRANSACTION : soit tout reussit, soit tout echouee2
            $conn->beginTransaction();

            // inserer la vente
            $requete     = "INSERT INTO vente (vendeur_id, client_id, dateVente, montantTotal) 
                            VALUES (?, ?, CURDATE(), 0)";
            $requetePrep = $conn->prepare($requete);
            $requetePrep->bindValue(1, $vendeur_id, PDO::PARAM_INT);
            $requetePrep->bindValue(2, $client_id,  PDO::PARAM_INT);
            $requetePrep->execute();

            // recuperer l'id de la vente inserer
            $vente_id = $conn->lastInsertId();

            //inserer chaque ligne du panier
            $total = 0;

            foreach ($panier as $item) {
                // calc le sous total de chaque ligne
                $sousTotal = $item['prix'] * $item['quantite'];
                $total    += $sousTotal;

                // insere la ligne de vente
                $req     = "INSERT INTO ligne_vente (vente_id, produit_id, quantite, sousTotal) 
                            VALUES (?, ?, ?, ?)";
                $reqPrep = $conn->prepare($req);
                $reqPrep->bindValue(1, $vente_id,           PDO::PARAM_INT);
                $reqPrep->bindValue(2, $item['produit_id'], PDO::PARAM_INT);
                $reqPrep->bindValue(3, $item['quantite'],   PDO::PARAM_INT);
                $reqPrep->bindValue(4, $sousTotal,          PDO::PARAM_STR);
                $reqPrep->execute();

                //decrementer le stock
                $reqStock = "UPDATE stock SET quantite = quantite - ? 
                             WHERE produit_id = ?";
                $reqStockPrep = $conn->prepare($reqStock);
                $reqStockPrep->bindValue(1, $item['quantite'],   PDO::PARAM_INT);
                $reqStockPrep->bindValue(2, $item['produit_id'], PDO::PARAM_INT);
                $reqStockPrep->execute();
            }

            // mettre a jour le montant total
            $reqTotal = "UPDATE vente SET montantTotal = ? WHERE id = ?";
            $reqTotalPrep = $conn->prepare($reqTotal);
            $reqTotalPrep->bindValue(1, $total,    PDO::PARAM_STR);
            $reqTotalPrep->bindValue(2, $vente_id, PDO::PARAM_INT);
            $reqTotalPrep->execute();

            // tout a reussi , on confirme la transaction
            $conn->commit();
            return true;

        } catch (PDOException $e) {
            // une erreur , on annule tout
            $conn->rollBack();
            echo $e->getMessage();
            return false;
        }
    }


    // listerProduits()
    // Pour afficher le catalogue dans la caisse
    public function listerProduits() {
        try {
            $db  = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res     = $conn->query(
                "SELECT p.*, c.nom AS categorie_nom, s.quantite 
                 FROM produit p 
                 JOIN categorie c ON p.categorie_id = c.id
                 JOIN stock s ON p.id = s.produit_id"
            );
            $produits = [];
            while ($ligne = $res->fetch()) {
                $produits[] = $ligne;
            }
            return $produits;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }
    // historique des ventes du vendeur
    public function listerMesVentes($vendeur_id) {
        try {
            $db = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requete     = "SELECT v.*, u.nom AS client_nom 
                            FROM vente v 
                            LEFT JOIN utilisateur u ON v.client_id = u.id
                            WHERE v.vendeur_id = ?
                            ORDER BY v.dateVente DESC";
            $requetePrep = $conn->prepare($requete);
            $requetePrep->bindValue(1, $vendeur_id, PDO::PARAM_INT);
            $requetePrep->execute();

            $ventes = [];
            while ($ligne = $requetePrep->fetch()) {
                $ventes[] = $ligne;
            }
            return $ventes;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }
}
?>