<?php

class LigneVente {

    // lister les lignes d'une vente
    public function listerLignes($vente_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "SELECT lv.*, p.nom AS produit_nom, p.prix AS prix_unitaire
                 FROM ligne_vente lv
                 JOIN produit p ON lv.produit_id = p.id
                 WHERE lv.vente_id = ?"
            );
            $requetePrep->bindValue(1, $vente_id, PDO::PARAM_INT);
            $requetePrep->execute();

            $lignes = [];
            while ($ligne = $requetePrep->fetch()) {
                $lignes[] = $ligne;
            }
            return $lignes;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return [];
        }
    }

    // ajouter une ligne de vente
    public function ajouterLigne($vente_id, $produit_id, $quantite, $sousTotal) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "INSERT INTO ligne_vente (vente_id, produit_id, quantite, sousTotal)
                 VALUES (?, ?, ?, ?)"
            );
            $requetePrep->bindValue(1, $vente_id,   PDO::PARAM_INT);
            $requetePrep->bindValue(2, $produit_id, PDO::PARAM_INT);
            $requetePrep->bindValue(3, $quantite,   PDO::PARAM_INT);
            $requetePrep->bindValue(4, $sousTotal,  PDO::PARAM_STR);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // supprimer une ligne
    public function supprimerLigne($id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare("DELETE FROM ligne_vente WHERE id = ?");
            $requetePrep->bindValue(1, $id, PDO::PARAM_INT);
            return $requetePrep->execute();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // calculer le sous total d'une ligne
    public function calculerSousTotal($prix, $quantite) {
        return $prix * $quantite;
    }
}
