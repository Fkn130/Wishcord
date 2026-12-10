-- ============================================================
--  wishboard / wishcord : script de création (issu du MCD)
--  Lancer : mysql -u root < database/script_bdd.sql
-- ============================================================
CREATE DATABASE IF NOT EXISTS wishcord CHARACTER SET utf8mb4;
USE wishcord;

CREATE TABLE Utilisateur(
   id_utili       INT AUTO_INCREMENT,
   identifiant    VARCHAR(50)  NOT NULL UNIQUE,   -- le pseudo affiché
   mail           VARCHAR(100) NOT NULL UNIQUE,   -- sert à se connecter
   mdp_hash       VARCHAR(255) NOT NULL,          -- password_hash(), jamais le mot de passe en clair
   nom            VARCHAR(50),
   prenom         VARCHAR(50),
   date_naissance DATE,
   icone          VARCHAR(255),
   PRIMARY KEY(id_utili)
);

CREATE TABLE Salon(
   id_salon      INT AUTO_INCREMENT,
   nom_salon     VARCHAR(50) NOT NULL,
   date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
   id_createur   INT NOT NULL,
   PRIMARY KEY(id_salon),
   FOREIGN KEY(id_createur) REFERENCES Utilisateur(id_utili)
);

CREATE TABLE Invitation(
   id_invit        INT AUTO_INCREMENT,
   lien_invitation VARCHAR(100) NOT NULL UNIQUE,  -- le "token" de l'URL salon.php?token=...
   date_creation   DATETIME DEFAULT CURRENT_TIMESTAMP,
   id_salon        INT NOT NULL,
   PRIMARY KEY(id_invit),
   FOREIGN KEY(id_salon) REFERENCES Salon(id_salon)
);

CREATE TABLE participer(
   id_utili INT,
   id_salon INT,
   PRIMARY KEY(id_utili, id_salon),
   FOREIGN KEY(id_utili) REFERENCES Utilisateur(id_utili),
   FOREIGN KEY(id_salon) REFERENCES Salon(id_salon)
);

-- Un message est SOIT dans un salon, SOIT un message privé à un utilisateur
CREATE TABLE Message(
   id_message      INT AUTO_INCREMENT,
   contenu         VARCHAR(2000) NOT NULL,
   date_envoi      DATETIME DEFAULT CURRENT_TIMESTAMP,
   id_expediteur   INT NOT NULL,
   id_salon        INT NULL,
   id_destinataire INT NULL,
   PRIMARY KEY(id_message),
   FOREIGN KEY(id_expediteur)   REFERENCES Utilisateur(id_utili),
   FOREIGN KEY(id_salon)        REFERENCES Salon(id_salon),
   FOREIGN KEY(id_destinataire) REFERENCES Utilisateur(id_utili),
   CHECK ( (id_salon IS NOT NULL AND id_destinataire IS NULL)
        OR (id_salon IS NULL AND id_destinataire IS NOT NULL) )
);

-- ------------------------------------------------------------
--  Données de test (mot de passe de tous : test1234)
--  À supprimer quand tu n'en as plus besoin.
-- ------------------------------------------------------------
INSERT INTO Utilisateur (identifiant, mail, mdp_hash) VALUES
 ('Paul',  'paul@test.fr',  '$2y$10$DUyguT9fQsnYxLe..SZLKexGHYpnpO8pdtsXc2gIdFc6U10H5dKum'),
 ('Marie', 'marie@test.fr', '$2y$10$FM8uVqv9t2d0SpeBw5pmKefhI0bCI49kS0FAU188zyoJTpVSdCM0C'),
 ('Lucas', 'lucas@test.fr', '$2y$10$jzjZVEMGGhZEQyPsATXmm.2ABlpzBqciIbgS4r30287dvGHpgJhX2');

INSERT INTO Salon (nom_salon, id_createur) VALUES ('Général', 1);
INSERT INTO Invitation (lien_invitation, id_salon) VALUES ('bienvenue123', 1);
INSERT INTO participer (id_utili, id_salon) VALUES (1, 1), (2, 1);   -- Lucas rejoindra via l'invitation
