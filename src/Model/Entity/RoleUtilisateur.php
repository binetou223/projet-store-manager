<?php

class RoleUtilisateur
{
    private ?int $id;
    private string $libelle;

    private const ROLES_AUTORISES = ['ADMIN', 'VENTE', 'STOCK', 'INVENTAIRE'];

    public function __construct(string $libelle, ?int $id = null)
    {
        $this->id = $id;
        $this->setLibelle($libelle);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getLibelle(): string
    {
        return $this->libelle;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function setLibelle(string $libelle): void
    {
        $libelleMaj = strtoupper($libelle);
        if (!in_array($libelleMaj, self::ROLES_AUTORISES)) {
            throw new InvalidArgumentException("Rôle non valide. Valeurs autorisées : " . implode(', ', self::ROLES_AUTORISES));
        }
        $this->libelle = $libelleMaj;
    }
}
