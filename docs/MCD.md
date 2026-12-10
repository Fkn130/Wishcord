# MCD de wishboard

![MCD](MCD.png)

## Entités

| Entité | Identifiant | Attributs |
|---|---|---|
| **Utilisateur** | id_utili | identifiant (pseudo), mail, mdp_hash, nom, prenom, date_naissance, icone |
| **Salon** | id_salon | nom_salon, date_creation |
| **Invitation** | id_invit | lien_invitation, date_creation |
| **Message** | id_message | contenu, date_envoi |

## Associations et cardinalités

| Association | Lecture | Cardinalités |
|---|---|---|
| **créer** | Un utilisateur crée 0 à n salons ; un salon est créé par 1 seul utilisateur | Utilisateur (0,n) — Salon (1,1) |
| **participer** | Un utilisateur est dans 0 à n salons ; un salon a 0 à n membres | Utilisateur (0,n) — Salon (0,n) |
| **posséder** | Un salon a 0 à n invitations ; une invitation ouvre 1 seul salon | Salon (0,n) — Invitation (1,1) |
| **écrire** | Un utilisateur écrit 0 à n messages ; un message a 1 seul auteur | Utilisateur (0,n) — Message (1,1) |
| **appartenir** | Un salon contient 0 à n messages ; un message est dans 0 ou 1 salon | Salon (0,n) — Message (0,1) |
| **destiner** | Un utilisateur reçoit 0 à n messages privés ; un message privé a 0 ou 1 destinataire | Utilisateur (0,n) — Message (0,1) |

**Contrainte (XOR)** : un message est soit dans un salon (*appartenir*), soit un message privé
(*destiner*), jamais les deux. C'est ce qui permet d'avoir une seule table `Message` pour les deux usages.

## Passage MCD → tables (MLD)

Règle : une association (x,1) donne une clé étrangère du côté du (x,1) ; une association (x,n)–(x,n) donne une table.

```
Utilisateur (id_utili, identifiant, mail, mdp_hash, nom, prenom, date_naissance, icone)
Salon       (id_salon, nom_salon, date_creation, #id_createur)
Invitation  (id_invit, lien_invitation, date_creation, #id_salon)
participer  (#id_utili, #id_salon)
Message     (id_message, contenu, date_envoi, #id_expediteur, #id_salon NULL, #id_destinataire NULL)
```

Le script SQL correspondant est `database/script_bdd.sql`.
