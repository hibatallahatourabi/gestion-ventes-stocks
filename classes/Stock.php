<?php

class Stock {

    // lister tout le stock avec nom du produit
    public function listerStock() {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res = $conn->query(
                "SELECT s.*, p.nom AS produit_nom, p.prix
                 FROM stock s
                 JOIN produit p ON s.produit_id = p.id
                 ORDER BY p.nom"
            );

            $stocks = [];
            while ($ligne = $res->fetch()) {
                $stocks[] = $ligne;
            }
            return $stocks;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }

    // modifier quantite et seuil alerte
    public function modifierStock($produit_id, $quantite, $seuilAlerte) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "UPDATE stock SET quantite = ?, seuilAlerte = ? WHERE produit_id = ?"
            );
            $requetePrep->bindValue(1, $quantite,     PDO::PARAM_INT);
            $requetePrep->bindValue(2, $seuilAlerte,  PDO::PARAM_INT);
            $requetePrep->bindValue(3, $produit_id,   PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // initialiser le stock d'un nouveau produit
    public function initialiserStock($produit_id, $quantite = 0, $seuilAlerte = 5) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "INSERT INTO stock (produit_id, quantite, seuilAlerte) VALUES (?, ?, ?)"
            );
            $requetePrep->bindValue(1, $produit_id,  PDO::PARAM_INT);
            $requetePrep->bindValue(2, $quantite,    PDO::PARAM_INT);
            $requetePrep->bindValue(3, $seuilAlerte, PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // lister les produits sous le seuil d'alerte
    public function listerAlertes() {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res = $conn->query(
                "SELECT s.*, p.nom AS produit_nom
                 FROM stock s
                 JOIN produit p ON s.produit_id = p.id
                 WHERE s.quantite <= s.seuilAlerte
                 ORDER BY s.quantite ASC"
            );

            $alertes = [];
            while ($ligne = $res->fetch()) {
                $alertes[] = $ligne;
            }
            return $alertes;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }

    // verifier si le stock d'un produit est sous le seuil
    public function verifierNiveau($produit_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "SELECT quantite, seuilAlerte FROM stock WHERE produit_id = ?"
            );
            $requetePrep->bindValue(1, $produit_id, PDO::PARAM_INT);
            $requetePrep->execute();

            $ligne = $requetePrep->fetch();
            if ($ligne) {
                return $ligne['quantite'] <= $ligne['seuilAlerte'];
            }
            return false;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
}
