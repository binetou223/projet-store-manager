
CREATE TABLE RoleUtilisateur (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(20) NOT NULL UNIQUE CHECK (
        libelle IN (
            'ADMIN',
            'VENTE',
            'STOCK',
            'INVENTAIRE'
        )
    )
);


CREATE TABLE Utilisateur (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    motDePasse VARCHAR(255) NOT NULL,
    idRole INT  REFERENCES RoleUtilisateur (id)
);


CREATE TABLE Fournisseur (
    id SERIAL PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    telephone VARCHAR(20),
    adresse VARCHAR(255),
    email VARCHAR(150)
);


CREATE TABLE Client (
    id SERIAL PRIMARY KEY,
    prenom VARCHAR(100),
    nom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20),
    email VARCHAR(150),
    limiteCredit NUMERIC(12, 2) NOT NULL 
);


CREATE TABLE Produit (
    id SERIAL PRIMARY KEY,
    libelle VARCHAR(150) NOT NULL,
    prixVente NUMERIC(12, 2) NOT NULL ,
    quantiteStock INT NOT NULL
);


CREATE TABLE Commande (
    id SERIAL PRIMARY KEY,
    dateCreation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montantTotal NUMERIC(12, 2) NOT NULL ,
    montantVerse NUMERIC(12, 2) NOT NULL ,
    modeReglement VARCHAR(50) CHECK (
        modeReglement IN (
            'ESPECES',
            'CHEQUE',
            'VIREMENT',
            'CREDIT'
        )
    ),
    idUtilisateur INT  REFERENCES Utilisateur (id),
    idClient INT  REFERENCES Client (id)
);


CREATE TABLE LigneCommande (
    id SERIAL PRIMARY KEY,
    quantite INT NOT NULL ,
    prixUnitaire NUMERIC(12, 2) NOT NULL,
    idCommande INT  REFERENCES Commande (id) ,
    idProduit INT  REFERENCES Produit (id)
);

CREATE TABLE Dette (
    id SERIAL PRIMARY KEY,
    dateCreation DATE DEFAULT CURRENT_TIMESTAMP,
    montantInitial NUMERIC(12, 2) NOT NULL ,
    statut VARCHAR(20) NOT NULL DEFAULT 'OUVERTE' CHECK (
        statut IN (
            'OUVERTE',
            'PARTIELLE',
            'SOLDEE'
        )
    ),
    idCommande INT  REFERENCES Commande (id),
    idClient INT  REFERENCES Client (id)
);


CREATE TABLE Paiement (
    id SERIAL PRIMARY KEY,
    date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    montant NUMERIC(12, 2) NOT NULL ,
    modePaiement VARCHAR(50) CHECK (
        modePaiement IN (
            'ESPECES',
            'CHEQUE',
            'VIREMENT'
        )
    ),
    idDette INT  REFERENCES Dette (id)
);


CREATE TABLE Approvisionnement (
    id SERIAL PRIMARY KEY,
    referenceBL VARCHAR(100),
    dateCommande TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(20) NOT NULL DEFAULT 'EN_ATTENTE' CHECK (
        statut IN (
            'EN_ATTENTE',
            'RECU_PARTIEL',
            'RECU',
            'ANNULE'
        )
    ),
    idUtilisateur INT REFERENCES Utilisateur (id),
    idFournisseur INT REFERENCES Fournisseur (id)
);

CREATE TABLE LigneApprovisionnement (
    id SERIAL PRIMARY KEY,
    quantiteCommandee INT NOT NULL ,
    quantiteRecue INT NOT NULL ,
    coutUnitaire NUMERIC(12, 2) NOT NULL ,
    idApprovisionnement INT NOT NULL REFERENCES Approvisionnement (id) ,
    idProduit INT REFERENCES Produit (id)
);