<?php

require_once 'Utilisateur.php';

class Client extends Utilisateur {

    public function __construct($nom, $email, $mdp, $telephone = null, $adresse = null) {
        parent::__construct($nom, $email, $mdp, $telephone, $adresse);
    }

    // consulter l'historique des achats du client
    public function consulterHistorique($client_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "SELECT v.*, u.nom AS vendeur_nom
                 FROM vente v
                 JOIN utilisateur u ON v.vendeur_id = u.id
                 WHERE v.client_id = ?
                 ORDER BY v.dateVente DESC"
            );
            $requetePrep->bindValue(1, $client_id, PDO::PARAM_INT);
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

    // detail des produits achetes dans une vente
    public function detailAchat($vente_id) {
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

    // calculer le total depense par le client
    public function totalDepense($client_id) {
        try {
            $db   = "mysql:host=localhost;dbname=gestion_ventes_stocks;port=3306";
            $conn = new PDO($db, "root", "");

            $requetePrep = $conn->prepare(
                "SELECT SUM(montantTotal) AS total FROM vente WHERE client_id = ?"
            );
            $requetePrep->bindValue(1, $client_id, PDO::PARAM_INT);
            $requetePrep->execute();

            $ligne = $requetePrep->fetch();
            return $ligne['total'] ?? 0;

        } catch (PDOException $e) {
            echo $e->getMessage();
            return 0;
        }
    }
}
