# Helpdesk — TP Jour 5

Application PHP 8 orientée objet de gestion de tickets informatiques. Ce dépôt reprend le socle du TP4 et prépare la finalisation, la recette et la livraison demandées dans la **partie obligatoire du TP Jour 5**.

## Fonctionnalités présentes

- Authentification par e-mail et mot de passe avec mots de passe hachés.
- Protection des pages privées par session.
- Liste des tickets : un utilisateur voit ses tickets ; un technicien ou administrateur voit tous les tickets.
- Création de ticket avec validation métier côté serveur.
- Détail d'un ticket avec contrôle d'accès pour les utilisateurs.
- Modification et suppression réservées aux techniciens et administrateurs.
- Requêtes PDO préparées, échappement HTML et protection CSRF.
- Interface Bootstrap 5 responsive.

## Technologies et prérequis

- PHP 8.1 ou supérieur avec `pdo_mysql` activé.
- MySQL ou MariaDB.
- Apache/Wampserver ou serveur PHP intégré pour le développement.
- Git.

## Installation avec Wampserver

1. Démarrer Wampserver et vérifier que MySQL est actif.
2. Dans phpMyAdmin, importer `database/schema.sql`. Le script crée la base `helpdesk` et ses tables.
3. Copier `.env.example` vers `.env` à la racine du projet, puis adapter les paramètres locaux.
4. Vérifier que le PHP utilisé dans le terminal charge un `php.ini` et possède les extensions `PDO` et `pdo_mysql` :

   ```powershell
   php --ini
   php -m | findstr /i "PDO mysql"
   ```

   Si la commande `php` ne correspond pas au PHP de WAMP, utiliser le chemin complet vers `C:\wamp64\bin\php\php8.5.13\php.exe` (adapter la version au dossier installé).
5. Depuis la racine du projet, créer les comptes fictifs :

   ```powershell
   C:\wamp64\bin\php\php8.5.13\php.exe database/seed.php
   ```
6. Lancer l'application avec le serveur PHP intégré :

   ```powershell
   C:\wamp64\bin\php\php8.5.13\php.exe -S localhost:8000 -t public
   ```
7. Ouvrir `http://localhost:8000/login.php`.

## Configuration locale

Le fichier `.env` est local et ne doit jamais être commité. Exemple de configuration :

```dotenv
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=helpdesk
DB_USER=root
DB_PASSWORD=
```

Adapter `DB_PORT` au port réellement utilisé par MySQL. Le port affiché par phpMyAdmin ou la configuration WAMP fait foi.

## Comptes de démonstration

Comptes fictifs créés par `database/seed.php` :

| Rôle | E-mail | Mot de passe |
|---|---|---|
| Utilisateur | `camille@example.test` | `User123!` |
| Technicien | `alex@example.test` | `Tech123!` |

Ces mots de passe sont réservés au développement pédagogique local. Les mots de passe sont enregistrés sous forme de hash.

## Tests

Après l'installation et l'exécution du script de seed :

```powershell
C:\wamp64\bin\php\php8.5.13\php.exe tests/ticket-crud.php
C:\wamp64\bin\php\php8.5.13\php.exe tests/authentication.php
```

Effectuer également les scénarios décrits dans `docs/recette-j5.md` et `docs/revue-securite-j5.md`. Les résultats doivent être renseignés après exécution réelle.

## Documentation de livraison

- `docs/recette-j5.md` : scénarios de recette et preuves à joindre.
- `docs/revue-securite-j5.md` : revue de sécurité et contrôles manuels.
- `docs/captures/` : captures des pages et des tests à ajouter avant livraison.

## Limites connues

- La recette locale et les captures doivent être complétées sur l'environnement de l'apprenant.
- Le projet est destiné à un usage pédagogique local, pas à une mise en production.
- Les fonctionnalités non testées doivent rester indiquées comme telles dans la fiche de recette.
