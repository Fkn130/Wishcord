# wishboard — mini Discord (PHP / MySQL)

## Arborescence

```
wishboard/
├── index.php                      point d'entrée (redirige selon connecté / pas connecté)
├── config/
│   └── bdd.php                    connexion PDO à la base wishcord
├── database/
│   └── script_bdd.sql             tables (issues du MCD) + données de test
├── docs/
│   ├── MCD.md / MCD.png / MCD.svg le MCD
├── includes/
│   └── nav.php                    menu commun à toutes les pages
├── auth/
│   ├── page_connexion.php         formulaire (se connecter / créer un compte)
│   ├── connexion.php              traitement du formulaire
│   └── deconnexion.php
├── salon/
│   ├── salon.php                  liste des salons, rejoindre par invitation, afficher un salon
│   └── send_message.php           enregistre un message dans un salon
└── messages_prives/
    ├── message_prive.php          affiche mes messages privés + formulaire
    └── send_mp.php                enregistre un message privé
```

## Lancer le projet

1. Démarrer Apache + MySQL (XAMPP / WAMP / Laragon) et copier le dossier dans `htdocs`.
2. Importer la base : `mysql -u root < database/script_bdd.sql` (ou phpMyAdmin → Importer).
3. Ouvrir `http://localhost/wishboard/`.

Comptes de test (mot de passe `test1234`) : `paul@test.fr`, `marie@test.fr`, `lucas@test.fr`.
Lien d'invitation de test : `salon/salon.php?token=bienvenue123`.
