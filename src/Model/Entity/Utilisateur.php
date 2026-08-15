<?php

class Utilisateur
{
    private ?int $id;
    private string $nom;
    private string $email;
    private string $motDePasse;
    private RoleUtilisateur $role;

    public function __construct(string $nom, string $email, string $motDePasse, RoleUtilisateur $role, ?int $id = null)
    {
        $this->id = $id;
        $this->nom = $nom;
        $this->setEmail($email);
        $this->motDePasse = $motDePasse;
        $this->role = $role;
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function getMotDePasse(): string
    {
        return $this->motDePasse;
    }
    public function getRole(): RoleUtilisateur
    {
        return $this->role;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public function setMotDePasse(string $motDePasse): void
    {
        $this->motDePasse = $motDePasse;
    }
    public function setRole(RoleUtilisateur $role): void
    {
        $this->role = $role;
    }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Format d'adresse email invalide.");
        }
        $this->email = $email;
    }
}

// CREATE TABLE Utilisateur (
//     id SERIAL PRIMARY KEY,
//     nom VARCHAR(100) NOT NULL,
//     email VARCHAR(150) NOT NULL UNIQUE,
//     motDePasse VARCHAR(255) NOT NULL,
//     idRole INT  REFERENCES RoleUtilisateur (id)
// );
