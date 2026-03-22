<?php

class Categorie {

    // lister toutes les categories
    public function listerCategories() {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res = $conn->query("SELECT * FROM categorie ORDER BY nom");

            $categories = [];
            while ($ligne = $res->fetch()) {
                $categories[] = $ligne;
            }
            return $categories;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }

    // ajouter une categorie
    public function ajouterCategorie($nom, $description = '') {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "INSERT INTO categorie (nom, description) VALUES (?, ?)"
            );
            $requetePrep->bindValue(1, $nom,         PDO::PARAM_STR);
            $requetePrep->bindValue(2, $description, PDO::PARAM_STR);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // modifier une categorie
    public function modifierCategorie($id, $nom, $description = '') {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "UPDATE categorie SET nom = ?, description = ? WHERE id = ?"
            );
            $requetePrep->bindValue(1, $nom,         PDO::PARAM_STR);
            $requetePrep->bindValue(2, $description, PDO::PARAM_STR);
            $requetePrep->bindValue(3, $id,          PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // supprimer une categorie
    public function supprimerCategorie($id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare("DELETE FROM categorie WHERE id = ?");
            $requetePrep->bindValue(1, $id, PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // recuperer une categorie par son id
    public function getCategorieById($id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare("SELECT * FROM categorie WHERE id = ?");
            $requetePrep->bindValue(1, $id, PDO::PARAM_INT);
            $requetePrep->execute();
            return $requetePrep->fetch();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }
}
