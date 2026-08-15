<?php

require_once __DIR__ . "/Commande.php";
require_once __DIR__ . "/Client.php";
// CREATE TABLE Dette (
//     id SERIAL PRIMARY KEY,
//     dateCreation DATE DEFAULT CURRENT_TIMESTAMP,
//     montantInitial NUMERIC(12, 2) NOT NULL ,
//     statut VARCHAR(20) NOT NULL DEFAULT 'OUVERTE' CHECK (
//         statut IN (
//             'OUVERTE',
//             'PARTIELLE',
//             'SOLDEE'
//         )
//     ),
//     idCommande INT  REFERENCES Commande (id),
//     idClient INT  REFERENCES Client (id)
// );
class Dette
{
    private ?int $id = null;
    private Commande $idCommande;
    private Client $idClient;
    private string $dateCreation;
    private float $montantInitial;
    private string $statut;

    public function __construct(
        Commande $idCommande,
        Client $idClient,
        float $montantInitial,
        string $statut = 'OUVERTE', // Adapté à la valeur par défaut SQL
        ?string $dateCreation = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->idCommande = $idCommande;
        $this->idClient = $idClient;
        $this->montantInitial = $montantInitial;
        $this->setStatut($statut);
        $this->dateCreation = $dateCreation ?? date('Y-m-d');
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getCommande(): Commande
    {
        return $this->idCommande;
    }
    public function setCommande(Commande $commande): void
    {
        $this->idCommande = $commande;
    }

    public function getClient(): Client
    {
        return $this->idClient;
    }
    public function setClient(Client $client): void
    {
        $this->idClient = $client;
    }

    public function getDateCreation(): string
    {
        return $this->dateCreation;
    }
    public function setDateCreation(string $dateCreation): void
    {
        $this->dateCreation = $dateCreation;
    }

    public function getMontantInitial(): float
    {
        return $this->montantInitial;
    }
    public function setMontantInitial(float $montantInitial): void
    {
        $this->montantInitial = $montantInitial;
    }

    public function getStatut(): string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): void
    {
        $statutsValides = ['OUVERTE', 'PARTIELLE', 'SOLDEE'];
        $statutUpper = strtoupper($statut);

        if (in_array($statutUpper, $statutsValides)) {
            $this->statut = $statutUpper;
        } else {
            throw new Exception("Statut invalide. Les valeurs autorisées sont : OUVERTE, PARTIELLE, SOLDEE");
        }
    }
}
