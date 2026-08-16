<?php

require_once __DIR__ . "/Commande.php";
require_once __DIR__ . "/Produit.php";
// CREATE TABLE LigneCommande (
//     id SERIAL PRIMARY KEY,
//     quantite INT NOT NULL ,
//     prixUnitaire NUMERIC(12, 2) NOT NULL,
//     idCommande INT  REFERENCES Commande (id) ,
//     idProduit INT  REFERENCES Produit (id)
// );
class LigneCommande
{
    private ?int $id;
    private int $quantite;
    private float $prixUnitaire;
    private ?Commande $idCommande;
    private Produit $idProduit;


    public function __construct(int $quantite, ?Commande $idCommande , Produit $idProduit, ?int $id = null)
    {
        $this->id = $id;
        $this->setQuantite($quantite);
        $this->idCommande = $idCommande;
        $this->idProduit = $idProduit;
        
        $this->prixUnitaire = $idProduit->getPrixVente();
    }

    // --- GETTERS & SETTERS (ENCAPSULATION) ---

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): void
    {
        if ($quantite <= 0) {
            throw new Exception("La quantité commandée doit être supérieure à zéro.");
        }
        $this->quantite = $quantite;
    }

    public function getPrixUnitaire(): float
    {
        return $this->prixUnitaire;
    }

    
    public function setPrixUnitaire(float $prixUnitaire): void
    {
        if ($prixUnitaire < 0) {
            throw new Exception("Le prix unitaire ne peut pas être négatif.");
        }
        $this->prixUnitaire = $prixUnitaire;
    }

    public function getCommande(): Commande
    {
        return $this->idCommande;
    }

    public function setCommande(Commande $commande): void
    {
        $this->idCommande = $commande;
    }

    public function getProduit(): Produit
    {
        return $this->idProduit;
    }

    public function setProduit(Produit $produit): void
    {
        $this->idProduit = $produit;
    }
}
