<?php

class Produit
{
    private ?int $id;
    private string $libelle;
    private  int $prixVente;
    private  float $quantiteStock;

    public function __construct(string $libelle,  int $prixVente,  float $quantiteStock = 0, ?int $id = null)
    {
        $this->id = $id;
        $this->libelle = $libelle;
        $this->setPrixVente($prixVente);
        $this->setQuantiteStock($quantiteStock);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getLibelle(): string
    {
        return $this->libelle;
    }
    public function getPrixVente(): float
    {
        return $this->prixVente;
    }
    public function getQuantiteStock(): int
    {
        return $this->quantiteStock;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setLibelle(string $libelle): void
    {
        $this->libelle = $libelle;
    }

    public function setPrixVente(float $prixVente): void
    {
        if ($prixVente < 0)
            throw new Exception("Le prix de vente ne peut pas être négatif.");
        $this->prixVente = $prixVente;
    }

    public function setQuantiteStock(int $quantiteStock): void
    {
        if ($quantiteStock < 0) throw new Exception("Le stock physique ne peut pas être négatif.");
        $this->quantiteStock = $quantiteStock;
    }
}
