<?php
require_once dirname(dirname(__DIR__)) . "/core/Database.php";
require_once dirname(dirname(__DIR__))."/Model/Entity/Fournisseur.php";
class FournisseurRepository
{
   public static function getFournisseurById(int $id): ?Fournisseur
    {
        $sql = "SELECT *FROM Fournisseur WHERE id=:id";
        $db = Database::select($sql, ["id" => $id]);
        if (!empty($db)) {
            $fournisseur = new Fournisseur($db['nom'], $db['telephone'], $db['adresse'], $db['email'], $id);
            return $fournisseur;
        }
        return null;
    }


    public function getAllFournisseur(): array
    {
        $sql = "SELECT * FROM Fournisseur";
        $dbb = Database::select($sql, [], false);

        $fournisseur = [];
        foreach ($dbb as $db) {
            $fournisseur[] = new Fournisseur(
                $db['nom'],
                $db['telephone'],
                $db['adresse'],
                $db['email'],
                $db['id']
            );
        }
        return $fournisseur;
    }

    public  function saveFournisseur(Fournisseur $fournisseur)
    {
        $sql = "INSERT INTO Fournisseur (nom,telephone,adresse,email)

            VALUES (:nom,:telephone,:adresse,:email)";
            $db=Database::modify($sql,[

                'nom' => $fournisseur->getNom(),
                    'telephone' => $fournisseur->getTelephone(),
                    'adresse' => $fournisseur->getAdresse(),
                    'email' => $fournisseur->getEmail()
            ]);
    }
}
