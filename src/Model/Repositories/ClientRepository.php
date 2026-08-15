<?php
require_once dirname(dirname(__DIR__)) . "/core/Database.php";
require_once dirname(dirname(__DIR__))."/Model/Entity/Client.php";
class ClientRepository
{
    public function getClientById(int $id): ?Client
    {
        $sql = "SELECT *FROM Client WHERE id =:id";
        $db = Database::select($sql, ['id' => $id]);
        if (!empty($db)) {
            $client = new Client($db['prenom'], $db['nom'], $db['telephone'], $db['email'], $db['limite_credit'], $id);
            return $client;
        }

        return null;
    }

    public function getAllClient(): array
    {
        $sql = "SELECT * FROM Client";
        $dbb = Database::select($sql, [], false);

        $clients = [];
        foreach ($dbb as $db) {
            $clients[] = new Client(
                $db['prenom'],
                $db['nom'],
                $db['telephone'],
                $db['email'],
                (float) $db['limite_credit'],
                $db['id']
            );
        }
        return $clients;
    }

    public  function saveClient(Client $client)
    {
        $sql = "INSERT INTO Client (nom, prenom, telephone, email, limiteCredit) 
            VALUES (:nom, :prenom, :telephone, :email, :limiteCredit)";
            $db=Database::modify($sql,[

             'prenom' => $client->getPrenom(),
                    'nom' => $client->getNom(),
                    'telephone' => $client->getTelephone(),
                    'email' => $client->getEmail(),
                    'limite_credit' => $client->getLimiteCredit()

            ]);
    }
}
