<?php
require_once __DIR__ . '/Fournisseur.php' ;
require_once __DIR__ . '/Utilisateur.php' ;

// CREATE TABLE Approvisionnement (
//     id SERIAL PRIMARY KEY,
//     referenceBL VARCHAR(100),
//     dateCommande TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
//     statut VARCHAR(20) NOT NULL DEFAULT 'EN_ATTENTE' CHECK (
//         statut IN (
//             'EN_ATTENTE' ,
//             'RECU_PARTIEL' ,
//             'RECU' ,
//             'ANNULE'
//         )
//     ),
//     idUtilisateur INT REFERENCES Utilisateur (id),
//     idFournisseur INT REFERENCES Fournisseur (id)
// );

class Approvisionnement {
    private ?int $id = null;
    private Fournisseur $Fournisseur;
    private Utilisateur $Utilisateur;
    private ?string $reference_bl;
    private string $date_commande;
    private string $statut;

    public function __construct(
        Fournisseur $Fournisseur,
        Utilisateur $Utilisateur,
        ?string $reference_bl = null,
        string $statut = 'EN_ATTENTE' ,
        ?string $date_commande = null,
        ?int $id = null
    ) {
        $this->id = $id;
        $this->Fournisseur = $Fournisseur;
        $this->Utilisateur = $Utilisateur;
        $this->reference_bl = $reference_bl;
        $this->setStatut($statut);
        $this->date_commande = $date_commande ?? date('Y-m-d H:i:s');
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getFournisseur(): Fournisseur {
        return $this->Fournisseur;
    }

    public function setFournisseur(Fournisseur $fournisseur): void {
        $this->Fournisseur = $fournisseur;
    }

    public function getUtilisateur(): Utilisateur {
        return $this->Utilisateur;
    }

    public function setUtilisateur(Utilisateur $utilisateur): void {
        $this->Utilisateur = $utilisateur;
    }

    public function getReferenceBl(): ?string {
        return $this->reference_bl;
    }

    public function setReferenceBl(?string $reference_bl): void {
        $this->reference_bl = $reference_bl;
    }

    public function getDateCommande(): string {
        return $this->date_commande;
    }

    public function setDateCommande(string $date_commande): void {
        $this->date_commande = $date_commande;
    }

    public function getStatut(): string {
        return $this->statut;
    }

    public function setStatut(string $statut): void {
        $statut_maj = strtoupper($statut);
        $statutsValides = ['EN_ATTENTE' , 'RECU_PARTIEL' , 'RECU' , 'ANNULE'];
        if (!in_array($statut_maj, $statutsValides)) {
            throw new InvalidArgumentException('Statut d approvisionnement invalide : ' . $statut);
        }
        $this->statut = $statut_maj;
    }
}
