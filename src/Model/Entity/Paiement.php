<?php

require_once __DIR__ . "/Dette.php";
// CREATE TABLE Paiement (
//     id SERIAL PRIMARY KEY,
//     date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
//     montant NUMERIC(12, 2) NOT NULL ,
//     modePaiement VARCHAR(50) CHECK (
//         modePaiement IN (
//             'ESPECES',
//             'CHEQUE',
//             'VIREMENT'
//         )
//     ),
//     idDette INT  REFERENCES Dette (id)
// );
class Paiement
{
    private ?int $id = null;
    private string $date;
    private float $montant;
    private string $modePaiement;
    private Dette $Dette;

    public function __construct(
        Dette $dette,
        float $montant,
        string $modePaiement,
        ?string $date = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->Dette = $dette;
        $this->setMontant($montant);
        $this->setModePaiement($modePaiement);
        $this->date = $date ?? date('Y-m-d H:i:s');
    }


    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getDate(): string
    {
        return $this->date;
    }
    public function setDate(string $date): void
    {
        $this->date = $date;
    }

    public function getDette(): Dette
    {
        return $this->Dette;
    }
    public function setDette(Dette $dette): void
    {
        $this->Dette = $dette;
    }

    public function getMontant(): float
    {
        return $this->montant;
    }

    public function setMontant(float $montant): void
    {
        if ($montant <= 0) {
            throw new Exception("Le montant du paiement doit être strictement supérieur à zéro.");
        }
        $this->montant = $montant;
    }

    public function getModePaiement(): string
    {
        return $this->modePaiement;
    }

    public function setModePaiement(string $modePaiement): void
    {
        $mode_maj = strtoupper($modePaiement);
        $modesValides = ['ESPECES', 'CHEQUE', 'VIREMENT'];

        if (!in_array($mode_maj, $modesValides)) {
            throw new Exception("Mode de paiement non valide. Valeurs autorisées : " . implode(', ', $modesValides));
        }
        $this->modePaiement = $mode_maj;
    }
}
