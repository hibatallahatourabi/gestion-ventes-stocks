<?php

class Vente {

    // lister toutes les ventes avec vendeur et client
    public function listerVentes() {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res = $conn->query(
                "SELECT v.*, u1.nom AS vendeur_nom, u2.nom AS client_nom
                 FROM vente v
                 JOIN utilisateur u1 ON v.vendeur_id = u1.id
                 LEFT JOIN utilisateur u2 ON v.client_id = u2.id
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

    // calculer le chiffre d'affaires total
    public function CA() {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $res   = $conn->query("SELECT SUM(montantTotal) AS total FROM vente");
            $ligne = $res->fetch();
            return $ligne['total'] ?? 0;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return 0;
        }
    }

    // recuperer une vente par son id
    public function getVenteById($id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "SELECT v.*, u1.nom AS vendeur_nom, u2.nom AS client_nom
                 FROM vente v
                 JOIN utilisateur u1 ON v.vendeur_id = u1.id
                 LEFT JOIN utilisateur u2 ON v.client_id = u2.id
                 WHERE v.id = ?"
            );
            $requetePrep->bindValue(1, $id, PDO::PARAM_INT);
            $requetePrep->execute();
            return $requetePrep->fetch();

        } catch (PDOException $e) {
            echo $e->getMessage();
            return false;
        }
    }

    // annuler une vente : suppression + restauration du stock
    public function annulerVente($vente_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $conn->beginTransaction();

            // recuperer les lignes avant suppression
            $requetePrep = $conn->prepare(
                "SELECT produit_id, quantite FROM ligne_vente WHERE vente_id = ?"
            );
            $requetePrep->bindValue(1, $vente_id, PDO::PARAM_INT);
            $requetePrep->execute();

            $lignes = [];
            while ($ligne = $requetePrep->fetch()) {
                $lignes[] = $ligne;
            }

            // restaurer le stock pour chaque ligne
            foreach ($lignes as $ligne) {
                $reqStock = $conn->prepare(
                    "UPDATE stock SET quantite = quantite + ? WHERE produit_id = ?"
                );
                $reqStock->bindValue(1, $ligne['quantite'],   PDO::PARAM_INT);
                $reqStock->bindValue(2, $ligne['produit_id'], PDO::PARAM_INT);
                $reqStock->execute();
            }

            // supprimer la vente (les lignes se suppriment par CASCADE)
            $reqDel = $conn->prepare("DELETE FROM vente WHERE id = ?");
            $reqDel->bindValue(1, $vente_id, PDO::PARAM_INT);
            $reqDel->execute();

            $conn->commit();
            return true;

        } catch (PDOException $e) {
            $conn->rollBack();
            echo $e->getMessage();
            return false;
        }
    }
}
