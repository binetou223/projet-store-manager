<?php
require_once dirname(dirname(__DIR__)) . "/core/Database.php";
require_once dirname(dirname(__DIR__)) . "/Model/Entity/Produit.php";
class ProduitRepository
{
     public static function findById(int $id): ?Produit
    {
        $sql = "SELECT * from Produit WHERE id=:id";
        $db = Database::select($sql, ["id" => $id]);
        if (!empty($db)) {
            $produit = new Produit($db['libelle'], $db['prixVente'], $db['quantiteStock'], $id);
            return $produit;
        }
        return null;
    }



    public function getAllProduit(): array
    {
        $sql = "SELECT * FROM Produit";
        $dbb = Database::select($sql, [], false);
        $produit = [];
        foreach ($dbb as $db) {
            $produits[] = new Produit($db['libelle'],$db['prixVente'], $db['quantiteStock'], $db['id']);        }
        return $produit;
    }

    public  function saveProduit(Produit $produit)
    {
        $sql = "INSERT INTO Fournisseur (nom,telephone,adresse,email)

            VALUES (:nom,:telephone,:adresse,:email)";
        $db = Database::modify($sql, [
            ' nom' => $produit->getLibelle(),
            'prix_vente' => $produit->getPrixVente(),
            'quantite_stock' => $produit->getQuantiteStock()

        ]);
    }
}
