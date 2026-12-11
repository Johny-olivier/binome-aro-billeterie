# Gargotte

Application web de gestion de restaurant : clients, catégories, produits, commandes, tableau de bord, profils, journal des actions et préférences, avec quatre rôles (visiteur, utilisateur, gestionnaire, administrateur).

Projet universitaire ITUniversity, réalisé en binôme :

- Johny-olivier — ETU004282
- hectorfresh — ETU4275

## Stack

- PHP 8.3+ avec PDO SQLite
- FlightPHP 3 (MVC, sans couche service)
- HTML / CSS et JavaScript natif (aucune dépendance front externe, police Manrope embarquée)
- Schéma : `base/schema.sql`, données de démonstration : `base/seed.sql`
- Installation en une commande : `bin/install.php`

## Prérequis

- PHP 8.3+ avec extensions `pdo_sqlite`, `mbstring`, `json`, `session`
- Composer 2
- Base SQLite incluse dans PHP (module `pdo_sqlite`)

## Installation

```bash
git clone <adresse-du-dépôt>
cd binome-aro-gargotte
composer install
php bin/install.php
```

- `bin/install.php` crée `app/config/config.php` depuis `app/config/config_sample.php` si le fichier est absent, puis crée `database/gargotte.sqlite` à partir de `base/schema.sql` + `base/seed.sql`.
- `php bin/install.php` **refuse d'écraser** une base existante ; `php bin/install.php --force` recrée la base de zéro (attention : les données locales sont perdues).
- **Jamais de secret, de base `.sqlite`, ni de `app/config/config.php` dans Git.**
- Ne pas committer `vendor/`, `.env`, journaux ni données temporaires.

## Lancement

```bash
php -S localhost:8000 -t public
```

Ou `composer start`. Puis ouvrir http://localhost:8000/

Le site redirige vers `/login`. Pour un déploiement, servir `public/` avec Apache ou Nginx en réécrivant les adresses inexistantes vers `public/index.php` (voir `public/.htaccess` fourni pour Apache).

## Comptes de démonstration

Mot de passe commun : `password`

| Rôle | E-mail | Droits principaux |
|---|---|---|
| Administrateur | `admin@gargotte.fr` | Tout, y compris les comptes et la suppression définitive |
| Gestionnaire | `gerant@gargotte.fr` | Tableau de bord, commandes, clients, produits, catégories, changements de statut, corbeille restauration |
| Utilisateur (serveur) | `serveur@gargotte.fr` | Commandes (les siennes), clients, profil |
| Utilisateur (serveuse) | `serveuse@gargotte.fr` | Commandes (les siennes), clients, profil |

L'inscription publique crée un compte **utilisateur** avec une adresse non vérifiée ; les rôles gestionnaire et administrateur s'attribuent par un administrateur. Les comptes de démonstration ci-dessus ont une adresse déjà vérifiée.

## E-mails simulés (niveau 3)

Il n'y a pas de vrai envoi d'e-mail. Les liens de vérification et de réinitialisation sont écrits dans `storage/logs/emails.log`. Pour les ouvrir pendant la démonstration, copiez le lien du fichier dans le navigateur.

Le jeton de réinitialisation est valable 30 minutes, celui de vérification 24 heures. Ils sont stockés hachés et ne servent qu'une fois. Les demandes de réinitialisation sont limitées à 3 par heure et par compte, avec le même message si l'adresse est inconnue.

## Fonctions non terminées

- Les libellés des pages restent en français. Seule la navigation principale est traduite en anglais dans les préférences.
- Il n'y a pas d'envoi de vrai e-mail, seulement le fichier `storage/logs/emails.log`.
- Pas d'audit expert d'accessibilité ni de test avec une personne extérieure au binôme.

## Structure

```
app/
  config/        configuration, routes, services, amorçage
  controllers/   contrôleurs FlightPHP
  middlewares/   authentification, droits, en-têtes de sécurité
  models/        accès aux données PDO (requêtes préparées)
  views/         vues PHP + layout
  helpers.php    fonctions partagées (e(), CSRF, flash, pagination…)
base/schema.sql   schéma SQLite canonique
base/seed.sql     données de démonstration
bin/install.php   installation / réinitialisation de la base
public/           point d'entrée web, CSS, JS, police, favicon
docs/             sujet, maquettes, charte, recherche, suivi d'avancement
database/         base SQLite locale (non commitée)
```

## Sécurité

- Mots de passe hachés avec `password_hash()` (bcrypt, `PASSWORD_BCRYPT`) et vérifiés avec `password_verify()`.
- Sessions durcies (`httponly`, `samesite=Lax`, `secure` si HTTPS, timeout inactivité + absolu, régénération à la connexion).
- Jeton CSRF vérifié (`hash_equals`) sur chaque formulaire POST.
- Vérifications de rôle **côté serveur** sur chaque route ; un utilisateur non gestionnaire n'accède qu'à ses propres commandes.
- Sorties échappées (`e()`), requêtes SQL préparées, tri et tris dynamiques en liste blanche.
- Suppression logique (`deleted_at`) sur clients, catégories et produits ; suppression définitive réservée à l'administrateur.
- Mot de passe oublié par jeton haché expirant et à usage unique ; adresse e-mail vérifiée avant accès complet (profil et vérification restent possibles).
- Journal des actions sensibles réservé à l'administrateur, sans mot de passe ni jeton ; historique des statuts dans le détail d'une commande.
- Alertes de stock bas et de commandes en retard sur le tableau de bord, sauf si les préférences les désactivent.
- En-têtes de sécurité (CSP, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`), pages d'erreur sans détail technique.

## Vérifications

```bash
# syntaxe PHP
find app bin -name '*.php' -exec php -l {} \;

# réinstallation de la base de démonstration
php bin/install.php --force
```

Tests réalisés avant rendu : voir `docs/Flightphp-Avancement-20260712.md`, `docs/Flightphp-Avancement-20261208.md`, `docs/Avancement_binome_niveau3_partie1.md`, `docs/Avancement_binome_niveau3_partie2.md` et `docs/recherche.md`.
