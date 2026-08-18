<?php

require_once __DIR__ . "/Approvisionnement.php";
require_once __DIR__ . "/Produit.php";
// CREATE TABLE LigneApprovisionnement (
//     id SERIAL PRIMARY KEY,
//     quantiteCommandee INT NOT NULL ,
//     quantiteRecue INT NOT NULL ,
//     coutUnitaire NUMERIC(12, 2) NOT NULL ,
//     idApprovisionnement INT NOT NULL REFERENCES Approvisionnement (id) ,
//     idProduit INT REFERENCES Produit (id)
// );
class LigneApprovisionnement
{
    private ?int $id = null;
    private int $quantiteCommandee;
    private int $quantiteRecue;
    private float $coutUnitaire;
    private Approvisionnement $Approvisionnement;
    private Produit $Produit;

    public function __construct(
        Approvisionnement $Approvisionnement,
        Produit $Produit,
        int $quantiteCommandee,
        float $coutUnitaire,
        int $quantiteRecue = 0,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->Approvisionnement = $Approvisionnement;
        $this->Produit = $Produit;
        $this->setQuantiteCommandee($quantiteCommandee);
        $this->setQuantiteRecue($quantiteRecue);
        $this->setCoutUnitaire($coutUnitaire);
    }


    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getApprovisionnement(): Approvisionnement
    {
        return $this->Approvisionnement;
    }
    public function setApprovisionnement(Approvisionnement $approvisionnement): void
    {
        $this->Approvisionnement = $approvisionnement;
    }

    public function getProduit(): Produit
    {
        return $this->Produit;
    }
    public function setProduit(Produit $produit): void
    {
        $this->Produit = $produit;
    }

    public function getQuantiteCommandee(): int
    {
        return $this->quantiteCommandee;
    }

    public function setQuantiteCommandee(int $quantiteCommandee): void
    {
        if ($quantiteCommandee <= 0) {
            throw new Exception("La quantité commandée doit être strictement supérieure à zéro.");
        }
        $this->quantiteCommandee = $quantiteCommandee;
    }

    public function getQuantiteRecue(): int
    {
        return $this->quantiteRecue;
    }

    public function setQuantiteRecue(int $quantiteRecue): void
    {
        if ($quantiteRecue < 0) {
            throw new Exception("La quantité reçue ne peut pas être négative.");
        }
        if ($quantiteRecue > $this->quantiteCommandee) {
            throw new Exception("La quantité reçue ne peut pas dépasser la quantité commandée.");
        }
        $this->quantiteRecue = $quantiteRecue;
    }

    public function getCoutUnitaire(): float
    {
        return $this->coutUnitaire;
    }

    public function setCoutUnitaire(float $cout_unitaire): void
    {
        if ($cout_unitaire < 0) {
            throw new Exception("Le coût unitaire ne peut pas être négatif.");
        }
        $this->coutUnitaire = $cout_unitaire;
    }
}
