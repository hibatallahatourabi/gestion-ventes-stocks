<?php

require_once 'Utilisateur.php';

class Fournisseur extends Utilisateur {

    public function __construct($nom, $email, $mdp, $telephone = null, $adresse = null) {
        parent::__construct($nom, $email, $mdp, $telephone, $adresse);
    }

    // consulter ses propres produits
    public function consulterProduits($fournisseur_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "SELECT p.*, c.nom AS categorie_nom, s.quantite, s.seuilAlerte
                 FROM produit p
                 JOIN categorie c ON p.categorie_id = c.id
                 JOIN stock     s ON s.produit_id   = p.id
                 WHERE p.fournisseur_id = ?
                 ORDER BY p.nom"
            );
            $requetePrep->bindValue(1, $fournisseur_id, PDO::PARAM_INT);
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

    // fournir un produit : ajouter produit + initialiser stock (transaction)
    public function fournirProduit($nom, $description, $prix, $image, $fournisseur_id, $categorie_id, $quantite = 0, $seuilAlerte = 5) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $conn->beginTransaction();

            // inserer le produit
            $requetePrep = $conn->prepare(
                "INSERT INTO produit (nom, description, prix, image, fournisseur_id, categorie_id)
                 VALUES (?, ?, ?, ?, ?, ?)"
            );
            $requetePrep->bindValue(1, $nom,            PDO::PARAM_STR);
            $requetePrep->bindValue(2, $description,    PDO::PARAM_STR);
            $requetePrep->bindValue(3, $prix,           PDO::PARAM_STR);
            $requetePrep->bindValue(4, $image,          PDO::PARAM_STR);
            $requetePrep->bindValue(5, $fournisseur_id, PDO::PARAM_INT);
            $requetePrep->bindValue(6, $categorie_id,   PDO::PARAM_INT);
            $requetePrep->execute();

            $produit_id = $conn->lastInsertId();

            // initialiser le stock du nouveau produit
            $reqStock = $conn->prepare(
                "INSERT INTO stock (produit_id, quantite, seuilAlerte) VALUES (?, ?, ?)"
            );
            $reqStock->bindValue(1, $produit_id,   PDO::PARAM_INT);
            $reqStock->bindValue(2, $quantite,     PDO::PARAM_INT);
            $reqStock->bindValue(3, $seuilAlerte,  PDO::PARAM_INT);
            $reqStock->execute();

            $conn->commit();
            return true;

        } catch (PDOException $e) {
            $conn->rollBack();
            echo $e->getMessage();
            return false;
        }
    }

    // reapprovisionner le stock d'un produit existant
    public function reapprovisionner($produit_id, $quantiteAjoutee) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "UPDATE stock SET quantite = quantite + ? WHERE produit_id = ?"
            );
            $requetePrep->bindValue(1, $quantiteAjoutee, PDO::PARAM_INT);
            $requetePrep->bindValue(2, $produit_id,      PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // consulter le stock de ses produits avec alertes
    public function consulterStock($fournisseur_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "SELECT p.nom AS produit_nom, s.quantite, s.seuilAlerte
                 FROM stock s
                 JOIN produit p ON s.produit_id = p.id
                 WHERE p.fournisseur_id = ?
                 ORDER BY s.quantite ASC"
            );
            $requetePrep->bindValue(1, $fournisseur_id, PDO::PARAM_INT);
            $requetePrep->execute();

            $stocks = [];
            while ($ligne = $requetePrep->fetch()) {
                $stocks[] = $ligne;
            }
            return $stocks;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }
}
