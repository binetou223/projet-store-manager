<?php

class Client
{
    private ?int $id;
    private ?string $prenom;
    private string $nom;
    private ?string $telephone;
    private ?string $email;
    private float $limiteCredit;
    private float $encoursDette = 0.0; 

    public function __construct(string $nom, float $limiteCredit, ?string $prenom = null, ?string $telephone = null, ?string $email = null, ?int $id = null)
    {
        $this->id = $id;
        $this->prenom = $prenom;
        $this->nom = $nom;
        $this->telephone = $telephone;
        $this->email = $email;
        $this->setLimiteCredit($limiteCredit);
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getPrenom(): ?string
    {
        return $this->prenom;
    }
    public function getNom(): string
    {
        return $this->nom;
    }
    public function getTelephone(): ?string
    {
        return $this->telephone;
    }
    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function getLimiteCredit(): float
    {
        return $this->limiteCredit;
    }
    public function getEncoursDette(): float
    {
        return $this->encoursDette;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function setPrenom(?string $prenom): void
    {
        $this->prenom = $prenom;
    }
    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }
    public function setTelephone(?string $telephone): void
    {
        $this->telephone = $telephone;
    }
    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function setLimiteCredit(float $limiteCredit): void
    {
        if ($limiteCredit < 0)
            throw new Exception("La limite de crédit ne peut pas être négative.");
        $this->limiteCredit = $limiteCredit;
    }
}
