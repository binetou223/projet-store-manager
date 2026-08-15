<?php

require_once __DIR__ . "/Client.php";
require_once __DIR__ . "/Utilisateur.php";
// CREATE TABLE Commande (
//     id SERIAL PRIMARY KEY,
//     dateCreation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
//     montantTotal NUMERIC(12, 2) NOT NULL ,
//     montantVerse NUMERIC(12, 2) NOT NULL ,
//     modeReglement VARCHAR(50) CHECK (
//         modeReglement IN (
//             'ESPECES',
//             'CHEQUE',
//             'VIREMENT',

//             'CREDIT'
//         )
//     ),
//     idUtilisateur INT  REFERENCES Utilisateur (id),
//     idClient INT  REFERENCES Client (id)
// );

class Commande
{
    private ?int $id = null;
    private Client $idClient;
    private Utilisateur $idUtilisateur;
    private string $date_creation;
    private float $montant_total;
    private float $montant_verse;
    private string $mode_reglement;

    public function __construct(
        Client $idClient, 
        Utilisateur $idUtilisateur, 
        float $montant_total, 
        float $montant_verse, 
        string $mode_reglement,
        ?string $date_creation = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->idClient = $idClient;
        $this->idUtilisateur = $idUtilisateur;
        $this->montant_total = $montant_total;
        $this->montant_verse = $montant_verse;
        $this->setModeReglement($mode_reglement);
        $this->date_creation = $date_creation ?? date('Y-m-d H:i:s');
    }


    public function getId(): ?int 
    {
        return $this->id;
    }

    public function setId(int $id): void 
    {
        $this->id = $id;
    }

    public function getClient(): Client 
    {
        return $this->idClient;
    }

    public function setClient(Client $client): void 
    {
        $this->idClient = $client;
    }

    public function getUtilisateur(): Utilisateur 
    {
        return $this->idUtilisateur;
    }

    public function setUtilisateur(Utilisateur $utilisateur): void 
    {
        $this->idUtilisateur = $utilisateur;
    }

    public function getDateCreation(): string 
    {
        return $this->date_creation;
    }

    public function setDateCreation(string $date_creation): void 
    {
        $this->date_creation = $date_creation;
    }

    public function getMontantTotal(): float 
    {
        return $this->montant_total;
    }

    public function setMontantTotal(float $montant_total): void 
    {
        if ($montant_total >= 0) {
            $this->montant_total = $montant_total;
        }
    }

    public function getMontantVerse(): float 
    {
        return $this->montant_verse;
    }

    public function setMontantVerse(float $montant_verse): void 
    {
        if ($montant_verse >= 0 && $montant_verse <= $this->montant_total) {
            $this->montant_verse = $montant_verse;
        }
    }

    public function getModeReglement(): string 
    {
        return $this->mode_reglement;
    }

    public function setModeReglement(string $mode_reglement): void 
    {
        $mode_maj = strtoupper($mode_reglement);
        $modes_autorises = ['ESPECES', 'CHEQUE', 'VIREMENT', 'CREDIT'];
        
        if (!in_array($mode_maj, $modes_autorises)) {
            throw new Exception("Mode de règlement non valide.");
        }
        $this->mode_reglement = $mode_maj;
    }
}
