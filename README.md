# DON'T ATUNE — Médiathèque

Application de médiathèque vidéo construite avec le framework **Ludens** (routage par attributes, ORM à repositories, templates Twig).

Fonctionnalités :

- Inscription avec confirmation par e-mail, connexion (mail ou pseudo), réinitialisation du mot de passe
- Catalogue avec recherche, filtres (gratuits / payants / achetés), thématiques et tris
- Lecteur vidéo (YouTube), commentaires et notes (1 à 5) en AJAX
- Achats de vidéos à l'unité et abonnements (mensuel / annuel) avec période d'essai
- Paiements par carte bancaire **simulés** : la carte est validée mais aucune donnée bancaire n'est stockée
- Profil utilisateur : photo, adresse mail, achats, historique des paiements, suppression du compte
- Protection CSRF sur tous les formulaires, mots de passe hashés (`password_hash`)

## Installation

Prérequis : PHP 8.4+, MySQL / MariaDB.

```bash
composer install
```

1. Créez la base de données et les données de démonstration :

   ```bash
   mysql -u root -p < database/mediatheque.sql
   ```

2. Configurez la connexion dans `.env` (`DATABASE_HOST`, `DATABASE_NAME`, `DATABASE_USER`, `DATABASE_PWD`).

3. Servez le dossier `public/` (Apache avec le `.htaccess` fourni, ou `php -S`).

Compte de démonstration : pseudo `camille_demo` / mot de passe `demo1234`.

## Workarounds en attendant la mise en production

- **E-mails** : aucun serveur SMTP n'est configuré. `App\Service\MailerService` journalise les messages et, en environnement local (`APP_ENV=local`), affiche le code de confirmation / de réinitialisation dans les messages flash.
- **Paiements** : paiement CB simulé (validation de format uniquement). Brancher une vraie passerelle de paiement avant la mise en production.
- **Paramètres de route non typés** : le routeur Ludens ne supporte pas les types scalaires natifs sur les paramètres de contrôleur ; les IDs sont typés via le chemin (`/video/{id:int}`) et documentés avec des `@param int`.

## Structure

- `src/Controller` — contrôleurs (routes automatiques ou via l'attribut `#[Route]`)
- `src/Model` — entités (`#[Entity]`), une table par entité (nom en minuscules + `s`)
- `src/Repository` — repositories (`AbstractRepository` + requêtes SQL pour les jointures)
- `src/Service` — authentification, flash, CSRF, paiements, e-mails, avatars
- `src/Middleware` — sessions, authentification, CSRF
- `templates` — templates Twig (Tailwind CSS via CDN)
- `database/mediatheque.sql` — schéma et données de démonstration
- `framework` — framework Ludens (ne pas modifier)
- `public` — point d'entrée et fichiers statiques
