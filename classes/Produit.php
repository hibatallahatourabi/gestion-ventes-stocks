<?php

class Produit {

    // lister tous les produits avec categorie et fournisseur
    public function listerProduits() {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res = $conn->query(
                "SELECT p.*, c.nom AS categorie_nom, u.nom AS fournisseur_nom
                 FROM produit p
                 JOIN categorie   c ON p.categorie_id   = c.id
                 JOIN utilisateur u ON p.fournisseur_id = u.id
                 ORDER BY p.nom"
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

    // ajouter un produit
    public function ajouterProduit($nom, $description, $prix, $image, $fournisseur_id, $categorie_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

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
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // modifier un produit
    public function modifierProduit($id, $nom, $description, $prix, $image, $categorie_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "UPDATE produit
                 SET nom = ?, description = ?, prix = ?, image = ?, categorie_id = ?
                 WHERE id = ?"
            );
            $requetePrep->bindValue(1, $nom,          PDO::PARAM_STR);
            $requetePrep->bindValue(2, $description,  PDO::PARAM_STR);
            $requetePrep->bindValue(3, $prix,         PDO::PARAM_STR);
            $requetePrep->bindValue(4, $image,        PDO::PARAM_STR);
            $requetePrep->bindValue(5, $categorie_id, PDO::PARAM_INT);
            $requetePrep->bindValue(6, $id,           PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // supprimer un produit
    public function supprimerProduit($id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare("DELETE FROM produit WHERE id = ?");
            $requetePrep->bindValue(1, $id, PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // recuperer un produit par son id
    public function getProduitById($id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "SELECT p.*, c.nom AS categorie_nom, u.nom AS fournisseur_nom
                 FROM produit p
                 JOIN categorie   c ON p.categorie_id   = c.id
                 JOIN utilisateur u ON p.fournisseur_id = u.id
                 WHERE p.id = ?"
            );
            $requetePrep->bindValue(1, $id, PDO::PARAM_INT);
            $requetePrep->execute();
            return $requetePrep->fetch();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
}
