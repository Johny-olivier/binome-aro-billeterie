# PLAN_PROJET.md — BilleterieApp

> Document de référence du binôme. Il est lu par les deux membres **et** par les agents de développement (OpenCode CLI, Codex CLI).
> En cas de contradiction avec une autre source, ce document l'emporte, sauf sur les trois fichiers du professeur.
> Le code n'est pas écrit ici : ce plan dit **quoi faire, où, dans quel ordre, avec quels tests et quel commit**.

---

## 0. Mode d'emploi pour les agents (à respecter à chaque étape)

1. Lire les sections **A, B, E** une fois, puis **uniquement l'étape demandée** en section **G** (ex. : « exécute B1-11 »).
2. Ne créer ou modifier que les **fichiers concernés** de l'étape. Si un fichier appartenant à l'autre binôme doit changer : **s'arrêter**, expliquer le besoin à l'humain (issue GitHub étiquetée `contrat`).
3. Ne prendre **aucune décision d'architecture** hors plan : pas de nouveau dossier, nouveau paquet Composer, nouvelle table ou colonne, nouvelle route, nouveau format JSON. Un manque ou une incohérence se **signale**, ne se contourne pas.
4. Ne pas deviner l'API de FlightPHP : lire `vendor/flightphp/core` ou la documentation de la **version installée** (docs.flightphp.com).
5. Ne jamais inventer une source ou un chiffre. La note de recherche est rédigée à partir de sources **lues par un humain du binôme** ; l'agent met en forme et signale « à vérifier » ce qu'il ne peut pas confirmer.
6. Avant de committer : exécuter les **vérifications** de l'étape, puis `find app bin -name '*.php' -exec php -l {} \;`. Committer avec le **message exact** de l'étape, sur la branche de l'étape.
7. Jamais de secret, de base `.sqlite` ou de `config.php` dans Git.
8. En fin d'étape, répondre par : fichiers créés/modifiés, tests réalisés (résultat), points ouverts éventuels. Rien d'autre.

---

## A. Présentation générale du projet

### A.1 Identité

| Élément | Valeur |
|---|---|
| Nom du projet | **BilleterieApp** (orthographe du fichier de suivi du professeur) |
| Thème | Billetterie de spectacles et d'événements, vente **au guichet** par des employés |
| Cadre | Projet universitaire ITUniversity, en binôme |
| Problème résolu | Une petite structure gère ses ventes de billets sur papier ou tableur : risque de **survente**, de **billets en double**, de **fraude à l'entrée**, aucun suivi fiable des ventes. |
| Objectifs | (1) Réaliser les niveaux 1, 2 et 3 du cahier des charges ; (2) fournir tous les livrables ; (3) respecter FlightPHP + MVC + AJAX `fetch()` ; (4) travailler à deux en parallèle sans conflits ; (5) que chaque membre sache présenter l'ensemble. |

**Fonctionnement métier en bref.** Un *gestionnaire* crée des **événements** (classés par **catégorie**) et leurs **types de billet** (tarifs : Standard, VIP…, avec prix et quota). Un *utilisateur* (employé de guichet) enregistre un **client**, saisit une **commande** (lignes = types de billet × quantité), la **confirme** (paiement enregistré) : le système **émet un billet unique par place**. À l'entrée, le **contrôle** d'un code marque le billet « utilisé » (une seule fois). Un *visiteur* peut consulter le **catalogue public**. Le *gestionnaire* suit les ventes sur un **tableau de bord**. L'*administrateur* gère les comptes et les droits.

### A.2 Analyse des exigences du professeur

Sources : `Cahier_des_charges_application.pdf` (CDC), `Besoins_fondamentaux_application.pdf` (BF), `Flightphp-Avancement-20260712.md` (SUIVI) et la consigne du binôme (stack).

**A.2.1 Les dix besoins fondamentaux (CDC §4 + BF)**

| # | Besoin | Exigé (CDC) | Retenu dans BilleterieApp | Pièges de BF évités par… | Étapes |
|---|---|---|---|---|---|
| 1 | Authentification | Inscription, connexion, déconnexion, réinitialisation du mot de passe | Sessions PHP côté serveur ; `password_hash` ; message d'erreur unique ; limite de tentatives ; jeton de réinitialisation haché, expirant, à usage unique | Mot de passe en clair → hachage ; jeton sans expiration → `expire_le` + expiration de session ; erreur trop précise → message unique ; aucune limite → table `tentative_connexion` ; secret JWT dans le code → pas de JWT, config hors Git | B1-07, 08, 09, 18 |
| 2 | Autorisation | 4 rôles, pages et actions réservées | `droits.php` = source unique ; `GardeDroit` sur **chaque** route (page ET API) ; propriété des commandes | Contrôle côté interface seul → serveur autoritaire ; rôle envoyé par le client → ignoré, rôle lu en base ; route API oubliée → tests smoke par rôle ; accès par id → 404 si non propriétaire ; trop de rôles → 4 seulement | B1-02, 07, 10 |
| 3 | Navigation | Menu, une adresse par écran, page introuvable | Menu par rôle (`menu.php`), fil d'Ariane, accueil = catalogue public, 404 HTML + JSON | Même menu pour tous → menu par rôle ; retour impossible → « Retour à la liste » restaure les filtres ; liens morts → smoke test ; état perdu au rafraîchissement → paramètres d'URL ; trop de niveaux → 3 clics max | B1-02, 05 ; B2-06, 15 |
| 4 | Liste | Clients, produits, commandes : pagination, tri, recherche, filtres | Composant `liste.js` + API paginée **côté serveur** (`LIMIT/OFFSET`), tri en liste blanche | Tout charger → pagination serveur ; recherche à chaque frappe → délai (debounce) + `AbortController` ; tri limité à la page → tri SQL ; liste vide sans message → état vide ; filtres perdus → URL | B2-07 ; B1-11 ; B2-09, 13, 18 ; B1-10 |
| 5 | Détail | Fiche avec données liées | Fiches client, événement, type de billet, commande | Id inexistant → 404 ; N+1 → jointures/agrégats ; données sensibles → `mot_de_passe_hache` jamais sélectionné ; actions sans droit → masquées **et** refusées ; lien non partageable → `/clients/12` | B1-12 ; B2-10, 13, 18 |
| 6 | Formulaire | Création et modification avec validation | `Validateur` serveur autoritaire, erreurs par champ (HTTP 422) | Validation client seule → serveur ; message vague → par champ ; double envoi → bouton désactivé + `cle_idempotence` ; saisie perdue → conservée ; trop de champs → blocs | B1-06, 13 ; B2-11, 14, 17 |
| 7 | Suppression | Suppression avec confirmation | Logique (client, événement, type, commande) ; définitive (catégorie inutilisée, purge admin) ; modale ; corbeille ; journal | Aucune confirmation → modale ; orphelins → RG-09 à RG-13 + clés étrangères `RESTRICT` ; cascade mal maîtrisée → cascade limitée aux lignes/billets ; sans droit → garde ; restauration impossible → corbeille | B1-14, 17 ; B2-08, 12, 14, 21 |
| 8 | Tableau de bord | Indicateurs clés + un graphique | CA, billets vendus, taux de remplissage, commandes en attente, alertes ; barres « CA par jour » ; choix de période | Trop d'indicateurs → 4 ; chiffres sans date → « Données au… » ; calculs lourds → SQL agrégé ; graphique inadapté → barres pour valeurs par jour ; totaux ≠ listes → mêmes fonctions de modèle | B2-22 |
| 9 | Profil et paramètres | Modification du profil et du mot de passe | Page profil : identité, mot de passe, préférences | Ancien mot de passe requis ; rôle absent du formulaire ; préférences en base ; changement d'e-mail → mot de passe actuel requis ; paramètres sur une seule page | B1-15 |
| 10 | Retour utilisateur | Succès/erreur, chargement, état vide | Toasts, erreurs génériques avec référence, indicateur de chargement avec délai maximal, états vides | Erreur technique affichée → message générique ; chargement sans fin → timeout ; message trop bref → erreurs persistantes ; couleur seule → texte + icône ; aucun retour → chaque action | B2-06 ; B1-06 |

**A.2.2 Autres exigences**

| Exigence | Source | Traitée par |
|---|---|---|
| Entités User, Customer, Category, Product, Order, OrderLine (+ AuditLog avancé) ; attributs, types, clés, contraintes, schéma | CDC §5 | B.10, B2-01, B2-02 |
| Niveau 1 : inscription, connexion, rôles, clients (liste, détail, formulaire, suppression) | CDC §7 | B1-07 à B1-14 |
| Niveau 2 : produits et commandes, tri, recherche, filtres, tableau de bord, profil | CDC §7 | B2-08 à B2-22, B1-15 |
| Niveau 3 : mot de passe oublié par e-mail, historique, corbeille, journal | CDC §7 | B1-16, 17, 18 |
| Tableau des droits de chaque rôle | CDC §3, SUIVI étape 4 | B1-02 |
| Livrables : dépôt Git + README ; script SQL + jeu de démo ; maquettes ; application ; note de recherche | CDC §8 | C-01, B2-02/03, B1-03/B2-05, G entier, I-07 |
| Démonstration : s'inscrire, créer un client et une commande, filtrer une liste, tenter une action interdite, supprimer avec confirmation, consulter le tableau de bord | CDC §8 | `docs/demonstration.md` (I-06) |
| Une réponse de 3 à 5 lignes par piste, avec ≥ 1 source fiable ; choix techniques justifiés ; valeurs chiffrées sourcées ; points ouverts signalés | CDC §2 | B1-19, B2-23, A.5, A.7 |
| Les deux membres participent à tout et savent présenter l'ensemble | CDC §2 | revues croisées (F.5), répétition (I-06) |
| Design : persona, parcours, menu, tri par cartes, charte, grille, espacement, typographie, contraste, zone tactile, design system, états, outils de maquette, test utilisateur | CDC §6 | B1-02, 03, 20 ; B2-04, 05, 06 |
| Fichier de suivi Markdown, structure conservée, champs `…` remplacés, cases cochées | SUIVI | Annexe 1, I-xx |
| Jalon : dépôt propre, README, SQLite créée par script, liste des clients depuis la base | SUIVI étape 9 | I-02 |
| Stack : PHP + FlightPHP ; HTML/CSS (Bootstrap) ; JS vanilla ; `fetch()` ; MVC | Consigne du binôme | A.5, B |
| SQLite + `pdo_sqlite`, Composer, `.gitignore` avec `vendor/`, règles de travail écrites | SUIVI étapes 1, 2, 5 | A.5, C-01, C-02 |

### A.3 Rôles et droits

Rôles en base : `utilisateur`, `gestionnaire`, `administrateur`. Le **visiteur** n'est pas un rôle en base (personne non connectée).
Légende : ✓ autorisé · ✗ refusé · « siennes » = uniquement les données dont il est propriétaire.

| Action (clé de droit) | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Consulter le catalogue public (`catalogue.voir`) | ✓ | ✓ | ✓ | ✓ |
| S'inscrire, se connecter, mot de passe oublié | ✓ | ✗ (redirigé) | ✗ (redirigé) | ✗ (redirigé) |
| Se déconnecter, modifier son profil (`profil.modifier`) | ✗ | ✓ | ✓ | ✓ |
| Clients : voir, créer, modifier (`clients.voir`, `clients.creer`, `clients.modifier`) | ✗ | ✓ | ✓ | ✓ |
| Clients : supprimer (`clients.supprimer`) | ✗ | ✗ | ✓ | ✓ |
| Catégories : voir (`categories.voir`) | ✗ | ✓ | ✓ | ✓ |
| Catégories : gérer (`categories.gerer`) | ✗ | ✗ | ✓ | ✓ |
| Événements : voir (`evenements.voir`) | ✗ | ✓ | ✓ | ✓ |
| Événements : créer, modifier, publier, annuler, supprimer (`evenements.gerer`) | ✗ | ✗ | ✓ | ✓ |
| Types de billet : voir (`types_billet.voir`) | ✗ | ✓ | ✓ | ✓ |
| Types de billet : gérer (`types_billet.gerer`) | ✗ | ✗ | ✓ | ✓ |
| Commandes : créer (`commandes.creer`) | ✗ | ✓ | ✓ | ✓ |
| Commandes : voir, modifier, confirmer, annuler, imprimer les billets (`commandes.voir`, `commandes.modifier`, `commandes.confirmer`, `commandes.annuler`) | ✗ | siennes | toutes | toutes |
| Commandes : rembourser (`commandes.rembourser`) | ✗ | ✗ | ✓ | ✓ |
| Commandes : supprimer vers la corbeille (`commandes.supprimer`) | ✗ | ✗ | ✓ | ✓ |
| Billets : contrôle d'entrée (`billets.controler`) | ✗ | ✓ | ✓ | ✓ |
| Tableau de bord (`tableau_bord.voir`) | ✗ | ✗ | ✓ | ✓ |
| Journal des actions et historique (`journal.voir`) | ✗ | ✗ | ✓ | ✓ |
| Corbeille : voir, restaurer (`corbeille.gerer`) | ✗ | ✗ | ✓ | ✓ |
| Corbeille : suppression définitive (`corbeille.purger`) | ✗ | ✗ | ✗ | ✓ |
| Comptes : lister, changer le rôle, activer/désactiver (`utilisateurs.gerer`) | ✗ | ✗ | ✗ | ✓ |

Ces clés sont la **source unique** : `app/config/droits.php` (B1-02) les reprend telles quelles. La propriété des commandes est vérifiée dans le contrôleur via `Autorisation`, jamais côté client.

### A.4 Fonctionnalités par niveau

- **Niveau 1 (socle)** : inscription, connexion, déconnexion, rôles et gardes, gestion des clients, page 404, retours utilisateur.
- **Niveau 2 (complet)** : catégories, événements, types de billet (= « produits »), commandes avec billets uniques, contrôle d'entrée, catalogue public, tri/recherche/filtres/pagination sur toutes les listes, tableau de bord, profil et préférences.
- **Niveau 3 (avancé)** : mot de passe oublié (e-mail simulé), historique par fiche, corbeille avec restauration, journal des actions.
- **Au-delà du CRUD** : gestion du stock de places sous transaction, prix figé par ligne, idempotence des commandes, cycle de vie d'une commande, émission de billets uniques non devinables, contrôle d'entrée anti-double passage, catalogue public.

### A.5 Stack technique et justifications

| Choix | Alternative écartée | Justification (à sourcer dans la note) |
|---|---|---|
| PHP ≥ 8.2 + **FlightPHP 3** (démarrage **minimal**, `composer require flightphp/core`) | Squelette officiel `flightphp/skeleton` | Le suivi propose « minimal / squelette » : le minimal garde le contrôle de chaque dossier (rôle de chaque fichier compris) et évite les différences de version (le squelette récent impose Twig et l'injection Dice). L'organisation reprend les **conventions du squelette** : `public/index.php`, `app/config/{bootstrap,config,services,routes}.php`, `app/controllers`, `app/middlewares`, `app/views`. |
| **SQLite + PDO** | MySQL | Imposé par le suivi (`pdo_sqlite`) ; fichier unique, installation scriptable ; PDO + requêtes préparées. |
| Modèles = classes PDO simples | ActiveRecord / ORM | Comprendre l'accès à la base ; aucune dépendance. |
| Vues PHP natives + helper `e()` | Twig | Rien à installer ; échappement explicite. |
| **Sessions PHP** serveur | JWT | Révocables, natives, pas de secret à gérer ; adaptées à une application web classique. |
| HTML + **Bootstrap 5** (copie locale) + CSS maison | CDN | Démo possible hors connexion ; version figée. |
| JavaScript **vanilla** en modules ES + `fetch()` | Bibliothèque JS | Imposé par la consigne. |
| Graphique en **SVG** dessiné en JS vanilla | Chart.js | Reste dans la stack imposée ; un seul type de graphique requis. |
| Pages rendues côté serveur + données chargées par `fetch()` | SPA complète | Adresse partageable par écran (besoin 3) et accessibilité ; AJAX là où il apporte (listes, formulaires, actions). |
| E-mails **simulés** (fichiers dans `storage/courriels/`) | SMTP réel | Pas de serveur de courrier en développement ; interface prête pour SMTP. |
| Montants en **Ariary (MGA)**, entiers | Décimaux | Pas d'erreur d'arrondi ; devise modifiable dans la config. |
| Heure **locale** (`Indian/Antananarivo`) partout, horodatages fournis par PHP | UTC + conversion | Cohérence avec la saisie des événements ; une seule règle. |

### A.6 Règles de gestion

- **RG-01** Une commande appartient à **un client** et à **un utilisateur** (le vendeur). Elle a ≥ 1 ligne, **au plus une ligne par type de billet**, quantité de **1 à 10** par ligne (valeur choisie par le binôme).
- **RG-02** Le **prix unitaire est copié** dans la ligne à la création ; le **total est calculé par le serveur** (jamais lu de la requête).
- **RG-03** `places_restantes = quota − Σ quantités` des lignes de commandes `en_attente` ou `confirmee` non supprimées. Jamais négatif ; recalculé **dans la transaction** d'écriture.
- **RG-04** Σ des quotas des types de billet actifs d'un événement ≤ `capacite_totale`.
- **RG-05** Vente possible seulement si l'événement est `publie` **et à venir**, et le type de billet `actif`.
- **RG-06** Statuts de commande : `en_attente → confirmee | annulee` ; `confirmee → remboursee`. Aucune autre transition.
- **RG-07** À la confirmation : **un billet par place**, code unique non devinable. L'annulation/le remboursement passe les billets à `annule`. Un billet `utilise` **interdit** le remboursement.
- **RG-08** Contrôle d'entrée : un billet `valide` passe à `utilise` (date, contrôleur) **une seule fois**.
- **RG-09** **Suppression logique** (`supprime_le`) pour client, événement, type de billet, commande. **Définitive** : catégorie inutilisée, et purge par l'administrateur depuis la corbeille.
- **RG-10** Client : suppression refusée (409) s'il a des commandes `en_attente` ; ses commandes confirmées restent consultables.
- **RG-11** Événement : suppression refusée (409) s'il a des commandes `en_attente` ou `confirmee` → on l'**annule** (plus de vente ; les remboursements restent manuels, signalés au tableau de bord).
- **RG-12** Type de billet : suppression refusée (409) s'il a des ventes confirmées → on le **désactive**.
- **RG-13** Une commande n'est supprimable (corbeille) que si elle est `annulee` ou `remboursee`.
- **RG-14** Un `utilisateur` ne voit et n'agit que sur **ses** commandes (404 sinon) ; gestionnaire et administrateur voient tout.
- **RG-15** E-mail utilisateur unique (insensible à la casse) ; e-mail client unique parmi les clients non supprimés, s'il est renseigné.
- **RG-16** Il reste toujours **au moins un administrateur actif** ; nul ne peut changer son propre rôle ni se désactiver.
- **RG-17** Tout compte créé par l'inscription a le rôle `utilisateur` (le rôle n'est **jamais** lu de la requête).
- **RG-18** Création de commande **idempotente** : une même `cle_idempotence` ne crée qu'une commande.
- **RG-19** Sont journalisées : inscription, connexions (réussies/échouées), créations/modifications/suppressions/restaurations/purges, changements de rôle/statut, confirmation/annulation/remboursement, contrôle de billet.
- **RG-20** Montants : entiers en Ariary, affichés « 15 000 Ar ».

### A.7 Points laissés ouverts (à signaler dans la note de recherche)

1. Paiement **simulé** : le mode de paiement est enregistré, aucune passerelle réelle.
2. Vente en ligne par le public **hors périmètre** (le cahier définit l'utilisateur comme l'employé qui saisit les commandes).
3. E-mails écrits en fichiers (pas de SMTP) ; la modification d'e-mail demande le mot de passe actuel plutôt qu'un lien de vérification.
4. Pas de QR code (aucune bibliothèque) : le billet porte un code texte.
5. Après réinitialisation du mot de passe, les **autres sessions ouvertes** ne sont pas révoquées.
6. Pas d'expiration automatique des commandes `en_attente`.
7. Interface en français uniquement.
8. À l'inscription, « adresse déjà utilisée » est affiché explicitement (compromis ergonomie/sécurité à justifier).
9. Valeurs chiffrées choisies par le binôme, à **sourcer ou présenter comme choix** : mot de passe ≥ 8 caractères, 5 échecs/15 min, inactivité 30 min et durée maximale 8 h, jeton de réinitialisation 1 h, 10 billets/ligne, délai de recherche 300 ms, pages de 10/20/50, taille minimale des zones tactiles, ratios de contraste, nombre de testeurs.

---

## B. Architecture et organisation technique

### B.1 Principes

1. **MVC à la FlightPHP** : `public/index.php` → `bootstrap.php` → `routes.php` → (gardes) → **contrôleur** → **service/modèle** → **vue HTML** ou **réponse JSON**.
2. Les routes sont déclarées avec `Flight::route()` / `Flight::group()` ; les contrôleurs sont des classes appelées par `[Classe::class, 'methode']` ; les gardes sont des **middlewares** Flight (méthodes `before()`/`after()` : noms imposés par Flight, non traduits).
3. Les contrôleurs utilisent la façade `Flight::` (`Flight::request()`, `Flight::json()`, `Flight::redirect()`, `Flight::halt()`, `Flight::map()` pour `notFound` et `error`).
4. **Deux familles de routes** : *pages* (HTML, adresse par écran) et *API* (JSON, préfixe `/api`). Aucune page ne contient de logique métier ; aucune route API ne renvoie du HTML.
5. Le **serveur est l'autorité** (validation, droits, totaux, stock). Le JavaScript ne fait que de l'interface.

### B.2 Cycle d'une requête

```
Navigateur ──► public/index.php ──► app/config/bootstrap.php (autoload, config, fuseau, session, services, erreurs)
         ──► app/config/routes.php ──► app/routes/*.php (Flight::route / group)
         ──► gardes : GardeAuthentification / GardeDroit / GardeCsrf (before)
         ──► Contrôleur : lit l'entrée (Requete), valide (Validateur), autorise (Autorisation)
         ──► Service (règles métier, transactions) ──► Modèle (PDO, requêtes préparées) ──► SQLite
         ──► Réponse : Vue::afficher(...) → HTML     ou     ReponseJson::succes/erreur(...) → JSON
Navigateur (JS) ──► fetch('/api/...') ──► même chaîne, réponse JSON ──► mise à jour du DOM
```

### B.3 Rôle des dossiers

| Dossier | Rôle | Propriétaire |
|---|---|---|
| `public/` | Seul dossier exposé : `index.php`, `.htaccess`, `assets/` | B1 (index), B2 (assets) |
| `app/config/` | Démarrage, configuration, services (PDO), inclusion des routes, droits, menu | B1 |
| `app/routes/` | **Un fichier de routes par domaine** (inclus par `routes.php`) | selon le domaine |
| `app/controllers/` | Lecture de l'entrée, validation, autorisation, appel service/modèle, réponse | selon le domaine |
| `app/services/` | Règles de gestion multi-modèles, transactions | selon le domaine |
| `app/models/` | SQL PDO préparé uniquement, aucune logique HTTP | selon le domaine |
| `app/middlewares/` | Gardes d'accès et CSRF | B1 |
| `app/views/` | Gabarits PHP (layouts, partiels, pages) | B2 (layouts, partiels), selon le domaine (pages) |
| `app/utils/` | Aides transversales (session, JSON, validation, pagination, rendu, formats) | B1 (sauf `Formateur` : B2) |
| `app/erreurs/` | Exceptions métier mappées en réponses HTTP | B1 |
| `database/` | `schema.sql`, `seed.sql` | B2 |
| `bin/` | Scripts CLI (vérification, installation de la base, hash de démo) | B1 / B2 |
| `storage/` | Base SQLite, journaux, e-mails simulés (hors `public/`, ignorés par Git) | B1 |
| `tests/` | Scripts de test rapides (smoke tests `curl`) | B1 / B2 |
| `docs/` | Contrats, modèle de données, design, recherche, recette, suivi | selon le fichier |

### B.4 Fichiers principaux

- `public/index.php` : charge l'autoload et `bootstrap.php`, appelle `Flight::start()`.
- `app/config/bootstrap.php` : fuseau horaire, config, en-têtes de sécurité, session, services, gestion d'erreurs, routes.
- `app/config/config.exemple.php` (versionné) / `config.php` (local, ignoré) : chemin de la base, `mode_debug`, durées de session, nom de l'application, devise.
- `app/config/services.php` : enregistre la connexion PDO (`Flight::register('bd', PDO::class, ...)`) avec exceptions, `FETCH_ASSOC` et `PRAGMA foreign_keys = ON`.
- `app/config/routes.php` : inclut tous les fichiers de `app/routes/`.
- `app/config/droits.php` : clé de droit → rôles autorisés. `app/config/menu.php` : entrées de menu par rôle.

### B.5 Séparation contrôleurs / modèles / vues

- **Contrôleur** : lit `Requete`, appelle `Validateur`, appelle `Autorisation` (propriété), délègue, répond. Pas de SQL. Lève des exceptions `Erreur*`.
- **Service** : règles de gestion (stock, transitions, billets), transactions (`BEGIN IMMEDIATE`), journalisation.
- **Modèle** : SQL uniquement, **requêtes préparées**, tris en **liste blanche**, retourne des tableaux associatifs.
- **Vue** : HTML + PHP d'affichage ; toute valeur affichée passe par `e()` ; aucune requête, aucune règle.
- **JS** : DOM, appels `fetch`, retours utilisateur ; aucune règle de gestion ; jamais de `innerHTML` avec des données (`textContent` ou éléments créés).

### B.6 Routes (contrat)

Règles : paramètres d'identifiant **toujours** `@id:[0-9]+` ; routes statiques (`/nouveau`) déclarées avant les routes à paramètre ; toute route protégée porte sa garde (`GardeAuthentification` + `GardeDroit('<clé>')`) ; toute route non-GET de l'API porte `GardeCsrf`.
Colonnes : `Méthode URL` → `Contrôleur::méthode` · droit · étape.

**Système et authentification (B1)**

| Route | Contrôleur::méthode | Droit | Étape |
|---|---|---|---|
| `GET /api/sante` | (fonction anonyme) → `{succes:true}` | public | B1-05 |
| `GET /inscription` | `AuthentificationControleur::afficherInscription` | invité | B1-08 |
| `POST /api/auth/inscription` | `::apiInscrire` | invité | B1-08 |
| `GET /connexion` | `::afficherConnexion` | invité | B1-09 |
| `POST /api/auth/connexion` | `::apiConnecter` | invité | B1-09 |
| `POST /api/auth/deconnexion` | `::apiDeconnecter` | connecté | B1-09 |
| `GET /mot-de-passe-oublie` | `::afficherMotDePasseOublie` | invité | B1-18 |
| `POST /api/auth/mot-de-passe-oublie` | `::apiDemanderReinitialisation` | invité | B1-18 |
| `GET /reinitialisation/@jeton` | `::afficherReinitialisation` | invité | B1-18 |
| `POST /api/auth/reinitialisation` | `::apiReinitialiser` | invité | B1-18 |

**Profil, comptes, clients, journal, corbeille (B1)**

| Route | Contrôleur::méthode | Droit | Étape |
|---|---|---|---|
| `GET /profil` | `ProfilControleur::afficher` | `profil.modifier` | B1-15 |
| `PUT /api/profil` | `::apiModifier` | `profil.modifier` | B1-15 |
| `PUT /api/profil/mot-de-passe` | `::apiChangerMotDePasse` | `profil.modifier` | B1-15 |
| `PUT /api/profil/preferences` | `::apiModifierPreferences` | `profil.modifier` | B1-15 |
| `GET /utilisateurs`, `GET /utilisateurs/@id` | `UtilisateurControleur::afficherListe`, `::afficherDetail` | `utilisateurs.gerer` | B1-10 |
| `GET /api/utilisateurs`, `GET /api/utilisateurs/@id` | `::apiLister`, `::apiDetailler` | `utilisateurs.gerer` | B1-10 |
| `PUT /api/utilisateurs/@id/role`, `PUT /api/utilisateurs/@id/statut` | `::apiChangerRole`, `::apiChangerStatut` | `utilisateurs.gerer` | B1-10 |
| `GET /clients` | `ClientControleur::afficherListe` | `clients.voir` | B1-11 |
| `GET /api/clients` | `::apiLister` | `clients.voir` | B1-11 |
| `GET /clients/@id`, `GET /api/clients/@id` | `::afficherDetail`, `::apiDetailler` | `clients.voir` | B1-12 |
| `GET /clients/nouveau`, `GET /clients/@id/modifier` | `::afficherFormulaire` | `clients.creer` / `clients.modifier` | B1-13 |
| `POST /api/clients`, `PUT /api/clients/@id` | `::apiCreer` (201), `::apiModifier` | `clients.creer` / `clients.modifier` | B1-13 |
| `DELETE /api/clients/@id` | `::apiSupprimer` | `clients.supprimer` | B1-14 |
| `GET /journal`, `GET /api/journal` | `JournalControleur::afficherListe`, `::apiLister` | `journal.voir` | B1-16 |
| `GET /corbeille`, `GET /api/corbeille?type=` | `CorbeilleControleur::afficher`, `::apiLister` | `corbeille.gerer` | B1-17 |
| `POST /api/corbeille/@type/@id/restaurer` | `::apiRestaurer` | `corbeille.gerer` | B1-17 |
| `DELETE /api/corbeille/@type/@id` | `::apiPurger` | `corbeille.purger` | B1-17 |

**Catalogue, catégories, événements, types de billet (B2)**

| Route | Contrôleur::méthode | Droit | Étape |
|---|---|---|---|
| `GET /`, `GET /catalogue` | `CatalogueControleur::afficherAccueil` | `catalogue.voir` | B2-15 |
| `GET /catalogue/@id` | `::afficherFiche` | `catalogue.voir` | B2-15 |
| `GET /api/catalogue`, `GET /api/catalogue/@id` | `::apiLister`, `::apiDetailler` | `catalogue.voir` | B2-15 |
| `GET /categories` | `CategorieControleur::afficherListe` | `categories.voir` | B2-08 |
| `GET /api/categories` (`?tout=1` pour les listes déroulantes), `GET /api/categories/@id` | `::apiLister`, `::apiDetailler` | `categories.voir` | B2-08 |
| `POST /api/categories`, `PUT /api/categories/@id`, `DELETE /api/categories/@id` | `::apiCreer`, `::apiModifier`, `::apiSupprimer` | `categories.gerer` | B2-08 |
| `GET /evenements`, `GET /api/evenements` | `EvenementControleur::afficherListe`, `::apiLister` | `evenements.voir` | B2-09 |
| `GET /evenements/@id`, `GET /api/evenements/@id` | `::afficherDetail`, `::apiDetailler` | `evenements.voir` | B2-10 |
| `GET /api/evenements/@id/disponibilites` | `::apiDisponibilites` | `evenements.voir` | B2-10 |
| `GET /evenements/nouveau`, `GET /evenements/@id/modifier` | `::afficherFormulaire` | `evenements.gerer` | B2-11 |
| `POST /api/evenements`, `PUT /api/evenements/@id`, `PUT /api/evenements/@id/statut` | `::apiCreer`, `::apiModifier`, `::apiChangerStatut` | `evenements.gerer` | B2-11, B2-12 |
| `DELETE /api/evenements/@id` | `::apiSupprimer` | `evenements.gerer` | B2-12 |
| `GET /types-billet`, `GET /api/types-billet` | `TypeBilletControleur::afficherListe`, `::apiLister` | `types_billet.voir` | B2-13 |
| `GET /types-billet/@id`, `GET /api/types-billet/@id` | `::afficherDetail`, `::apiDetailler` | `types_billet.voir` | B2-13 |
| `GET /types-billet/nouveau`, `GET /types-billet/@id/modifier` | `::afficherFormulaire` | `types_billet.gerer` | B2-14 |
| `POST /api/types-billet`, `PUT /api/types-billet/@id`, `DELETE /api/types-billet/@id` | `::apiCreer`, `::apiModifier`, `::apiSupprimer` | `types_billet.gerer` | B2-14 |

**Commandes, billets, tableau de bord (B2)**

| Route | Contrôleur::méthode | Droit | Étape |
|---|---|---|---|
| `POST /api/commandes` | `CommandeControleur::apiCreer` (201) | `commandes.creer` | B2-16 |
| `GET /commandes/nouvelle` | `::afficherFormulaire` | `commandes.creer` | B2-17 |
| `GET /commandes`, `GET /api/commandes` | `::afficherListe`, `::apiLister` | `commandes.voir` | B2-18 |
| `GET /commandes/@id`, `GET /api/commandes/@id` | `::afficherDetail`, `::apiDetailler` | `commandes.voir` | B2-18 |
| `GET /api/clients/@id/commandes` | `::apiListerParClient` | `commandes.voir` | B2-18 |
| `POST /api/commandes/@id/confirmer` | `::apiConfirmer` | `commandes.confirmer` | B2-19 |
| `POST /api/commandes/@id/annuler` | `::apiAnnuler` | `commandes.annuler` | B2-19 |
| `POST /api/commandes/@id/rembourser` | `::apiRembourser` | `commandes.rembourser` | B2-19 |
| `GET /api/commandes/@id/billets` | `BilletControleur::apiListerParCommande` | `commandes.voir` | B2-19 |
| `GET /commandes/@id/billets` | `BilletControleur::afficherImpression` | `commandes.voir` | B2-20 |
| `GET /billets/controle`, `POST /api/billets/controle` | `::afficherControle`, `::apiControler` | `billets.controler` | B2-20 |
| `PUT /api/commandes/@id`, `DELETE /api/commandes/@id` | `CommandeControleur::apiModifier`, `::apiSupprimer` | `commandes.modifier` / `commandes.supprimer` | B2-21 |
| `GET /tableau-de-bord`, `GET /api/tableau-de-bord?periode=7j\|30j\|mois` | `TableauBordControleur::afficherTableau`, `::apiDonnees` | `tableau_bord.voir` | B2-22 |

**Paramètres de liste (toutes les API de liste)** : `page`, `par_page` (10/20/50, défaut = préférence de l'utilisateur, max 100), `q`, `tri`, `ordre` (`asc`/`desc`) + filtres : clients `ville` · utilisateurs `role`, `actif` · événements `categorie_id`, `statut`, `date_min`, `date_max` · types de billet `evenement_id`, `actif`, `prix_min`, `prix_max` · commandes `statut`, `client_id`, `evenement_id`, `date_min`, `date_max`, `utilisateur_id` (gestionnaire/administrateur seulement) · journal `utilisateur_id`, `entite`, `entite_id`, `action`, `date_min`, `date_max` · catalogue `categorie_id`, `date_min`, `q`. Colonne de tri ou de filtre inconnue → **422**, jamais injectée dans le SQL.

### B.7 Requêtes AJAX avec `fetch()`

- Pages : le serveur renvoie la coque HTML (layout, titre, fil d'Ariane, conteneurs) ; un module `public/assets/js/pages/<page>.js` (chargé par `<script type="module">`) appelle l'API.
- Tout appel passe par `noyau/api.js` : en-têtes `Accept` et `Content-Type: application/json`, `X-CSRF-Token` lu dans `<meta name="csrf-token">`, conversion en `{ ok, statut, donnees, meta, message, erreur }` **sans lever d'exception sur une erreur HTTP**. `401` → redirection vers `/connexion?redirection=<page>` ; erreur réseau → message générique.
- Listes : état (page, tri, recherche, filtres) **synchronisé avec l'URL** (`history.replaceState`) ; recherche avec **délai de 300 ms** et annulation de la requête précédente (`AbortController`).
- Formulaires : soumission par `fetch`, erreurs de validation **champ par champ** (`aria-invalid`, `.invalid-feedback`), bouton désactivé pendant l'envoi, saisie conservée en cas d'erreur.
- Chaque écran gère 4 états : **chargement**, **succès**, **erreur**, **vide**.
- Après redirection, le message de succès passe par `sessionStorage` (`interface.js`).

### B.8 Format JSON, erreurs et codes HTTP

Succès :

```json
{ "succes": true, "donnees": { }, "message": "Client créé.", "meta": { } }
```

Liste (`donnees` = tableau) :

```json
{ "succes": true,
  "donnees": [ ],
  "meta": { "page": 1, "par_page": 10, "total": 123, "total_pages": 13,
            "tri": "nom", "ordre": "asc", "filtres": { "ville": "Antananarivo" } } }
```

Erreur :

```json
{ "succes": false,
  "erreur": { "code": "VALIDATION", "message": "Certains champs sont invalides.",
              "champs": { "email": "Adresse e-mail invalide." }, "reference": "E-7F3A2C" } }
```

| HTTP | `erreur.code` | Cas |
|---|---|---|
| 200 / 201 | — | Succès / création |
| 400 | `REQUETE_INVALIDE` | JSON illisible |
| 401 | `NON_AUTHENTIFIE` | Session absente ou expirée |
| 403 | `INTERDIT` ou `CSRF` | Droit manquant, jeton CSRF invalide |
| 404 | `INTROUVABLE` | Ressource ou route inexistante (aussi : commande d'autrui) |
| 405 | `METHODE_NON_AUTORISEE` | Mauvaise méthode |
| 409 | `CONFLIT` | Règle de gestion violée (stock, suppression refusée, transition interdite) |
| 422 | `VALIDATION` | Données invalides |
| 429 | `TROP_DE_TENTATIVES` | Limite de tentatives atteinte |
| 500 | `ERREUR_SERVEUR` | Erreur interne : message générique + `reference` ; détails dans `storage/logs/erreurs.log` |

Les routes hors `/api` répondent par des **pages HTML** (404, 403, 500) avec le même gabarit. Les messages sont en français clair, sans détail technique.

### B.9 Sessions et sécurité

- Cookie de session : `HttpOnly`, `SameSite=Lax`, `Secure` si HTTPS, `use_strict_mode` ; **régénération de l'identifiant** à la connexion et au changement de mot de passe ; expiration après **30 min d'inactivité** et **8 h maximum** (valeurs à justifier).
- `Session::utilisateurCourant()` recharge l'utilisateur **depuis la base à chaque requête** : un changement de rôle ou une désactivation s'applique immédiatement.
- **CSRF** : jeton en session, exposé par `<meta name="csrf-token">`, renvoyé dans `X-CSRF-Token` ; contrôlé sur toute route non-GET.
- Mots de passe : `password_hash(PASSWORD_DEFAULT)` / `password_verify` (+ `password_needs_rehash`), minimum 8 caractères.
- Connexion : message unique « Adresse e-mail ou mot de passe incorrect » ; vérification factice pour un e-mail inconnu (temps de réponse comparable) ; **5 échecs / 15 min** par e-mail et adresse IP → 429 ; paramètre `redirection` accepté seulement s'il commence par `/` et pas par `//`.
- SQL : **requêtes préparées uniquement** ; colonnes de tri/recherche en liste blanche ; caractères `%` et `_` échappés dans les recherches.
- XSS : `e()` dans les vues, `textContent` en JS. En-têtes : `X-Content-Type-Options: nosniff`, `X-Frame-Options: DENY`, `Referrer-Policy: same-origin`.
- `config.php`, `.sqlite`, journaux et e-mails simulés ne sont **jamais** versionnés.

### B.10 Modèle de données (SQLite)

Conventions : tables au singulier en `snake_case` français ; clé primaire `id INTEGER PRIMARY KEY AUTOINCREMENT` ; clés étrangères `<table>_id` ; dates en texte `YYYY-MM-DD HH:MM:SS` (heure locale, fournie par PHP) ; booléens `0/1` ; `PRAGMA foreign_keys = ON`.

| Table | Colonnes principales (NN = NOT NULL) |
|---|---|
| `utilisateur` | nom NN, prenom NN, email NN UNIQUE NOCASE, mot_de_passe_hache NN, role NN CHECK(`utilisateur`,`gestionnaire`,`administrateur`) défaut `utilisateur`, actif NN défaut 1, elements_par_page NN CHECK(10,20,50) défaut 10, notifications_actives NN défaut 1, cree_le NN, modifie_le |
| `tentative_connexion` | email NN, adresse_ip NN, reussie NN, tentee_le NN ; index (email, tentee_le) |
| `jeton_reinitialisation` | utilisateur_id FK NN, jeton_hache NN UNIQUE, expire_le NN, utilise_le, cree_le NN |
| `client` | nom NN, prenom NN, email (index unique **partiel** si non supprimé et non nul), telephone, ville, notes, cree_par FK utilisateur NN, cree_le NN, modifie_le, supprime_le |
| `categorie` | nom NN UNIQUE NOCASE, description, cree_le NN |
| `evenement` | categorie_id FK NN `RESTRICT`, titre NN, description, lieu NN, ville, date_debut NN, date_fin (CHECK ≥ date_debut), capacite_totale NN CHECK > 0, statut NN CHECK(`brouillon`,`publie`,`annule`,`termine`) défaut `brouillon`, cree_par FK NN, cree_le NN, modifie_le, supprime_le |
| `type_billet` (= « Product ») | evenement_id FK NN `RESTRICT`, nom NN, description, prix NN CHECK ≥ 0 (Ariary), quota NN CHECK > 0, actif NN défaut 1, cree_le NN, modifie_le, supprime_le ; index unique partiel (evenement_id, nom) si non supprimé |
| `commande` (= « Order ») | reference NN UNIQUE (`CMD-AAAA-NNNNNN`, générée dans la transaction), client_id FK NN `RESTRICT`, utilisateur_id FK NN `RESTRICT`, statut NN CHECK(`en_attente`,`confirmee`,`annulee`,`remboursee`) défaut `en_attente`, montant_total NN CHECK ≥ 0, mode_paiement CHECK(`especes`,`mobile_money`,`carte`) (nul avant confirmation), cle_idempotence UNIQUE, cree_le NN, confirmee_le, annulee_le, modifie_le, supprime_le |
| `ligne_commande` (= « OrderLine ») | commande_id FK NN `CASCADE`, type_billet_id FK NN `RESTRICT`, quantite NN CHECK 1..10, prix_unitaire NN CHECK ≥ 0, sous_total NN ; UNIQUE(commande_id, type_billet_id) |
| `billet` | ligne_commande_id FK NN `CASCADE`, code NN UNIQUE (`BIL-` + 12 caractères hexadécimaux issus de `random_bytes`), statut NN CHECK(`valide`,`utilise`,`annule`) défaut `valide`, utilise_le, utilise_par FK utilisateur, cree_le NN |
| `journal_audit` (= « AuditLog ») | utilisateur_id FK `SET NULL`, action NN, entite NN, entite_id, details (JSON texte), adresse_ip, cree_le NN ; index (entite, entite_id) |

Relations : `categorie 1—N evenement` · `evenement 1—N type_billet` · `client 1—N commande` · `utilisateur 1—N commande` · `commande 1—N ligne_commande` · `type_billet 1—N ligne_commande` · `ligne_commande 1—N billet` · `utilisateur 1—N journal_audit` · `utilisateur 1—N jeton_reinitialisation`.
Index à créer sur toutes les clés étrangères et sur les colonnes de tri/recherche/filtre usuelles.

**Correspondance avec les entités du cahier** : User → `utilisateur` · Customer → `client` · Category → `categorie` · Product → `type_billet` (rattaché à `evenement`) · Order → `commande` · OrderLine → `ligne_commande` · AuditLog → `journal_audit`. Tables ajoutées par le thème : `evenement`, `billet`, `tentative_connexion`, `jeton_reinitialisation`.

---

## C. Arborescence finale complète

Chaque fichier porte l'étape qui le crée (et, entre parenthèses, celles qui le complètent). `[local]` = non versionné.

```
BilleterieApp/
├── AGENTS.md                         # C-01  consignes pour OpenCode/Codex (renvoie à ce plan)
├── CONTRIBUTING.md                   # C-01  règles de travail (branches, commits, revues)
├── README.md                         # C-01 (I-02, I-07)  installation, lancement, comptes de démo
├── PLAN_PROJET.md                    # C-01  ce document
├── .gitignore                        # C-01
├── composer.json / composer.lock     # B1-01 (B1-05 : autoload "files")
├── app/
│   ├── config/
│   │   ├── bootstrap.php             # B1-01 (B1-04, B1-05, B1-07)
│   │   ├── config.exemple.php        # B1-01
│   │   ├── config.php                # [local] copie de config.exemple.php
│   │   ├── services.php              # B1-04  connexion PDO
│   │   ├── routes.php                # B1-01  inclut app/routes/*.php
│   │   ├── droits.php                # B1-02  clé de droit → rôles
│   │   └── menu.php                  # B1-02  menu par rôle
│   ├── routes/
│   │   ├── systeme.php               # B1-05  /api/sante
│   │   ├── authentification.php      # B1-08 (B1-09, B1-18)
│   │   ├── profil.php                # B1-15
│   │   ├── utilisateurs.php          # B1-10
│   │   ├── clients.php               # B1-11 (B1-12, B1-13, B1-14)
│   │   ├── journal.php               # B1-16
│   │   ├── corbeille.php             # B1-17
│   │   ├── categories.php            # B2-08
│   │   ├── evenements.php            # B2-09 (B2-10, B2-11, B2-12)
│   │   ├── types_billet.php          # B2-13 (B2-14)
│   │   ├── catalogue.php             # B2-15
│   │   ├── commandes.php             # B2-16 (B2-17, B2-18, B2-19, B2-21)
│   │   ├── billets.php               # B2-20
│   │   └── tableau_bord.php          # B2-22
│   ├── controllers/
│   │   ├── AuthentificationControleur.php   # B1-08 (B1-09, B1-18)
│   │   ├── ProfilControleur.php             # B1-15
│   │   ├── UtilisateurControleur.php        # B1-10
│   │   ├── ClientControleur.php             # B1-11 (B1-12 à B1-14)
│   │   ├── JournalControleur.php            # B1-16
│   │   ├── CorbeilleControleur.php          # B1-17
│   │   ├── CategorieControleur.php          # B2-08
│   │   ├── EvenementControleur.php          # B2-09 (B2-10 à B2-12)
│   │   ├── TypeBilletControleur.php         # B2-13 (B2-14)
│   │   ├── CatalogueControleur.php          # B2-15
│   │   ├── CommandeControleur.php           # B2-16 (B2-17 à B2-19, B2-21)
│   │   ├── BilletControleur.php             # B2-19 (B2-20)
│   │   └── TableauBordControleur.php        # B2-22
│   ├── services/
│   │   ├── JournalService.php               # B1-05
│   │   ├── AuthentificationService.php      # B1-08 (B1-09, B1-18)
│   │   ├── CourrielService.php              # B1-18
│   │   ├── StockService.php                 # B2-10
│   │   ├── CommandeService.php              # B2-16 (B2-19, B2-21)
│   │   ├── BilletService.php                # B2-19
│   │   └── TableauBordService.php           # B2-22
│   ├── models/
│   │   ├── BaseModele.php                   # B1-04
│   │   ├── JournalAuditModele.php           # B1-05 (B1-16)
│   │   ├── UtilisateurModele.php            # B1-07 (B1-08, B1-10, B1-15)
│   │   ├── TentativeConnexionModele.php     # B1-09
│   │   ├── JetonReinitialisationModele.php  # B1-18
│   │   ├── ClientModele.php                 # B1-11 (B1-12 à B1-14)
│   │   ├── CategorieModele.php              # B2-08
│   │   ├── EvenementModele.php              # B2-09 (B2-10 à B2-12)
│   │   ├── TypeBilletModele.php             # B2-13 (B2-14)
│   │   ├── CommandeModele.php               # B2-16 (B2-18, B2-21)
│   │   ├── LigneCommandeModele.php          # B2-16
│   │   └── BilletModele.php                 # B2-19 (B2-20)
│   ├── middlewares/
│   │   ├── GardeAuthentification.php        # B1-07
│   │   ├── GardeInvite.php                  # B1-07
│   │   ├── GardeDroit.php                   # B1-07
│   │   └── GardeCsrf.php                    # B1-07
│   ├── utils/
│   │   ├── aides.php                        # B1-05  fonction e() (échappement)
│   │   ├── ReponseJson.php                  # B1-05
│   │   ├── Validateur.php                   # B1-05
│   │   ├── Requete.php                      # B1-05
│   │   ├── Pagination.php                   # B1-05
│   │   ├── Vue.php                          # B1-05 (B1-07)
│   │   ├── GestionnaireErreurs.php          # B1-05
│   │   ├── Session.php                      # B1-07
│   │   ├── Csrf.php                         # B1-07
│   │   ├── Autorisation.php                 # B1-07
│   │   └── Formateur.php                    # B2-06
│   ├── erreurs/
│   │   ├── ExceptionMetier.php              # B1-05
│   │   ├── ErreurValidation.php             # B1-05
│   │   ├── ErreurNonAuthentifie.php         # B1-05
│   │   ├── ErreurInterdit.php               # B1-05
│   │   ├── ErreurIntrouvable.php            # B1-05
│   │   ├── ErreurConflit.php                # B1-05
│   │   └── ErreurTropDeTentatives.php       # B1-05
│   └── views/
│       ├── provisoire.php                   # B1-01 (supprimé en B2-15)
│       ├── layouts/
│       │   ├── principal.php                # B1-01 (provisoire) → B2-06
│       │   └── invite.php                   # B2-06
│       ├── partiels/                        # B2-06
│       │   ├── navbar.php
│       │   ├── fil_ariane.php
│       │   ├── pagination.php
│       │   ├── etat_vide.php
│       │   ├── chargement.php
│       │   └── modale_confirmation.php
│       ├── erreurs/                         # B1-05 (restylées en B2-06)
│       │   ├── 403.php
│       │   ├── 404.php
│       │   └── 500.php
│       ├── authentification/
│       │   ├── inscription.php              # B1-08
│       │   ├── connexion.php                # B1-09
│       │   ├── mot_de_passe_oublie.php      # B1-18
│       │   └── reinitialisation.php         # B1-18
│       ├── profil/index.php                 # B1-15
│       ├── utilisateurs/{liste,detail}.php  # B1-10
│       ├── clients/liste.php                # B1-11
│       ├── clients/detail.php               # B1-12 (B1-16)
│       ├── clients/formulaire.php           # B1-13
│       ├── journal/liste.php                # B1-16
│       ├── journal/historique.php           # B1-16  partiel inclus par les fiches
│       ├── corbeille/index.php              # B1-17
│       ├── categories/{liste,formulaire}.php          # B2-08
│       ├── evenements/liste.php             # B2-09
│       ├── evenements/detail.php            # B2-10 (I-05)
│       ├── evenements/formulaire.php        # B2-11
│       ├── types_billet/liste.php           # B2-13
│       ├── types_billet/detail.php          # B2-13 (I-05)
│       ├── types_billet/formulaire.php      # B2-14
│       ├── catalogue/{accueil,fiche}.php    # B2-15
│       ├── commandes/formulaire.php         # B2-17 (B2-21)
│       ├── commandes/liste.php              # B2-18
│       ├── commandes/detail.php             # B2-18 (B2-19, B2-21, I-05)
│       ├── billets/impression.php           # B2-20
│       ├── billets/controle.php             # B2-20
│       └── tableau_bord/index.php           # B2-22
├── public/
│   ├── index.php                            # B1-01
│   ├── .htaccess                            # B1-01
│   └── assets/
│       ├── css/
│       │   ├── application.css              # B2-06 (B2-20 : styles d'impression)
│       │   └── pages/                       # styles propres à une page (B1 ou B2, un fichier par page)
│       ├── img/{logo.svg,favicon.ico}       # B2-06
│       ├── vendor/bootstrap/{css/bootstrap.min.css,js/bootstrap.bundle.min.js}   # B2-06
│       └── js/
│           ├── noyau/
│           │   ├── api.js                   # B1-06
│           │   ├── formulaire.js            # B1-06
│           │   ├── interface.js             # B2-06
│           │   ├── url.js                   # B2-07
│           │   ├── liste.js                 # B2-07
│           │   └── graphique.js             # B2-22
│           └── pages/
│               ├── authentification.js      # B1-08 (B1-09, B1-18)
│               ├── profil.js                # B1-15
│               ├── utilisateurs.js          # B1-10
│               ├── clients.js               # B1-11 (B1-12 à B1-14)
│               ├── journal.js               # B1-16
│               ├── historique.js            # B1-16
│               ├── corbeille.js             # B1-17
│               ├── categories.js            # B2-08
│               ├── evenements.js            # B2-09 (B2-10 à B2-12)
│               ├── types_billet.js          # B2-13 (B2-14)
│               ├── catalogue.js             # B2-15
│               ├── commandes.js             # B2-17 (B2-18, B2-19, B2-21)
│               ├── billets.js               # B2-20
│               └── tableau_bord.js          # B2-22
├── database/
│   ├── schema.sql                           # B2-02
│   └── seed.sql                             # B2-03
├── bin/
│   ├── verifier_environnement.php           # C-02
│   ├── installer_base.php                   # B2-02
│   └── generer_hash.php                     # B2-03
├── storage/                                 # contenu ignoré par Git (.gitkeep versionnés)
│   ├── base/                                # billetterie.sqlite
│   ├── logs/                                # erreurs.log
│   └── courriels/                           # e-mails simulés (B1-18)
├── tests/
│   ├── smoke_b1.sh                          # B1-05 (complété à chaque étape B1)
│   ├── smoke_b2.sh                          # B2-06 (complété à chaque étape B2)
│   └── lancer_tous.sh                       # I-01
└── docs/
    ├── Flightphp-Avancement-20260712.md     # C-01 (mis à jour aux étapes C/I)
    ├── sujet/                               # PDF du professeur (référence, copies)
    │   ├── Cahier_des_charges_application.pdf
    │   └── Besoins_fondamentaux_application.pdf
    ├── contrat_api.md                       # C-03
    ├── droits_par_role.md                   # B1-02
    ├── modele_donnees.md                    # B2-01
    ├── demonstration.md                     # I-06
    ├── recette.md                           # I-06
    ├── NOTE_DE_RECHERCHE.md                 # I-07
    ├── recherche/
    │   ├── recherche_b1.md                  # B1-02 (B1-19)
    │   └── recherche_b2.md                  # B2-04 (B2-23)
    └── design/
        ├── personas_parcours.md             # B1-02
        ├── architecture_information.md      # B1-02
        ├── charte_graphique.md              # B2-04
        ├── design_system.md                 # B2-04 (B2-06)
        ├── test_utilisateur.md              # B1-20
        └── maquettes/{b1/,b2/}              # B1-03 / B2-05
```

---

## D. Répartition du travail

### D.1 Principes

- **Binôme 1 = Johny-olivier (Membre 1)** · **Binôme 2 = Membre 2**.
- Découpage par **domaines complets** (route + contrôleur + service + modèle + vue + JS). Un fichier a **un seul propriétaire**.
- Charge équilibrée : B1 porte la **sécurité et l'accès** (sessions, rôles, comptes, clients, journal, corbeille) et l'**intégration** ; B2 porte le **modèle de données, le design, le front commun et le métier billetterie** (événements, stock, commandes, billets, tableau de bord).
- Le travail en parallèle commence après **C-03 (gel des contrats)**.

### D.2 Binôme 1 — « Accès, sécurité, clients, comptes »

**Responsabilités** : environnement et squelette FlightPHP ; PDO et classe de base des modèles ; utilitaires de réponse/validation/erreurs ; `api.js` et `formulaire.js` ; sessions, CSRF, gardes, droits ; inscription, connexion, mot de passe oublié ; comptes (administration), profil ; clients ; journal et corbeille ; droits, menu, personas ; maquettes de ses écrans ; note de recherche (12 pistes : Authentification ×2, Autorisation ×2, Navigation ×2, Suppression ×2, Profil, Comprendre l'utilisateur, Structurer l'information, Prototyper et tester) ; test utilisateur ; **intégration finale et fusions `dev → main`**.
**Étapes** : C-01, C-02, C-03 (exécution), B1-01 à B1-20, I-01 à I-07 (pilotage).
**Fichiers propres** : tout `app/config/`, `app/middlewares/`, `app/erreurs/`, `app/utils/` (sauf `Formateur.php`), les fichiers B1 de l'arborescence, `composer.json`, `README.md`, `AGENTS.md`, `CONTRIBUTING.md`, `bin/verifier_environnement.php`, `storage/`.

### D.3 Binôme 2 — « Données, design, billetterie »

**Responsabilités** : modèle de données, schéma SQL, installation de la base, données de démonstration ; charte graphique, design system, maquettes, gabarits, CSS, composants JS (`interface.js`, `liste.js`, `url.js`, `graphique.js`) ; catégories ; événements ; types de billet ; catalogue public ; commandes (création sous transaction, saisie, liste/fiche, confirmation/annulation/remboursement, modification/suppression) ; billets (émission, impression, contrôle) ; tableau de bord ; note de recherche (15 pistes : Liste ×2, Détail ×2, Formulaire ×2, Tableau de bord ×2, Retour utilisateur ×2, Identité visuelle, Mise en forme, Couleur et accessibilité, Composants cohérents, Retour visuel et états) ; **recette** (checklist H, script de démonstration).
**Étapes** : B2-01 à B2-23 ; C-01/C-02/C-03 (relecture et validation) ; I-xx (participation, recette en I-06).
**Fichiers propres** : `database/`, `bin/installer_base.php`, `bin/generer_hash.php`, `public/assets/` (sauf `api.js`, `formulaire.js`), `app/views/layouts/`, `app/views/partiels/`, `app/utils/Formateur.php`, les fichiers B2 de l'arborescence, `docs/design/` (sauf fichiers B1), `docs/modele_donnees.md`, `docs/recette.md`.

### D.4 Éléments communs à fixer dès le début (C-01 à C-03)

Structure du dépôt et de l'application (sections B et C) · conventions (E) · règles Git (F) · **schéma de base** (B.10) · **droits et menu** (A.3) · **routes et paramètres de liste** (B.6) · **format JSON et codes d'erreur** (B.8) · **signatures PHP/JS** (D.5) · règles de gestion (A.6). Après C-03, toute modification passe par une **issue `contrat`** validée par les deux et reportée dans `docs/contrat_api.md` **et** ce plan.

### D.5 Contrats d'interface (signatures)

**PHP** (noms en français ; `before`/`after` des gardes imposés par Flight)

| Élément | Signature | Fournisseur |
|---|---|---|
| `ReponseJson` | `succes(mixed $donnees = null, string $message = '', int $statut = 200, array $meta = []): void` · `liste(array $lignes, array $meta): void` · `erreur(string $code, string $message, int $statut, array $champs = []): void` | B1-05 |
| `Validateur` | `valider(array $entree, array $regles): array` → `['valide'=>bool,'erreurs'=>[champ=>message],'donnees'=>[...]]` · `exiger(array $entree, array $regles): array` (lève `ErreurValidation`). Règles : `requis`, `optionnel`, `texte:min,max`, `email`, `telephone`, `entier:min,max`, `date`, `dans:a,b,c` | B1-05 |
| `Requete` | `corps(): array` (JSON ou formulaire) · `parametre(string $nom, mixed $defaut = null)` · `entierId(mixed $valeur): int` | B1-05 |
| `Pagination` | `depuisRequete(array $colonnesTriables, string $triParDefaut): array` → `page, par_page, decalage, tri, ordre` · `meta(int $total, array $pagination, array $filtres = []): array` | B1-05 |
| `Vue` | `afficher(string $vue, array $donnees = [], array $options = []): void` (options : `titre`, `styles`, `scripts`, `layout`, `fil_ariane`) · `partiel(string $nom, array $donnees = []): void` ; variables toujours fournies aux vues : `$utilisateur`, `$csrf`, `$menu` | B1-05 (B1-07) |
| `Session` | `utilisateurCourant(): ?array` (`id, nom, prenom, email, role, elements_par_page`) · `ouvrir(array $utilisateur): void` · `fermer(): void` | B1-07 |
| `Autorisation` | `peut(string $droit, ?array $utilisateur = null): bool` · `exiger(string $droit): void` (lève `ErreurNonAuthentifie` / `ErreurInterdit`) | B1-07 |
| `JournalService` | `enregistrer(string $action, string $entite, ?int $entiteId, array $details = []): void` | B1-05 |
| `BaseModele` | propriétés `$table`, `$colonnesTriables`, `$colonnesRecherche`, `$suppressionLogique` ; méthodes `trouverParId(int $id, bool $inclureSupprimes = false): ?array`, `creer(array $donnees): int`, `modifier(int $id, array $donnees): void`, `supprimerLogiquement(int $id): void`, `restaurer(int $id): void`, `purger(int $id): void`, `listerSupprimes(array $pagination): array`, `compterSupprimes(): int`. Chaque modèle ajoute `lister(array $filtres, array $pagination): array` et `compter(array $filtres): int` | B1-04 |
| `Formateur` | `ariary(int $montant): string` · `date(string $d): string` · `dateHeure(string $d): string` · `libelleStatut(string $type, string $statut): string` | B2-06 |

**JavaScript** (modules ES)

| Module | Exports | Fournisseur |
|---|---|---|
| `noyau/api.js` | `appeler(methode, url, { corps, requete, signal })` → `Promise<{ ok, statut, donnees, meta, message, erreur }>` ; raccourcis `obtenir(url, requete, signal)`, `creer(url, corps)`, `modifier(url, corps)`, `supprimer(url)` | B1-06 |
| `noyau/formulaire.js` | `gererFormulaire(formulaire, { methode, url, transformer, apresSucces })` : soumission, erreurs par champ, bouton désactivé, `aria-live` | B1-06 |
| `noyau/interface.js` | `afficherSucces(msg)`, `afficherErreur(msg, reference)`, `afficherChargement(element, actif)`, `afficherEtatVide(element, msg)`, `confirmer({ titre, message, libelleAction })` → `Promise<boolean>`, `notifierApresRedirection(type, msg)` | B2-06 |
| `noyau/url.js` | `lireParametres()`, `ecrireParametres(objet)` | B2-07 |
| `noyau/liste.js` | `creerListe({ conteneur, urlApi, colonnes, filtres, rendreLigne, messageVide, parPageDefaut })` → `{ recharger() }` | B2-07 |
| `noyau/graphique.js` | `dessinerBarres(conteneur, donnees, options)` | B2-22 |

### D.6 Dépendances et points de synchronisation

| Point | Quand | Responsable | Contenu |
|---|---|---|---|
| **C-03** Gel des contrats | après B1-02 et B2-02 | B1 exécute, B2 valide | `docs/contrat_api.md`, tag `contrats-v1` |
| **I-01** Socle | après B1-07 et B2-07 | B1 | socle PHP + base + gabarit + composants |
| **I-02** Niveau 1 | après B1-10, B1-14, B2-08 à B2-15 | B1 | accès, clients, référentiels, jalon du suivi |
| **I-03** Commandes | après B2-20 | B1 | client ↔ commande ↔ billets |
| **I-04** Niveau 2 | après B2-21, B2-22, B1-15, B1-16 | B1 | tableau de bord, profil, préférences |
| **I-05** Niveau 3 | après B1-17, B1-18 | B1 | corbeille, journal, historique, réinitialisation |
| **I-06** Recette | après B1-19, B1-20, B2-23 | **B2** | checklist H, démonstration, corrections |
| **I-07** Livraison | après I-06 | **B1** | README final, note, suivi, tag `v1.0.0` |

Dépendances croisées à surveiller : B2 attend `api.js`/`formulaire.js`/`Vue`/gardes (B1) ; B1 attend le schéma/seed (B2), le gabarit et `liste.js` (B2) ; B2-08 et suivantes attendent la connexion (B1-09) ; B1-17 attend les suppressions logiques de B2 ; le bloc « commandes » de la fiche client (B1-12) s'active quand B2-18 existe.

### D.7 Intégration finale

**Binôme 1** est responsable de l'**intégration** (fusions `dev`, tests d'ensemble, README, tag `v1.0.0`, `main`). **Binôme 2** est responsable de la **recette** (checklist H) et du script de démonstration. Les deux relisent les Pull Requests de l'autre.

---

## E. Conventions de développement

### E.1 Langue et nommage du code

Tout ce qui est **métier** est en **français** : classes, méthodes, variables, fonctions, commentaires, libellés, messages. **Exceptions** (non traduits) : noms imposés par PHP, FlightPHP (`Flight::route`, `before`, `after`, `halt`, `notFound`…), PDO, Bootstrap (classes `btn`, `col-md-6`…), JavaScript natif (`fetch`, `addEventListener`…), CSS, SQL, HTTP.
**Pas d'accents** dans les identifiants, noms de fichiers, URLs, clés JSON et noms de colonnes ; accents autorisés dans les libellés, messages et commentaires.

| Élément | Convention | Exemples |
|---|---|---|
| Classes PHP | PascalCase français + suffixe de rôle | `ClientControleur`, `CommandeService`, `ClientModele`, `GardeDroit`, `ErreurConflit` |
| Méthodes / fonctions | camelCase, verbe français | `ajouterBillet()`, `rechercherEvenement()`, `validerReservation()`, `emettreBillets()` |
| Pages / API | préfixes `afficher…` / `api…` | `afficherListe()`, `apiCreer()` |
| Accesseurs éventuels | `get`/`set` conservés + nom français | `getNom()`, `setPrenom()` |
| Variables PHP/JS | camelCase français | `$nombreBillets`, `placesRestantes` |
| Constantes | MAJUSCULES_SNAKE | `MAX_BILLETS_PAR_LIGNE` |
| Fichiers PHP de classe | = nom de la classe | `ClientControleur.php` |
| Vues, routes (fichiers), JS | snake_case | `types_billet/liste.php`, `tableau_bord.js` |
| Namespaces | `App\Controllers`, `App\Models`, `App\Services`, `App\Middlewares`, `App\Utils`, `App\Erreurs` (mappés dans `composer.json` vers les dossiers en minuscules) | — |
| Classes CSS / id | kebab-case français, préfixe de composant | `.carte-evenement`, `#liste-clients`, `data-action="supprimer"` |

### E.2 SQL

Tables au singulier snake_case ; colonnes snake_case ; `id` clé primaire ; FK `<table>_id` ; dates `*_le` ; booléens `actif`, `…_actives` ; mots-clés SQL en MAJUSCULES ; **une requête = une requête préparée** (`:parametre` nommés) ; jamais de concaténation de valeur ; contraintes `CHECK`, `UNIQUE`, `FOREIGN KEY` déclarées dans `schema.sql` ; index nommés `idx_<table>_<colonnes>`.

### E.3 Routes et API

URLs en minuscules, ASCII, kebab-case, noms au pluriel : `/types-billet`, `/mot-de-passe-oublie`, `/tableau-de-bord`. Pages : `GET` uniquement. API : préfixe `/api`, verbes HTTP sémantiques (`GET` lecture, `POST` création/action, `PUT` modification, `DELETE` suppression). Actions métier : `POST /api/<ressource>/@id/<action>` (ex. `confirmer`). Aucune route ne contient de verbe pour du CRUD simple.

### E.4 Réponses JSON et gestion des erreurs

Format et codes : B.8. Clés JSON en snake_case français. Les contrôleurs **lèvent** `ErreurValidation`, `ErreurNonAuthentifie`, `ErreurInterdit`, `ErreurIntrouvable`, `ErreurConflit`, `ErreurTropDeTentatives` ; `GestionnaireErreurs` les convertit en JSON (si l'URL commence par `/api`) ou en page HTML. Toute autre exception → 500 générique, journalisée avec une **référence** (`E-XXXXXX`) affichée à l'utilisateur. Messages utilisateur : français clair, jamais de trace ni de SQL.

### E.5 Présentation et organisation du code

`declare(strict_types=1);` ; PSR-12 (4 espaces) ; une classe par fichier ; méthodes courtes (≈ 40 lignes max) ; commentaires en français qui expliquent le **pourquoi** ; pas de code mort, pas de `var_dump`/`console.log` committés ; aucune valeur « magique » (constantes ou config) ; HTML sémantique, `lang="fr"`, `<label>` pour chaque champ, focus visible, statuts signalés par **texte + icône** (jamais la couleur seule), messages d'erreur/succès dans une zone `aria-live` ; JS : modules ES, `const`/`let`, pas de `var`, pas de JavaScript en ligne dans les vues.

---

## F. Organisation Git et GitHub

### F.1 Branches

- `main` : version stable et livrable. Jamais de commit direct (sauf le tout premier commit de C-01). Fusionnée depuis `dev` uniquement par I-07 (et aux jalons).
- `dev` : intégration continue. Reçoit les fusions des branches de fonctionnalité.
- `feature/b1-<étape>-<sujet>` et `feature/b2-<étape>-<sujet>` : **une branche par étape**, créée depuis `dev` à jour. Ex. : `feature/b1-11-clients-liste`, `feature/b2-16-commande-creation`.

### F.2 Cycle de travail d'une étape

1. `git switch dev && git pull` puis `git switch -c feature/b1-11-clients-liste`.
2. Faire l'étape (seulement ses fichiers), exécuter ses vérifications.
3. `git add` des fichiers de l'étape uniquement (`git status` : aucun fichier parasite).
4. **Un commit par étape**, avec le **message exact** de la section G (si plusieurs commits intermédiaires, les regrouper : « Squash and merge » avec le message exact).
5. `git push -u origin <branche>` → **Pull Request vers `dev`**.
6. Relecture par l'autre membre (checklist F.4) → fusion par **« Squash and merge »**.
7. Supprimer la branche fusionnée ; `git switch dev && git pull`.

### F.3 Messages de commit

Français clair, verbe à l'infinitif, ≤ ~60 caractères, sans jargon. Exemples : `Initialiser la structure du projet`, `Créer le système d'authentification`, `Ajouter la gestion des événements`, `Implémenter la réservation des billets`, `Corriger la validation des formulaires`. Corrections hors étape : `Corriger <ce qui était faux>`. Mise à jour du suivi : `Mettre à jour le suivi d'avancement`.

### F.4 Avant un commit ou une fusion

- Les vérifications de l'étape passent ; `php -l` sans erreur ; `tests/smoke_b*.sh` sans régression.
- `git status` : ni `config.php`, ni `.sqlite`, ni journaux, ni `vendor/`.
- Pas de `var_dump`, `console.log`, secret, TODO oublié ; pas de fichier hors périmètre.
- Revue de la PR : l'autre membre vérifie périmètre (fichiers autorisés), conventions (E), droits côté serveur, absence de SQL concaténé, messages en français.

### F.5 Conflits et règles collectives

- Un fichier = un propriétaire (D.2/D.3) : les conflits doivent être rares. Fichiers à risque : `docs/Flightphp-Avancement-20260712.md` (modifié **uniquement** par les étapes C/I et par « Mettre à jour le suivi d'avancement », toujours après `git pull`), `tests/smoke_*.sh` (un fichier par binôme).
- Conflit : `git pull --rebase origin dev` ; résoudre **avec l'autre membre** ; en cas de doute le **propriétaire du fichier** tranche ; relancer les tests ; ne jamais `git push --force` sur `main` ou `dev`.
- `composer.json` et `README.md` : B1 seul (B2 demande par issue).
- Revue croisée : chaque membre relit au moins une PR de l'autre par vague et doit pouvoir **présenter** les écrans de l'autre (exigence du cahier).
- Tags : `contrats-v1` (C-03), `jalon-socle` (I-01), `jalon-niveau-1` (I-02), `jalon-niveau-2` (I-04), `jalon-niveau-3` (I-05), `v1.0.0` (I-07).

---

## G. Plan de développement étape par étape

Identifiants : `C-xx` commun · `B1-xx` Binôme 1 · `B2-xx` Binôme 2 · `I-xx` intégration. Gabarit de chaque étape : binôme · objectif · instructions · fichiers · dépendances · résultat attendu · vérifications · commit.

### G.0 Vue chronologique

| Vague | Binôme 1 | Binôme 2 | Synchronisation |
|---|---|---|---|
| 0 | C-01, C-02 | C-01 (valide), C-02 | — |
| 1 | B1-01, B1-02, B1-03 puis **B1-04** (après B2-03) | B2-01, B2-02, B2-03, B2-04, B2-05 | **C-03** (après B1-02 et B2-02) |
| 2 | B1-05, B1-06, B1-07 | B2-06, B2-07 | **I-01** |
| 3 | B1-08, B1-09, B1-10, B1-11 à B1-14 | B2-08 à B2-15 | **I-02** |
| 4 | B1-15, B1-16 | B2-16 à B2-20 | **I-03** |
| 5 | B1-17, B1-18 | B2-21, B2-22 | **I-04**, **I-05** |
| 6 | B1-19, B1-20 | B2-23 | **I-06**, **I-07** |

---

### G.1 Étapes communes

#### C-01 — Initialiser le dépôt et les règles de travail
- **Binôme :** les deux (B1 exécute, B2 valide l'accès et relit).
- **Objectif :** dépôt GitHub partagé, branches `main`/`dev`, règles écrites.
- **Instructions :** créer le dépôt privé `BilleterieApp`, ajouter B2 comme collaborateur ; `git init` (branche `main`). Créer : `PLAN_PROJET.md` (ce document), `README.md` minimal (nom, thème, binôme, « installation : à compléter »), `.gitignore` (`vendor/`, `app/config/config.php`, `storage/base/*.sqlite`, `storage/logs/*`, `storage/courriels/*` avec exception `.gitkeep`, `.env`, `.idea/`, `.vscode/`, `*.log`), `AGENTS.md` (résumé de la section 0 + chemin vers ce plan), `CONTRIBUTING.md` (résumé de E et F), dossier `storage/{base,logs,courriels}/.gitkeep`, copie de `Flightphp-Avancement-20260712.md` dans `docs/` **sans changer sa structure** (remplir l'identité, le contexte, le nom du projet, l'adresse du dépôt ; cocher l'étape 1). Premier commit sur `main`, créer `dev`, activer la protection de branche (PR obligatoire) si possible. B2 clone et pousse une branche d'essai.
- **Fichiers :** `PLAN_PROJET.md`, `README.md`, `.gitignore`, `AGENTS.md`, `CONTRIBUTING.md`, `storage/**/.gitkeep`, `docs/Flightphp-Avancement-20260712.md`.
- **Dépendances :** aucune.
- **Résultat attendu :** les deux membres ont le dépôt, `main` et `dev` existent, les règles sont écrites.
- **Vérifications :** `git branch -a` montre `main` et `dev` ; `git check-ignore -v vendor app/config/config.php storage/base/x.sqlite` répond pour chacun ; B2 pousse sa branche d'essai.
- **Commit :** `Initialiser le dépôt et les règles de travail`

#### C-02 — Vérifier l'environnement
- **Binôme :** les deux (B1 écrit le script, B2 l'exécute ; chacun sur sa machine).
- **Objectif :** environnements comparables (PHP, Composer, `pdo_sqlite`).
- **Instructions :** installer PHP ≥ 8.2 (extensions `pdo_sqlite`, `sqlite3`, `mbstring`, `json`), Composer 2. Écrire `bin/verifier_environnement.php` : affiche la version de PHP, la présence de chaque extension (équivalent de `php -m`), l'écriture possible dans `storage/*`, et conclut « OK » ou liste les manques (code de sortie ≠ 0 si manque). Compléter l'étape 2 du fichier de suivi (versions des deux membres, difficultés).
- **Fichiers :** `bin/verifier_environnement.php`, `docs/Flightphp-Avancement-20260712.md`.
- **Dépendances :** C-01.
- **Résultat attendu :** le script répond « OK » chez les deux.
- **Vérifications :** `php bin/verifier_environnement.php` (code de sortie 0) ; `php -m | grep -i sqlite` ; `composer --version`.
- **Commit :** `Ajouter le script de vérification de l'environnement`

#### C-03 — Figer les contrats entre les deux binômes
- **Binôme :** les deux (B1 exécute, B2 valide).
- **Objectif :** document unique des contrats pour que les deux travaillent en parallèle sans surprise.
- **Instructions :** créer `docs/contrat_api.md` en reprenant **tel quel** : la table des routes (B.6), les paramètres de liste, le format JSON et les codes (B.8), les clés de droit (A.3), les signatures PHP/JS (D.5) et le schéma (B.10). Relecture croisée par PR ; poser le tag `contrats-v1` après fusion. Rappeler en tête du fichier la procédure de changement (issue `contrat`, validation des deux, mise à jour de ce plan).
- **Fichiers :** `docs/contrat_api.md`.
- **Dépendances :** B1-02, B2-02.
- **Résultat attendu :** contrats gelés et validés par les deux.
- **Vérifications :** chaque route de B.6 et chaque signature de D.5 figure dans le fichier ; aucune divergence avec ce plan ; les deux ont approuvé la PR.
- **Commit :** `Figer les contrats entre les deux binômes`

---

### G.2 Étapes du Binôme 1

#### B1-01 — Installer FlightPHP et afficher une première page
- **Binôme :** 1.
- **Objectif :** projet FlightPHP **minimal** qui répond dans le navigateur.
- **Instructions :** `composer init` (nom `billeterie/billeterie-app`, PHP ≥ 8.2) ; `composer require flightphp/core` ; déclarer l'autoload PSR-4 (`App\Controllers\` → `app/controllers/`, `App\Models\` → `app/models/`, `App\Services\` → `app/services/`, `App\Middlewares\` → `app/middlewares/`, `App\Utils\` → `app/utils/`, `App\Erreurs\` → `app/erreurs/`). Créer `public/index.php` (autoload, `bootstrap.php`, `Flight::start()`), `public/.htaccess` (réécriture vers `index.php`), `app/config/bootstrap.php` (fuseau `Indian/Antananarivo`, chargement de `config.php`, chemin des vues `app/views`, inclusion de `routes.php`), `config.exemple.php` (+ copie locale `config.php`), `routes.php` (inclut tous les fichiers de `app/routes/`), `app/views/layouts/principal.php` (**gabarit provisoire** minimal, remplacé par B2-06), `app/views/provisoire.php` et la route `GET /` qui l'affiche. Remplir l'étape 3 du suivi (choix « minimal » + explication de la requête en 3 lignes).
- **Fichiers :** `composer.json`, `composer.lock`, `public/index.php`, `public/.htaccess`, `app/config/{bootstrap,config.exemple,routes}.php`, `app/routes/systeme.php` (route `/` provisoire), `app/views/layouts/principal.php`, `app/views/provisoire.php`.
- **Dépendances :** C-02.
- **Résultat attendu :** `http://127.0.0.1:8000/` affiche la page provisoire ; une adresse inexistante donne une 404.
- **Vérifications :** `php -S 127.0.0.1:8000 -t public` ; `curl -i /` → 200 ; `curl -i /inexistant` → 404 ; `git status` ne montre ni `vendor/` ni `config.php`.
- **Commit :** `Installer FlightPHP et afficher une première page`

#### B1-02 — Définir les droits par rôle, le menu et les parcours
- **Binôme :** 1.
- **Objectif :** droits et menu en code et en documents ; premiers éléments de la note de recherche.
- **Instructions :** `docs/droits_par_role.md` = tableau A.3 ; `app/config/droits.php` = tableau PHP `clé → [rôles]` (visiteur géré à part) ; `app/config/menu.php` = entrées (libellé, URL, droit requis, icône) par rôle, max 3 niveaux. `docs/design/personas_parcours.md` : ≥ 3 personas (guichetier, gestionnaire, administrateur) et ≥ 3 parcours (vendre 2 billets, créer et publier un événement, contrôler à l'entrée). `docs/design/architecture_information.md` : menu et justification, protocole d'un **tri par cartes** (cartes papier, quelques testeurs) et son résultat. Commencer `docs/recherche/recherche_b1.md` (pistes : Autorisation ×2, Comprendre l'utilisateur, Structurer l'information) — sources lues par un humain. Remplir l'étape 4 du suivi (tableau des droits).
- **Fichiers :** `docs/droits_par_role.md`, `app/config/droits.php`, `app/config/menu.php`, `docs/design/personas_parcours.md`, `docs/design/architecture_information.md`, `docs/recherche/recherche_b1.md`.
- **Dépendances :** C-01.
- **Résultat attendu :** une seule matrice de droits, un menu par rôle, documents de conception.
- **Vérifications :** `php -l` ; chaque clé de A.3 existe dans `droits.php` ; chaque entrée de menu référence une clé existante ; relecture par B2.
- **Commit :** `Définir les droits par rôle et le menu`

#### B1-03 — Dessiner les maquettes des écrans de gestion des accès
- **Binôme :** 1.
- **Objectif :** maquettes (livrable) des écrans de B1, **états inclus**.
- **Instructions :** maquettes basse fidélité en **SVG ou HTML statique** (croquis scannés/exports d'outil acceptés en plus) pour : inscription, connexion, mot de passe oublié, réinitialisation, profil, comptes (liste + fiche), clients (liste, fiche, formulaire), journal, corbeille, pages 403/404/500. Pour chaque écran : état normal, chargement, vide, erreur, succès. Un `index.md` liste les maquettes et l'outil utilisé.
- **Fichiers :** `docs/design/maquettes/b1/*`.
- **Dépendances :** B1-02.
- **Résultat attendu :** tous les écrans de B1 sont maquettés avec leurs états.
- **Vérifications :** ouvrir chaque fichier dans le navigateur ; `index.md` complet ; cohérence avec le menu.
- **Commit :** `Dessiner les maquettes des écrans de gestion des accès`

#### B1-04 — Connecter l'application à la base SQLite
- **Binôme :** 1.
- **Objectif :** connexion PDO et classe de base des modèles.
- **Instructions :** `app/config/services.php` : enregistrer la connexion PDO (`Flight::register`) sur `storage/base/billetterie.sqlite`, mode exception, `FETCH_ASSOC`, `PRAGMA foreign_keys = ON`, chargé par `bootstrap.php`. `BaseModele` (contrat D.5) : requêtes préparées, horodatage fourni par PHP (`cree_le`, `modifie_le`, `supprime_le`), suppression logique et restauration génériques, tri en liste blanche, transaction utilitaire. Aucun SQL concaténé.
- **Fichiers :** `app/config/services.php`, `app/config/bootstrap.php`, `app/models/BaseModele.php`.
- **Dépendances :** B1-01, B2-02, B2-03.
- **Résultat attendu :** l'application lit la base créée par le script de B2.
- **Vérifications :** `php bin/installer_base.php --reinitialiser` ; script PHP jetable (non committé) qui compte les lignes de `client` via `BaseModele` ; vérifier qu'une insertion violant une clé étrangère lève une exception.
- **Commit :** `Connecter l'application à la base SQLite`

#### B1-05 — Ajouter les réponses JSON et la gestion des erreurs
- **Binôme :** 1.
- **Objectif :** utilitaires communs, exceptions métier, pages d'erreur, journal.
- **Instructions :** créer `ReponseJson`, `Validateur`, `Requete`, `Pagination`, `Vue`, `aides.php` (`e()`, ajouté à l'autoload `files`), `GestionnaireErreurs` (branché sur `Flight::map('notFound')` et `Flight::map('error')` : JSON si l'URL commence par `/api`, sinon page HTML ; 500 générique + référence `E-XXXXXX` + log `storage/logs/erreurs.log` ; détails seulement si `mode_debug`), les classes de `app/erreurs/`, `JournalAuditModele` (écriture) et `JournalService`, les vues `erreurs/{403,404,500}.php`, la route `GET /api/sante`, et `tests/smoke_b1.sh` (premiers contrôles). Respecter exactement les signatures D.5.
- **Fichiers :** `app/utils/{aides,ReponseJson,Validateur,Requete,Pagination,Vue,GestionnaireErreurs}.php`, `app/erreurs/*.php`, `app/services/JournalService.php`, `app/models/JournalAuditModele.php`, `app/views/erreurs/*.php`, `app/routes/systeme.php`, `app/config/bootstrap.php`, `composer.json`, `tests/smoke_b1.sh`.
- **Dépendances :** B1-04, C-03.
- **Résultat attendu :** `/api/sante` répond ; erreurs propres en JSON et en HTML ; journal utilisable.
- **Vérifications :** `curl /api/sante` → 200 `{"succes":true…}` ; `curl /api/inconnu` → 404 JSON `INTROUVABLE` ; `curl /inconnu` → page 404 HTML ; route d'erreur jetable (non committée) → 500 sans trace, avec référence ; `tests/smoke_b1.sh` OK.
- **Commit :** `Ajouter les réponses JSON et la gestion des erreurs`

#### B1-06 — Ajouter les outils JavaScript pour appeler l'API
- **Binôme :** 1.
- **Objectif :** `api.js` et `formulaire.js` conformes au contrat.
- **Instructions :** `api.js` : en-têtes, jeton CSRF (meta), conversion en `{ ok, statut, donnees, meta, message, erreur }` sans exception sur erreur HTTP, redirection sur 401, erreur réseau normalisée, support de `AbortSignal`. `formulaire.js` : `gererFormulaire` (sérialisation, désactivation du bouton, indicateur, affichage des erreurs par champ avec `aria-invalid` et `.invalid-feedback`, conservation de la saisie, zone `aria-live`).
- **Fichiers :** `public/assets/js/noyau/api.js`, `public/assets/js/noyau/formulaire.js`.
- **Dépendances :** B1-05, C-03.
- **Résultat attendu :** deux modules réutilisables par toutes les pages.
- **Vérifications :** page de test jetable (non committée) appelant `/api/sante` et `/api/inconnu` : succès et erreur correctement renvoyés ; coupure du serveur → message réseau, pas d'exception non gérée.
- **Commit :** `Ajouter les outils JavaScript pour appeler l'API`

#### B1-07 — Mettre en place les sessions et les gardes d'accès
- **Binôme :** 1.
- **Objectif :** sessions sécurisées, CSRF, droits appliqués côté serveur.
- **Instructions :** `Session` (cookie `HttpOnly`/`SameSite`, mode strict, expiration d'inactivité et durée maximale, rechargement de l'utilisateur depuis la base à chaque requête), `Csrf`, `Autorisation` (lit `droits.php`), `UtilisateurModele` (`trouverParId`, `trouverParEmail`), middlewares `GardeAuthentification` (page → redirection `/connexion?redirection=…`, API → 401), `GardeInvite`, `GardeDroit` (page → 403 HTML, API → 403 JSON), `GardeCsrf` (non-GET). Compléter `bootstrap.php` (session, en-têtes de sécurité) et `Vue` (fournit `$utilisateur`, `$csrf`, `$menu` filtré par droits).
- **Fichiers :** `app/utils/{Session,Csrf,Autorisation,Vue}.php`, `app/middlewares/*.php`, `app/models/UtilisateurModele.php`, `app/config/bootstrap.php`, `tests/smoke_b1.sh`.
- **Dépendances :** B1-05.
- **Résultat attendu :** une route protégée refuse un visiteur ; la matrice de droits est appliquée.
- **Vérifications :** route protégée jetable : visiteur → 302 (page) / 401 (API) ; session d'un rôle insuffisant → 403 ; requête `POST` sans jeton → 403 `CSRF` ; test unitaire CLI de `Autorisation::peut` sur toute la matrice A.3 ; cookie : drapeaux présents (onglet Réseau).
- **Commit :** `Mettre en place les sessions et les gardes d'accès`

#### B1-08 — Créer l'inscription des utilisateurs
- **Binôme :** 1.
- **Objectif :** inscription complète (page, API, base).
- **Instructions :** `AuthentificationControleur` (`afficherInscription`, `apiInscrire`), `AuthentificationService::inscrire`, `UtilisateurModele::creer`/`emailExiste`, routes `GET /inscription` (garde invité) et `POST /api/auth/inscription` (CSRF), vue, `authentification.js` (via `gererFormulaire`). Règles : nom, prénom requis ; e-mail valide et unique ; mot de passe ≥ 8 caractères + confirmation ; `password_hash` ; **rôle toujours `utilisateur`** ; ouverture de session après succès (id régénéré) puis redirection ; journal `inscription`.
- **Fichiers :** `controllers/AuthentificationControleur.php`, `services/AuthentificationService.php`, `models/UtilisateurModele.php`, `routes/authentification.php`, `views/authentification/inscription.php`, `public/assets/js/pages/authentification.js`.
- **Dépendances :** I-01, B1-03.
- **Résultat attendu :** on peut s'inscrire et se retrouver connecté.
- **Vérifications :** compte créé ; hachage visible en base (jamais en clair) ; e-mail en double → 422 sur le champ ; envoi manuel (`curl` avec cookie + `X-CSRF-Token`) d'un `role=administrateur` → ignoré (compte `utilisateur`) ; champs vides côté serveur → 422 par champ.
- **Commit :** `Créer l'inscription des utilisateurs`

#### B1-09 — Créer la connexion et la déconnexion
- **Binôme :** 1.
- **Objectif :** connexion sûre, déconnexion, limite de tentatives.
- **Instructions :** `AuthentificationService::connecter`/`deconnecter`, `TentativeConnexionModele`, routes `GET /connexion`, `POST /api/auth/connexion`, `POST /api/auth/deconnexion`, vue, JS. Message unique pour e-mail inconnu, mauvais mot de passe **et** compte désactivé ; vérification factice si e-mail inconnu ; 5 échecs/15 min (e-mail + IP) → 429 avec message ; réussite remet le compteur à zéro ; session régénérée ; paramètre `redirection` validé (commence par `/`, pas `//`) ; destruction complète à la déconnexion ; journal `connexion` / `echec_connexion` / `deconnexion`.
- **Fichiers :** `controllers/AuthentificationControleur.php`, `services/AuthentificationService.php`, `models/TentativeConnexionModele.php`, `routes/authentification.php`, `views/authentification/connexion.php`, `public/assets/js/pages/authentification.js`.
- **Dépendances :** B1-08.
- **Résultat attendu :** connexion/déconnexion fonctionnelles avec les comptes de démonstration.
- **Vérifications :** mauvais e-mail et mauvais mot de passe → **même** message ; 6 essais ratés → 429 ; après déconnexion, le bouton « Retour » du navigateur ne donne plus accès à une page protégée ; `redirection=//evil.test` refusée ; compte désactivé (via base) refusé avec le même message.
- **Commit :** `Créer la connexion et la déconnexion`

#### B1-10 — Ajouter la gestion des comptes par l'administrateur
- **Binôme :** 1.
- **Objectif :** liste, fiche, changement de rôle et d'état des comptes.
- **Instructions :** `UtilisateurControleur`, routes `/utilisateurs`, `/utilisateurs/@id`, `/api/utilisateurs…` (clé `utilisateurs.gerer`), vues liste (via `liste.js` : filtres rôle/actif, recherche, tri) et fiche, JS. Règles RG-16 : pas d'auto-modification du rôle, pas d'auto-désactivation, toujours ≥ 1 administrateur actif ; rôle validé en liste blanche ; journal des changements ; `mot_de_passe_hache` jamais renvoyé.
- **Fichiers :** `controllers/UtilisateurControleur.php`, `models/UtilisateurModele.php`, `routes/utilisateurs.php`, `views/utilisateurs/{liste,detail}.php`, `public/assets/js/pages/utilisateurs.js`.
- **Dépendances :** B1-09, B2-07.
- **Résultat attendu :** l'administrateur gère les comptes ; les autres rôles sont bloqués.
- **Vérifications :** `utilisateur` et `gestionnaire` → 403 (page et API) ; `curl PUT /api/utilisateurs/@id/role` en gestionnaire → 403 ; administrateur ne peut pas se rétrograder (409) ; la réponse JSON ne contient aucun hachage.
- **Commit :** `Ajouter la gestion des comptes par l'administrateur`

#### B1-11 — Afficher la liste des clients
- **Binôme :** 1.
- **Objectif :** liste paginée, triable, filtrable des clients depuis la base (jalon du suivi).
- **Instructions :** `ClientModele` (`lister`, `compter`, `trouverParId`), `ClientControleur` (`afficherListe`, `apiLister`), routes `GET /clients` et `GET /api/clients` (`clients.voir`), vue + `clients.js` utilisant `creerListe`. Colonnes triables : `nom`, `prenom`, `ville`, `cree_le`. Recherche (nom, prénom, e-mail, téléphone, `%`/`_` échappés), filtre `ville`, pagination serveur, `meta` complet, état vide, chargement, état conservé dans l'URL. Exclure les clients supprimés.
- **Fichiers :** `models/ClientModele.php`, `controllers/ClientControleur.php`, `routes/clients.php`, `views/clients/liste.php`, `public/assets/js/pages/clients.js`, `tests/smoke_b1.sh`.
- **Dépendances :** B1-09, B2-07, B2-03.
- **Résultat attendu :** `/clients` affiche les clients de la base (≥ 30 en démo) page par page.
- **Vérifications :** page 2 ; tri par colonne ; recherche avec délai (une seule requête après la frappe) ; filtre ville ; rafraîchir ou copier l'URL conserve l'état ; `?tri=x;drop` → 422 ; aucun résultat → message « Aucun client… » ; visiteur → redirection vers `/connexion`.
- **Commit :** `Afficher la liste des clients`

#### B1-12 — Afficher la fiche détaillée d'un client
- **Binôme :** 1.
- **Objectif :** fiche avec données liées, 404 propre.
- **Instructions :** `afficherDetail`, `apiDetailler`, routes `GET /clients/@id:[0-9]+` et `GET /api/clients/@id:[0-9]+`, vue + JS. Bloc « Informations », bloc « Commandes liées » (appel `GET /api/clients/@id/commandes`, état vide tant que B2-18 n'existe pas), lien « Retour à la liste » qui restaure les filtres (mémorisés en `sessionStorage`, choix à justifier), boutons d'action selon les droits. Client inexistant ou supprimé → 404 (page et API). Champs renvoyés listés explicitement.
- **Fichiers :** `controllers/ClientControleur.php`, `routes/clients.php`, `views/clients/detail.php`, `public/assets/js/pages/clients.js`.
- **Dépendances :** B1-11.
- **Résultat attendu :** fiche partageable `/clients/12`.
- **Vérifications :** `/clients/99999` et `/clients/abc` → 404 ; boutons de modification/suppression absents pour les rôles non autorisés ; retour à la liste conserve page et filtres ; la réponse API ne contient que les champs prévus.
- **Commit :** `Afficher la fiche détaillée d'un client`

#### B1-13 — Créer et modifier les clients
- **Binôme :** 1.
- **Objectif :** formulaire avec validation serveur et AJAX.
- **Instructions :** `afficherFormulaire`, `apiCreer` (201), `apiModifier`, routes `/clients/nouveau`, `/clients/@id/modifier`, `POST /api/clients`, `PUT /api/clients/@id`, vue + JS (`gererFormulaire`). Validation serveur : nom/prénom requis (2 à 80), e-mail optionnel valide et unique parmi les clients actifs, téléphone, ville, notes ≤ 500. Erreurs 422 par champ ; saisie conservée ; bouton désactivé pendant l'envoi ; après succès : redirection vers la fiche avec message de succès ; `modifie_le` ; journal.
- **Fichiers :** `controllers/ClientControleur.php`, `models/ClientModele.php`, `routes/clients.php`, `views/clients/formulaire.php`, `public/assets/js/pages/clients.js`.
- **Dépendances :** B1-12.
- **Résultat attendu :** création et modification fiables.
- **Vérifications :** envoi vide (via `curl`) → 422 avec les bons champs ; e-mail déjà utilisé → 422 ; double clic rapide → un seul client créé ; erreur → champs toujours remplis ; modification d'un id inexistant → 404.
- **Commit :** `Créer et modifier les clients`

#### B1-14 — Supprimer un client avec confirmation
- **Binôme :** 1.
- **Objectif :** suppression logique confirmée et contrôlée.
- **Instructions :** `apiSupprimer`, route `DELETE /api/clients/@id` (`clients.supprimer`), bouton + modale `confirmer()` (nom du client rappelé). RG-09/RG-10 : suppression logique ; refus 409 « commandes en attente » (comptage direct sur la table `commande`) ; commandes confirmées conservées. Documenter dans le code ce que devient chaque donnée liée. Journal `suppression`.
- **Fichiers :** `controllers/ClientControleur.php`, `models/ClientModele.php`, `routes/clients.php`, `public/assets/js/pages/clients.js`, `views/clients/{liste,detail}.php`.
- **Dépendances :** B1-13.
- **Résultat attendu :** suppression confirmée, réversible via la corbeille (B1-17).
- **Vérifications :** `utilisateur` : pas de bouton et API → 403 ; gestionnaire : modale, annuler ne supprime rien, confirmer supprime ; le client disparaît de la liste, `supprime_le` rempli en base, fiche → 404 ; client avec commande `en_attente` → 409 avec message clair.
- **Commit :** `Supprimer un client avec confirmation`

#### B1-15 — Ajouter le profil et les paramètres du compte
- **Binôme :** 1.
- **Objectif :** profil, mot de passe, préférences persistantes.
- **Instructions :** `ProfilControleur`, routes (`GET /profil`, `PUT /api/profil`, `PUT /api/profil/mot-de-passe`, `PUT /api/profil/preferences`), vue + JS. Identité modifiable ; **changement d'e-mail ou de mot de passe : mot de passe actuel exigé** ; nouveau mot de passe ≥ 8 + confirmation, identifiant de session régénéré ; préférences `elements_par_page` (10/20/50) et `notifications_actives` **en base** ; `Pagination` utilise la préférence. Le rôle n'apparaît dans aucun formulaire et est ignoré s'il est envoyé. Journal.
- **Fichiers :** `controllers/ProfilControleur.php`, `models/UtilisateurModele.php`, `routes/profil.php`, `views/profil/index.php`, `public/assets/js/pages/profil.js`.
- **Dépendances :** B1-09, I-01.
- **Résultat attendu :** l'utilisateur gère son compte ; ses préférences survivent à la déconnexion.
- **Vérifications :** mauvais mot de passe actuel → 422 ; `role` envoyé à `PUT /api/profil` → sans effet ; préférence 20 par page appliquée à `/clients` après reconnexion ; ancien mot de passe invalide après changement.
- **Commit :** `Ajouter le profil et les paramètres du compte`

#### B1-16 — Ajouter le journal des actions et l'historique
- **Binôme :** 1.
- **Objectif :** consulter le journal et l'historique par fiche.
- **Instructions :** `JournalControleur`, routes `GET /journal` et `GET /api/journal` (`journal.voir`), `JournalAuditModele::lister` (filtres `utilisateur_id`, `entite`, `entite_id`, `action`, dates), vue liste (via `liste.js`), partiel `journal/historique.php` + `historique.js` (`afficherHistorique(conteneur, entite, id)`), intégré à `clients/detail.php`. Les `details` JSON sont affichés lisiblement, sans donnée sensible (jamais de hachage).
- **Fichiers :** `controllers/JournalControleur.php`, `models/JournalAuditModele.php`, `routes/journal.php`, `views/journal/{liste,historique}.php`, `views/clients/detail.php`, `public/assets/js/pages/{journal,historique}.js`.
- **Dépendances :** B1-09, I-01.
- **Résultat attendu :** journal filtrable ; historique visible sur la fiche client pour gestionnaire/administrateur.
- **Vérifications :** `utilisateur` → 403 ; actions des étapes précédentes (inscription, connexion, création/suppression de client) présentes ; filtres et pagination OK ; bloc historique invisible pour `utilisateur`.
- **Commit :** `Ajouter le journal des actions et l'historique`

#### B1-17 — Ajouter la corbeille et la restauration
- **Binôme :** 1.
- **Objectif :** restaurer ou purger les éléments supprimés logiquement.
- **Instructions :** `CorbeilleControleur`, routes `GET /corbeille`, `GET /api/corbeille?type=clients|evenements|types_billet|commandes`, `POST /api/corbeille/@type/@id/restaurer`, `DELETE /api/corbeille/@type/@id` ; vue à onglets par type, liste paginée. Restauration (`corbeille.gerer`) : conflits gérés en 409 lisible (e-mail désormais pris, catégorie ou événement parent absent…). Purge (`corbeille.purger`, administrateur) avec confirmation : refus 409 si une clé étrangère l'interdit ; purge d'une commande = lignes et billets supprimés **dans une transaction**. `@type` validé en liste blanche. Journal.
- **Fichiers :** `controllers/CorbeilleControleur.php`, `routes/corbeille.php`, `views/corbeille/index.php`, `public/assets/js/pages/corbeille.js`.
- **Dépendances :** B1-14, B2-12, B2-14, B2-21.
- **Résultat attendu :** cycle suppression → corbeille → restauration/purge fonctionnel pour les quatre types.
- **Vérifications :** `utilisateur` → 403 ; gestionnaire restaure mais ne peut pas purger (403) ; administrateur purge après confirmation ; `@type=utilisateur` → 404/422 ; restauration d'un client dont l'e-mail est repris → 409.
- **Commit :** `Ajouter la corbeille et la restauration`

#### B1-18 — Ajouter la réinitialisation du mot de passe
- **Binôme :** 1.
- **Objectif :** « mot de passe oublié » par e-mail simulé (niveau 3).
- **Instructions :** `JetonReinitialisationModele`, `CourrielService` (écrit un fichier dans `storage/courriels/`, interface prête pour SMTP via config), 4 routes (B.6), 2 vues, JS. Réponse **identique** que l'e-mail existe ou non ; jeton `random_bytes(32)` dont seul le **hachage** est stocké ; expiration 1 h ; usage unique ; les autres jetons de l'utilisateur sont invalidés ; max 3 demandes/heure/e-mail ; nouveau mot de passe soumis aux mêmes règles ; journal.
- **Fichiers :** `models/JetonReinitialisationModele.php`, `services/{CourrielService,AuthentificationService}.php`, `controllers/AuthentificationControleur.php`, `routes/authentification.php`, `views/authentification/{mot_de_passe_oublie,reinitialisation}.php`, `public/assets/js/pages/authentification.js`.
- **Dépendances :** B1-09, I-01.
- **Résultat attendu :** réinitialisation complète de bout en bout (lien lu dans le fichier simulé).
- **Vérifications :** message identique pour e-mail connu/inconnu ; lien expiré (forcer `expire_le`) → refus ; second usage du lien → refus ; la base ne contient jamais le jeton en clair ; 4ᵉ demande/heure → 429.
- **Commit :** `Ajouter la réinitialisation du mot de passe`

#### B1-19 — Rédiger la note de recherche (accès et navigation)
- **Binôme :** 1.
- **Objectif :** réponses aux 12 pistes de B1.
- **Instructions :** compléter `docs/recherche/recherche_b1.md` : Authentification (stocker un mot de passe ; session ou jeton), Autorisation (différence ; où vérifier), Navigation (route ; adresse inexistante), Suppression (logique ou définitive ; donnée liée), Profil (vérification supplémentaire), Comprendre l'utilisateur (persona, parcours), Structurer l'information (menu, tri par cartes), Prototyper et tester (outils, test avec peu d'utilisateurs). Pour chaque piste : **question, réponse de 3 à 5 lignes, ≥ 1 source fiable (titre, URL, date de consultation), lien vers le choix dans le projet**. Chaque valeur chiffrée A.7 est sourcée ou présentée comme un choix du binôme. Section « Points ouverts ». Les sources sont lues par un humain ; l'agent ne cite que des URL fournies/vérifiées.
- **Fichiers :** `docs/recherche/recherche_b1.md`.
- **Dépendances :** I-05.
- **Résultat attendu :** 12 pistes traitées, sources vérifiables.
- **Vérifications :** 12 sections ; 3 à 5 lignes ; ≥ 1 source par piste ; chaque chiffre a une source ou la mention « choix du binôme ».
- **Commit :** `Rédiger la note de recherche sur les accès et la navigation`

#### B1-20 — Documenter le test utilisateur et les corrections
- **Binôme :** 1.
- **Objectif :** test avec quelques personnes et corrections décidées.
- **Instructions :** rédiger le protocole (scénarios = scénario de démonstration du cahier), la grille d'observation, faire passer le test à quelques personnes (nombre à justifier), consigner problèmes et corrections ; chaque correction de code est un commit séparé `Corriger …`. Les points concernant les écrans de B2 lui sont transmis par issues.
- **Fichiers :** `docs/design/test_utilisateur.md` (+ fichiers corrigés).
- **Dépendances :** I-05.
- **Résultat attendu :** test documenté, corrections tracées.
- **Vérifications :** chaque problème a une décision (corrigé / reporté + raison) ; l'application corrigée passe `tests/lancer_tous.sh`.
- **Commit :** `Documenter le test utilisateur et les corrections`

---

### G.3 Étapes du Binôme 2

#### B2-01 — Documenter le modèle de données
- **Binôme :** 2.
- **Objectif :** dictionnaire de données et schéma du modèle (livrable).
- **Instructions :** `docs/modele_donnees.md` : pour chaque table, attributs, types, clés, contraintes (reprendre B.10), justification de la suppression logique vs définitive, tableau de correspondance avec les entités du cahier, **diagramme Mermaid `erDiagram`** (rendu par GitHub). Toute divergence avec B.10 → issue `contrat`. Remplir l'étape 5 du suivi (entités et choix).
- **Fichiers :** `docs/modele_donnees.md`.
- **Dépendances :** C-01.
- **Résultat attendu :** modèle documenté et relu par B1.
- **Vérifications :** le diagramme s'affiche dans GitHub ; toutes les tables de B.10 y figurent ; relation et cardinalité de chaque clé étrangère indiquées.
- **Commit :** `Documenter le modèle de données`

#### B2-02 — Créer le schéma de la base SQLite
- **Binôme :** 2.
- **Objectif :** `schema.sql` et script d'installation.
- **Instructions :** `database/schema.sql` : toutes les tables de B.10 avec `CHECK`, `UNIQUE`, `FOREIGN KEY` (avec les actions `RESTRICT`/`CASCADE`/`SET NULL` prévues), index uniques partiels, index sur clés étrangères et colonnes de tri/recherche (`idx_<table>_<colonnes>`). `bin/installer_base.php` (PDO seul, indépendant de Flight) : crée `storage/base/billetterie.sqlite` à partir de `schema.sql` puis `seed.sql` s'il existe ; options `--reinitialiser` et `--sans-donnees` ; `PRAGMA foreign_keys = ON` ; affiche un résumé.
- **Fichiers :** `database/schema.sql`, `bin/installer_base.php`.
- **Dépendances :** B2-01, C-02.
- **Résultat attendu :** `php bin/installer_base.php --reinitialiser` produit une base valide.
- **Vérifications :** exécution deux fois sans erreur avec `--reinitialiser` ; liste des tables via `sqlite3` ou `php -r` ; insertions de test **refusées** : `capacite_totale = 0`, `role = 'x'`, `quantite = 11`, clé étrangère inexistante, doublon d'e-mail.
- **Commit :** `Créer le schéma de la base SQLite`

#### B2-03 — Ajouter les données de démonstration
- **Binôme :** 2.
- **Objectif :** jeu de données réaliste et cohérent (livrable).
- **Instructions :** `bin/generer_hash.php` (affiche `password_hash` d'un mot de passe donné). `database/seed.sql` : 4 comptes (`admin@billeterie.test` administrateur, `gestionnaire@billeterie.test`, `guichet1@billeterie.test`, `guichet2@billeterie.test`), mot de passe de démonstration commun `Demo2026!` (haché), 5 catégories, 8 événements (brouillon, publiés à venir en 2027, annulé, terminé), ≥ 20 types de billet, ≥ 35 clients (plusieurs villes), ≥ 40 commandes (tous statuts, quelques-unes supprimées logiquement) avec lignes et billets **cohérents** (aucune survente, totaux justes), ≈ 20 lignes de journal. Données volontairement assez nombreuses pour tester pagination, tri et filtres.
- **Fichiers :** `bin/generer_hash.php`, `database/seed.sql`.
- **Dépendances :** B2-02.
- **Résultat attendu :** base de démonstration prête.
- **Vérifications :** installation sans erreur de clé étrangère ; requête de contrôle : aucun type de billet avec `vendus > quota` ; `montant_total` = Σ `sous_total` pour chaque commande ; nombre de billets = Σ quantités des commandes confirmées ; connexion possible avec chaque compte (après B1-09).
- **Commit :** `Ajouter les données de démonstration`

#### B2-04 — Définir la charte graphique et le design system
- **Binôme :** 2.
- **Objectif :** identité visuelle et composants documentés avant le CSS.
- **Instructions :** `docs/design/charte_graphique.md` : identité (nom, logo textuel), palette avec **ratios de contraste calculés**, typographie (hiérarchie h1–h6, taille de base, polices système), grille (Bootstrap 12 colonnes), échelle d'espacement (multiples de 4/8 px), zones tactiles minimales, icônes. `docs/design/design_system.md` : composants (bouton, champ, tableau, carte, badge de statut, alerte/toast, modale, pagination, fil d'Ariane, état vide, indicateur de chargement) et **leurs états** (normal, survol, focus, actif, désactivé, erreur, chargement, vide) ; statuts = texte + icône ; version de Bootstrap retenue. Commencer `docs/recherche/recherche_b2.md` (pistes : Identité visuelle, Mise en forme, Couleur et accessibilité, Composants cohérents, Retour visuel et états) avec des sources lues par un humain. Valeurs chiffrées sourcées.
- **Fichiers :** `docs/design/charte_graphique.md`, `docs/design/design_system.md`, `docs/recherche/recherche_b2.md`.
- **Dépendances :** C-01.
- **Résultat attendu :** référentiel visuel validé par B1.
- **Vérifications :** chaque couleur de texte/fond a un ratio indiqué et sourcé ; chaque composant a sa liste d'états ; relecture par B1.
- **Commit :** `Définir la charte graphique et le design system`

#### B2-05 — Dessiner les maquettes des écrans de billetterie
- **Binôme :** 2.
- **Objectif :** maquettes des écrans de B2, états inclus.
- **Instructions :** SVG ou HTML statique basse fidélité pour : accueil/catalogue et fiche publique, catégories, événements (liste, fiche, formulaire), types de billet (liste, fiche, formulaire), commandes (liste, fiche, saisie en 3 blocs), impression des billets, contrôle d'entrée, tableau de bord (indicateurs + graphique + alertes). Pour chaque écran : normal, chargement, vide, erreur, succès. `index.md` récapitulatif.
- **Fichiers :** `docs/design/maquettes/b2/*`.
- **Dépendances :** B1-02, B2-04.
- **Résultat attendu :** tous les écrans de B2 maquettés.
- **Vérifications :** ouverture de chaque fichier dans le navigateur ; menu conforme à `menu.php` ; états présents.
- **Commit :** `Dessiner les maquettes des écrans de billetterie`

#### B2-06 — Intégrer le gabarit des pages et les composants communs
- **Binôme :** 2.
- **Objectif :** layouts, CSS, partiels et `interface.js`.
- **Instructions :** télécharger Bootstrap 5 (copie locale dans `assets/vendor/bootstrap`, version notée dans `design_system.md`) ; `application.css` (variables CSS de la charte, composants) ; `layouts/principal.php` (remplace le provisoire : `<meta name="csrf-token">`, lien d'évitement, navbar issue de `$menu`, fil d'Ariane, zone de messages `aria-live`, contenu, scripts en modules) et `layouts/invite.php` ; partiels `navbar`, `fil_ariane`, `pagination`, `etat_vide`, `chargement`, `modale_confirmation` ; `interface.js` (contrat D.5, erreurs persistantes, délai maximal de chargement) ; `Formateur.php` ; restyler `erreurs/*` ; logo et favicon ; `tests/smoke_b2.sh`.
- **Fichiers :** `public/assets/vendor/bootstrap/**`, `public/assets/css/application.css`, `public/assets/img/*`, `public/assets/js/noyau/interface.js`, `app/views/layouts/{principal,invite}.php`, `app/views/partiels/*.php`, `app/views/erreurs/*.php`, `app/utils/Formateur.php`, `docs/design/design_system.md`, `tests/smoke_b2.sh`.
- **Dépendances :** B2-04, B1-02, B1-05.
- **Résultat attendu :** toutes les pages partagent un gabarit cohérent et accessible.
- **Vérifications :** pages `/`, 404 et 403 stylées ; navigation clavier (lien d'évitement, focus visible) ; affichage mobile et bureau ; `Formateur::ariary(15000)` → `15 000 Ar` ; `confirmer()` renvoie `true`/`false` selon le bouton (page de test jetable).
- **Commit :** `Intégrer le gabarit des pages et les composants communs`

#### B2-07 — Ajouter le composant de liste avec tri et filtres
- **Binôme :** 2.
- **Objectif :** composant `creerListe` réutilisé par toutes les listes.
- **Instructions :** `url.js` (lecture/écriture des paramètres, `history.replaceState`, écoute de `popstate`) et `liste.js` (contrat D.5) : tri par clic sur l'en-tête (`aria-sort`), recherche avec **délai 300 ms** et `AbortController`, filtres, sélecteur `par_page` (10/20/50), pagination issue de `meta`, états chargement/vide/erreur/succès, rendu via `textContent`/éléments créés. Ajouter les styles nécessaires.
- **Fichiers :** `public/assets/js/noyau/{url,liste}.js`, `public/assets/css/application.css`.
- **Dépendances :** B2-06, B1-06.
- **Résultat attendu :** composant prêt pour B1-10 et B1-11 et pour les listes B2.
- **Vérifications :** page de test jetable avec un faux JSON statique : tri, pagination, recherche (une requête après 300 ms), restauration de l'état depuis l'URL, état vide, erreur réseau ; navigation au clavier.
- **Commit :** `Ajouter le composant de liste avec tri et filtres`

#### B2-08 — Ajouter la gestion des catégories
- **Binôme :** 2.
- **Objectif :** CRUD complet des catégories.
- **Instructions :** `CategorieModele`, `CategorieControleur`, `routes/categories.php`, vues `liste` (avec `liste.js`) et `formulaire` (en modale), `categories.js`. API : liste paginée (+ `?tout=1` sans pagination pour les listes déroulantes), fiche, création, modification, suppression. Règles : nom unique insensible à la casse ; **suppression définitive** refusée (409) si des événements l'utilisent ; confirmation ; droits `categories.voir`/`categories.gerer` ; journal.
- **Fichiers :** `models/CategorieModele.php`, `controllers/CategorieControleur.php`, `routes/categories.php`, `views/categories/{liste,formulaire}.php`, `public/assets/js/pages/categories.js`, `tests/smoke_b2.sh`.
- **Dépendances :** I-01, B1-09, B2-03.
- **Résultat attendu :** catégories gérées par gestionnaire/administrateur, consultables par l'utilisateur.
- **Vérifications :** `utilisateur` : lecture seule, écritures → 403 ; doublon (`Concert`/`concert`) → 422 ; suppression d'une catégorie utilisée → 409 ; suppression d'une catégorie vide après confirmation → disparue.
- **Commit :** `Ajouter la gestion des catégories`

#### B2-09 — Afficher la liste des événements
- **Binôme :** 2.
- **Objectif :** liste back-office des événements.
- **Instructions :** `EvenementModele` (`lister`, `compter`, `trouverParId`), `EvenementControleur` (`afficherListe`, `apiLister`), `routes/evenements.php`, vue + `evenements.js`. Filtres `categorie_id`, `statut`, `date_min`, `date_max` ; recherche titre/lieu ; tri `titre`, `date_debut`, `statut`, `capacite_totale` ; colonne « vendus / capacité » obtenue **dans la même requête agrégée** (pas de N+1) ; badges de statut (texte + icône) ; exclure les événements supprimés.
- **Fichiers :** `models/EvenementModele.php`, `controllers/EvenementControleur.php`, `routes/evenements.php`, `views/evenements/liste.php`, `public/assets/js/pages/evenements.js`, `tests/smoke_b2.sh`.
- **Dépendances :** B2-08.
- **Résultat attendu :** `/evenements` fonctionnel pour utilisateur, gestionnaire, administrateur.
- **Vérifications :** filtres combinés ; tri ; état dans l'URL ; nombre de requêtes SQL **constant** quel que soit le nombre de lignes ; visiteur → redirection.
- **Commit :** `Afficher la liste des événements`

#### B2-10 — Afficher la fiche d'un événement et ses places restantes
- **Binôme :** 2.
- **Objectif :** fiche événement avec types de billet et stock.
- **Instructions :** `StockService` (`placesVendues`, `placesRestantes`, `disponibilitesParEvenement` selon RG-03), `afficherDetail`, `apiDetailler`, `apiDisponibilites`, routes `/evenements/@id:[0-9]+`, `/api/evenements/@id`, `/api/evenements/@id/disponibilites`, vue + JS. Contenu : informations, catégorie, tableau des types (prix, quota, vendus, restants) obtenu en **une requête agrégée**, totaux, boutons selon les droits, lien de retour conservant les filtres. 404 si inexistant ou supprimé.
- **Fichiers :** `services/StockService.php`, `controllers/EvenementControleur.php`, `models/EvenementModele.php`, `routes/evenements.php`, `views/evenements/detail.php`, `public/assets/js/pages/evenements.js`.
- **Dépendances :** B2-09.
- **Résultat attendu :** fiche partageable avec places restantes exactes.
- **Vérifications :** valeurs = celles calculées à la main depuis `seed.sql` ; `/evenements/9999` → 404 ; boutons d'écriture absents pour `utilisateur` ; une seule requête pour les types.
- **Commit :** `Afficher la fiche d'un événement et ses places restantes`

#### B2-11 — Créer et modifier les événements
- **Binôme :** 2.
- **Objectif :** formulaire événement avec règles de gestion.
- **Instructions :** `afficherFormulaire`, `apiCreer`, `apiModifier`, `apiChangerStatut`, routes `/evenements/nouveau`, `/evenements/@id/modifier`, `POST /api/evenements`, `PUT /api/evenements/@id`, `PUT /api/evenements/@id/statut` (`evenements.gerer`). Validation serveur : titre, catégorie existante, lieu, `date_debut` (future à la création), `date_fin ≥ date_debut`, `capacite_totale` entier > 0. Règles : réduire la capacité sous Σ quotas ou ventes → 409 ; **publier** exige ≥ 1 type de billet actif ; transitions `brouillon → publie → annule/termine`. Formulaire en blocs, erreurs par champ, saisie conservée, journal.
- **Fichiers :** `controllers/EvenementControleur.php`, `models/EvenementModele.php`, `routes/evenements.php`, `views/evenements/formulaire.php`, `public/assets/js/pages/evenements.js`.
- **Dépendances :** B2-10.
- **Résultat attendu :** événements créés, modifiés, publiés correctement.
- **Vérifications :** date de fin avant début → 422 ; publication sans type de billet → 409 ; baisse de capacité sous les quotas → 409 ; `utilisateur` → 403 ; double envoi → un seul événement.
- **Commit :** `Créer et modifier les événements`

#### B2-12 — Annuler et supprimer un événement avec confirmation
- **Binôme :** 2.
- **Objectif :** annulation et suppression logique contrôlées.
- **Instructions :** `apiChangerStatut` (annulation), `apiSupprimer`, route `DELETE /api/evenements/@id`, modales `confirmer()`. RG-11 : annuler bloque toute nouvelle vente (RG-05) ; supprimer est refusé (409) s'il existe des commandes `en_attente` ou `confirmee` → message invitant à annuler ; suppression logique sinon. Journal.
- **Fichiers :** `controllers/EvenementControleur.php`, `models/EvenementModele.php`, `routes/evenements.php`, `views/evenements/{liste,detail}.php`, `public/assets/js/pages/evenements.js`.
- **Dépendances :** B2-11.
- **Résultat attendu :** cycle de vie complet d'un événement.
- **Vérifications :** suppression d'un événement avec commandes → 409 ; événement sans commande supprimé après confirmation, `supprime_le` rempli ; événement annulé absent du catalogue public (après B2-15) et non vendable (après B2-16).
- **Commit :** `Annuler et supprimer un événement avec confirmation`

#### B2-13 — Afficher les types de billet et leur fiche
- **Binôme :** 2.
- **Objectif :** catalogue interne des types de billet (« produits »).
- **Instructions :** `TypeBilletModele`, `TypeBilletControleur` (`afficherListe`, `apiLister`, `afficherDetail`, `apiDetailler`), `routes/types_billet.php`, vues `liste` et `detail`, `types_billet.js`. Liste : filtres `evenement_id`, `actif`, `prix_min`, `prix_max`, recherche, tri (`nom`, `prix`, `quota`), places restantes dans la même requête. Fiche : événement lié, vendus/restants, chiffre d'affaires du type, boutons selon droits.
- **Fichiers :** `models/TypeBilletModele.php`, `controllers/TypeBilletControleur.php`, `routes/types_billet.php`, `views/types_billet/{liste,detail}.php`, `public/assets/js/pages/types_billet.js`, `tests/smoke_b2.sh`.
- **Dépendances :** B2-10.
- **Résultat attendu :** liste et fiche des types fonctionnelles.
- **Vérifications :** filtres de prix ; tri ; 404 sur id inexistant ; chiffres = calcul manuel depuis `seed.sql`.
- **Commit :** `Afficher les types de billet et leur fiche`

#### B2-14 — Gérer la création et la suppression des types de billet
- **Binôme :** 2.
- **Objectif :** formulaire et règles de quota.
- **Instructions :** `afficherFormulaire`, `apiCreer`, `apiModifier`, `apiSupprimer`, routes correspondantes (`types_billet.gerer`), vue `formulaire.php`, JS. Règles : nom unique par événement ; prix entier ≥ 0 ; quota > 0 ; **Σ quotas ≤ capacité** (RG-04) ; quota ≥ places déjà vendues ; événement non annulé/terminé ; **suppression logique refusée (409) si ventes confirmées** → proposer la désactivation (`actif = 0`) (RG-12) ; les lignes existantes gardent leur prix. Journal.
- **Fichiers :** `controllers/TypeBilletControleur.php`, `models/TypeBilletModele.php`, `routes/types_billet.php`, `views/types_billet/formulaire.php`, `public/assets/js/pages/types_billet.js`.
- **Dépendances :** B2-13, B2-11.
- **Résultat attendu :** types de billet gérés sans violer les capacités.
- **Vérifications :** quota qui dépasse la capacité → 409 ; quota inférieur aux ventes → 409 ; suppression d'un type vendu → 409 ; modification du prix sans effet sur les commandes existantes ; `utilisateur` → 403.
- **Commit :** `Gérer la création et la suppression des types de billet`

#### B2-15 — Ajouter le catalogue public et la page d'accueil
- **Binôme :** 2.
- **Objectif :** vitrine publique pour le visiteur.
- **Instructions :** `CatalogueControleur` (`afficherAccueil`, `afficherFiche`, `apiLister`, `apiDetailler`), `routes/catalogue.php` (`GET /`, `/catalogue`, `/catalogue/@id`, `/api/catalogue…`, sans garde d'authentification), vues `accueil`/`fiche`, `catalogue.js`. Événements `publie` **à venir** uniquement ; filtres catégorie/date, recherche, pagination ; fiche : description, lieu, date, tarifs, « places restantes » (indicatif) ou « Complet » ; aucune donnée interne (`cree_par`, quotas bruts…) ; appel à l'action « Se connecter » pour le personnel. **Supprimer** `provisoire.php` et la route provisoire de `/`.
- **Fichiers :** `controllers/CatalogueControleur.php`, `routes/catalogue.php`, `views/catalogue/{accueil,fiche}.php`, `public/assets/js/pages/catalogue.js`, `app/views/provisoire.php` (suppression), `app/routes/systeme.php` (retrait de `/`), `tests/smoke_b2.sh`.
- **Dépendances :** B2-12, B2-14.
- **Résultat attendu :** `/` est le catalogue public.
- **Vérifications :** visiteur voit seulement les événements publiés et à venir ; événement brouillon/annulé/passé → 404 en public ; la réponse API ne contient aucun champ interne ; état vide quand un filtre ne trouve rien.
- **Commit :** `Ajouter le catalogue public et la page d'accueil`

#### B2-16 — Enregistrer une commande de billets côté serveur
- **Binôme :** 2.
- **Objectif :** création de commande sûre (stock, prix, idempotence).
- **Instructions :** `CommandeModele`, `LigneCommandeModele`, `CommandeService::creer`, `CommandeControleur::apiCreer`, route `POST /api/commandes` (`commandes.creer`, CSRF). Entrée : `{client_id, lignes:[{type_billet_id, quantite}], cle_idempotence}`. Dans une transaction `BEGIN IMMEDIATE` : client actif, événement publié et à venir (RG-05), types actifs, quantités 1–10, une ligne par type (RG-01), **places restantes recalculées dans la transaction** (RG-03, 409 détaillé sinon), **prix copié** (RG-02), total calculé serveur, commande `en_attente`, référence `CMD-AAAA-NNNNNN`. Clé déjà connue → renvoie la commande existante, sans doublon (RG-18). Journal.
- **Fichiers :** `models/{CommandeModele,LigneCommandeModele}.php`, `services/CommandeService.php`, `controllers/CommandeControleur.php`, `routes/commandes.php`.
- **Dépendances :** B2-14, B1-11, B1-05.
- **Résultat attendu :** création de commande fiable via l'API.
- **Vérifications :** (`curl` avec cookie + CSRF) quantité supérieure aux places → 409 ; deux envois avec la même clé → **une** commande ; un `montant_total` ou un `prix_unitaire` envoyé par le client est ignoré ; événement annulé → 409 ; client supprimé → 422 ; aucune ligne partielle en base après un échec.
- **Commit :** `Enregistrer une commande de billets côté serveur`

#### B2-17 — Créer l'écran de saisie d'une commande
- **Binôme :** 2.
- **Objectif :** écran guichet de saisie.
- **Instructions :** `afficherFormulaire`, route `GET /commandes/nouvelle`, vue `commandes/formulaire.php`, `commandes.js`. Trois blocs : **Client** (recherche avec délai via `/api/clients?q=`, lien « nouveau client »), **Événement et billets** (événements publiés ; types avec places restantes via `/api/evenements/@id/disponibilites` ; quantités bornées), **Récapitulatif** (total affiché à titre indicatif ; le serveur recalcule). Clé `crypto.randomUUID()` générée **une fois** par formulaire ; bouton désactivé pendant l'envoi ; saisie conservée en cas d'erreur ; succès → redirection vers la fiche avec message.
- **Fichiers :** `controllers/CommandeControleur.php`, `routes/commandes.php`, `views/commandes/formulaire.php`, `public/assets/js/pages/commandes.js`.
- **Dépendances :** B2-16, B1-11.
- **Résultat attendu :** l'employé saisit une commande complète.
- **Vérifications :** parcours client → billets → validation ; double clic → une seule commande ; erreur de stock → message sur la ligne concernée, formulaire intact ; navigation clavier complète.
- **Commit :** `Créer l'écran de saisie d'une commande`

#### B2-18 — Afficher la liste et la fiche des commandes
- **Binôme :** 2.
- **Objectif :** liste et fiche des commandes avec propriété des données.
- **Instructions :** `afficherListe`, `apiLister`, `afficherDetail`, `apiDetailler`, `apiListerParClient` ; routes `/commandes`, `/commandes/@id:[0-9]+`, `/api/commandes`, `/api/commandes/@id`, `/api/clients/@id/commandes` ; vues `liste` et `detail`, JS. **Propriété (RG-14)** : pour un `utilisateur`, le filtre `utilisateur_id` est **imposé côté serveur** (le paramètre envoyé est ignoré) et la commande d'autrui répond **404** ; gestionnaire et administrateur voient tout, avec filtre « vendeur ». Filtres `statut`, `client_id`, `evenement_id`, `date_min`, `date_max` ; recherche (référence, nom du client) ; tri `cree_le`, `montant_total`, `reference`, `statut`. Fiche : client (lien), vendeur, lignes (événement, type, quantité, prix unitaire, sous-total) obtenues **en une requête avec jointures**, total, statut en badge, billets si la commande est confirmée (affichés après B2-19). `apiListerParClient` (paginée) alimente le bloc « Commandes liées » de la fiche client (B1-12).
- **Fichiers :** `controllers/CommandeControleur.php`, `models/CommandeModele.php` (`lister`, `compter`, `trouverParId`, `listerLignes`), `routes/commandes.php`, `views/commandes/{liste,detail}.php`, `public/assets/js/pages/commandes.js`, `tests/smoke_b2.sh`.
- **Dépendances :** B2-16, B2-07, B1-11.
- **Résultat attendu :** commandes consultables par rôle, sans fuite entre vendeurs.
- **Vérifications :** `guichet1` ne voit pas les commandes de `guichet2` (liste, `/commandes/<id d'un autre>` et API → 404) ; `?utilisateur_id=` ignoré pour un `utilisateur` ; gestionnaire voit tout ; nombre de requêtes SQL constant ; le bloc « Commandes liées » de la fiche client se remplit.
- **Commit :** `Afficher la liste et la fiche des commandes`

#### B2-19 — Gérer la confirmation et le remboursement des commandes
- **Binôme :** 2.
- **Objectif :** cycle de vie de la commande et émission des billets.
- **Instructions :** `CommandeService::confirmer`/`annuler`/`rembourser`, `BilletService::emettre`/`annulerBillets`, `BilletModele`, `CommandeControleur::apiConfirmer`/`apiAnnuler`/`apiRembourser`, `BilletControleur::apiListerParCommande`, routes `POST /api/commandes/@id/confirmer|annuler|rembourser` et `GET /api/commandes/@id/billets`. Règles RG-06/RG-07, chaque action dans une **transaction** : *confirmer* = commande `en_attente`, `mode_paiement` obligatoire (liste blanche), vente encore possible (événement non annulé), **un billet par place** avec code unique (`BIL-` + 12 hexadécimaux, nouvel essai en cas de collision) ; *annuler* = `en_attente` uniquement, libère les places ; *rembourser* = `confirmee` uniquement, gestionnaire/administrateur, **refusé si un billet est `utilise`**, billets passés à `annule`. Un `utilisateur` n'agit que sur ses commandes (404 sinon). Boutons de la fiche selon état et droits, modale de confirmation pour annuler/rembourser. Journal.
- **Fichiers :** `services/{CommandeService,BilletService}.php`, `models/BilletModele.php`, `controllers/{CommandeControleur,BilletControleur}.php`, `routes/{commandes,billets}.php`, `views/commandes/detail.php`, `public/assets/js/pages/commandes.js`.
- **Dépendances :** B2-18.
- **Résultat attendu :** commandes confirmables, annulables, remboursables, billets émis ou annulés en cohérence.
- **Vérifications :** nombre de billets = Σ des quantités après confirmation, codes tous distincts ; confirmer deux fois → 409 ; annuler une commande confirmée → 409 ; rembourser avec un billet utilisé → 409 ; `utilisateur` qui rembourse → 403 ; après annulation, les places restantes de l'événement augmentent ; aucun état intermédiaire en base après une erreur.
- **Commit :** `Gérer la confirmation et le remboursement des commandes`

#### B2-20 — Ajouter l'impression des billets et le contrôle d'entrée
- **Binôme :** 2.
- **Objectif :** billets imprimables et contrôle anti-fraude à l'entrée.
- **Instructions :** `BilletControleur::afficherImpression`/`afficherControle`/`apiControler`, routes `GET /commandes/@id/billets` (droit `commandes.voir` + propriété ; commande confirmée uniquement), `GET /billets/controle`, `POST /api/billets/controle` (`billets.controler`). Vue d'impression (un bloc par billet : événement, date, lieu, type, code, référence de commande) avec styles `@media print` ajoutés à `application.css`. Vue de contrôle : champ de saisie du code, résultat très lisible (texte + icône). Règles RG-08 : code normalisé (espaces retirés, majuscules) ; inconnu → 404 au message générique ; `annule` → 409 ; déjà `utilise` → 409 avec date, heure et contrôleur ; événement annulé → 409 ; valide → `utilise` (`utilise_le`, `utilise_par`) via une **mise à jour conditionnelle** (`WHERE statut = 'valide'`) pour empêcher le double passage simultané. Pas de QR code (A.7). Journal.
- **Fichiers :** `controllers/BilletControleur.php`, `models/BilletModele.php`, `routes/billets.php`, `views/billets/{impression,controle}.php`, `public/assets/js/pages/billets.js`, `public/assets/css/application.css`.
- **Dépendances :** B2-19.
- **Résultat attendu :** billets imprimables, contrôle d'entrée fiable.
- **Vérifications :** deuxième contrôle du même code refusé ; deux requêtes simultanées (deux onglets ou deux `curl`) → **un seul** succès ; aperçu avant impression sans menu ni boutons ; un `utilisateur` ne peut pas imprimer les billets d'un collègue (404).
- **Commit :** `Ajouter l'impression des billets et le contrôle d'entrée`

#### B2-21 — Modifier et supprimer une commande
- **Binôme :** 2.
- **Objectif :** modification d'une commande en attente et suppression logique.
- **Instructions :** `CommandeService::modifier`, `CommandeControleur::apiModifier`/`apiSupprimer`, routes `PUT /api/commandes/@id` (`commandes.modifier`) et `DELETE /api/commandes/@id` (`commandes.supprimer`). L'édition **réutilise `commandes/formulaire.php` comme partiel de `detail.php`** en mode édition (le contrat de routes n'est pas modifié). Règles : modification seulement si `en_attente` (client et lignes), par le propriétaire ou un gestionnaire/administrateur ; stock **recalculé en excluant les lignes actuelles** de la commande ; total recalculé ; suppression logique seulement si `annulee` ou `remboursee` (RG-13), avec confirmation. Journal.
- **Fichiers :** `services/CommandeService.php`, `controllers/CommandeControleur.php`, `models/CommandeModele.php`, `routes/commandes.php`, `views/commandes/{formulaire,detail}.php`, `public/assets/js/pages/commandes.js`.
- **Dépendances :** B2-19.
- **Résultat attendu :** commandes modifiables et supprimables dans le respect des règles.
- **Vérifications :** modifier une commande confirmée → 409 ; quantité au-delà du stock → 409 ; modification par un autre `utilisateur` → 404 ; supprimer une commande `en_attente` → 409 ; commande supprimée absente des listes, `supprime_le` rempli, stock inchangé.
- **Commit :** `Modifier et supprimer une commande`

#### B2-22 — Ajouter le tableau de bord
- **Binôme :** 2.
- **Objectif :** indicateurs clés et graphique pour le gestionnaire.
- **Instructions :** `TableauBordService`, `TableauBordControleur::afficherTableau`/`apiDonnees`, routes `GET /tableau-de-bord` et `GET /api/tableau-de-bord?periode=7j|30j|mois` (défaut `30j`), vue, `graphique.js` (`dessinerBarres` en SVG : axes, étiquettes, `role="img"` + tableau de données équivalent masqué visuellement), `tableau_bord.js`. **Quatre indicateurs** : chiffre d'affaires (commandes confirmées de la période), billets vendus, taux de remplissage moyen des événements publiés à venir, commandes en attente. **Alertes** : événements remplis à 90 % ou plus ; commandes en attente depuis plus de 24 h ; événements annulés ayant des commandes confirmées à rembourser. **Graphique** : barres « chiffre d'affaires par jour » (jours sans vente à 0). Raccourcis : nouvelle commande, nouvel événement, contrôle d'entrée. Mention « Données au {date heure} ». SQL **agrégé** et **mêmes fonctions de modèle que les listes** (`CommandeModele::compter`/`sommer` avec les mêmes critères) pour garantir des totaux identiques. État vide s'il n'y a aucune vente. Droit `tableau_bord.voir`.
- **Fichiers :** `services/TableauBordService.php`, `controllers/TableauBordControleur.php`, `routes/tableau_bord.php`, `views/tableau_bord/index.php`, `public/assets/js/noyau/graphique.js`, `public/assets/js/pages/tableau_bord.js`, `tests/smoke_b2.sh`.
- **Dépendances :** B2-19.
- **Résultat attendu :** tableau de bord lisible, rapide, cohérent avec les listes.
- **Vérifications :** « commandes en attente » = total de `/commandes?statut=en_attente` ; chiffre d'affaires = somme calculée à la main depuis `seed.sql` ; changer la période met à jour indicateurs et graphique ; `utilisateur` → 403 ; période sans vente → état vide ; nombre de requêtes SQL borné et indépendant du volume.
- **Commit :** `Ajouter le tableau de bord`

#### B2-23 — Rédiger la note de recherche (listes et design)
- **Binôme :** 2.
- **Objectif :** réponses aux 15 pistes de B2.
- **Instructions :** compléter `docs/recherche/recherche_b2.md` : Liste (pagination côté client ou serveur ; trier et filtrer sans tout charger), Détail (problème N+1 ; identifiant inexistant), Formulaire (où valider ; éviter le double envoi), Tableau de bord (quels indicateurs ; quel graphique pour quelle donnée), Retour utilisateur (quels états par écran ; erreur sans détail technique), Identité visuelle (charte), Mise en forme (grille, espacement, hiérarchie typographique), Couleur et accessibilité (contraste minimal, taille d'une zone tactile), Composants cohérents (design system), Retour visuel et états. Même format que B1-19 : question, 3 à 5 lignes, ≥ 1 source fiable (titre, URL, date de consultation), lien vers le choix dans le projet ; chiffres sourcés ; « Points ouverts ». Sources lues par un humain.
- **Fichiers :** `docs/recherche/recherche_b2.md`.
- **Dépendances :** I-05.
- **Résultat attendu :** 15 pistes traitées, sources vérifiables.
- **Vérifications :** 15 sections ; 3 à 5 lignes chacune ; ≥ 1 source par piste ; chaque valeur chiffrée sourcée ou marquée « choix du binôme ».
- **Commit :** `Rédiger la note de recherche sur les listes et le design`

---

### G.4 Étapes d'intégration

#### I-01 — Intégrer le socle technique de l'application
- **Binôme :** les deux (B1 pilote).
- **Objectif :** vérifier que le socle de B1 et celui de B2 fonctionnent ensemble.
- **Instructions :** fusionner dans `dev` les PR de B1-01 à B1-07 et B2-01 à B2-07 (conflits résolus ensemble). Repartir d'un **clone neuf** : `composer install`, copie de `config.exemple.php`, `php bin/installer_base.php --reinitialiser`, lancement du serveur. Vérifier le gabarit de B2 avec les gardes de B1 (menu filtré par rôle, 403 stylée, jeton CSRF dans la page). Créer `tests/lancer_tous.sh` (exécute `smoke_b1.sh` et `smoke_b2.sh`, code de sortie ≠ 0 au premier échec). Compléter le suivi (étapes 3, 5 et 8 partielles), tag `jalon-socle`.
- **Fichiers :** `tests/lancer_tous.sh`, `README.md` (commandes d'installation provisoires), `docs/Flightphp-Avancement-20260712.md`.
- **Dépendances :** B1-07, B2-07, B2-03.
- **Résultat attendu :** socle commun stable sur `dev`.
- **Vérifications :** clone neuf sans erreur ; `tests/lancer_tous.sh` OK ; aucune erreur dans la console du navigateur ; `/api/sante`, 404 HTML et 404 JSON conformes.
- **Commit :** `Intégrer le socle technique de l'application`

#### I-02 — Intégrer le niveau 1 : accès, clients et référentiels
- **Binôme :** les deux (B1 pilote).
- **Objectif :** niveau 1 complet et jalon du suivi.
- **Instructions :** fusionner B1-08 à B1-14 et B2-08 à B2-15. Rédiger le **README final d'installation** (prérequis, `composer install`, configuration, création de la base, lancement `php -S 127.0.0.1:8000 -t public`, comptes de démonstration). Parcours : s'inscrire, se connecter, consulter le catalogue, gérer clients, catégories, événements, types de billet. **Matrice de rôles** : pour chaque route de B.6 déjà livrée, tester visiteur / utilisateur / gestionnaire / administrateur (attendu = A.3) et l'automatiser dans les smoke tests. **Test de sécurité du suivi** : changer l'identifiant dans l'adresse (`/clients/…`, `/utilisateurs/…`) et consigner le résultat. Compléter le suivi (étapes 6, 7 et 9 : fonctions, dates, « réalisé par », adresse du dernier commit), tag `jalon-niveau-1`.
- **Fichiers :** `README.md`, `tests/smoke_b1.sh`, `tests/smoke_b2.sh`, `docs/Flightphp-Avancement-20260712.md`.
- **Dépendances :** B1-10, B1-14, B2-08 à B2-15.
- **Résultat attendu :** niveau 1 démontrable ; jalon « liste des clients depuis la base, README, base créée par script, dépôt propre » atteint.
- **Vérifications :** un clone neuf suivant le README donne une application fonctionnelle ; la matrice de rôles est conforme ; aucune route protégée n'est accessible à un visiteur.
- **Commit :** `Intégrer le niveau 1 : accès, clients et événements`

#### I-03 — Intégrer les commandes avec les clients et les billets
- **Binôme :** les deux (B1 pilote).
- **Objectif :** valider le flux client → commande → billets → contrôle.
- **Instructions :** fusionner B2-16 à B2-20. Parcours complet : créer un client, saisir une commande, la confirmer, imprimer les billets, les contrôler, annuler/rembourser une autre commande. Vérifier le bloc « Commandes liées » de la fiche client et le refus de suppression d'un client ayant une commande en attente. **Test de concurrence** : deux requêtes simultanées pour la dernière place → un seul succès. **Propriété** : `guichet1` contre `guichet2`. Étendre les smoke tests.
- **Fichiers :** `tests/smoke_b1.sh`, `tests/smoke_b2.sh`, `docs/Flightphp-Avancement-20260712.md`.
- **Dépendances :** I-02, B2-20.
- **Résultat attendu :** flux de vente cohérent et sûr de bout en bout.
- **Vérifications :** aucune survente ; billets cohérents avec les commandes ; fiche client à jour ; scénarios de refus (409/404) conformes.
- **Commit :** `Intégrer les commandes avec les clients et les billets`

#### I-04 — Intégrer le niveau 2 : tableau de bord et profil
- **Binôme :** les deux (B1 pilote).
- **Objectif :** niveau 2 complet et cohérent.
- **Instructions :** fusionner B2-21, B2-22, B1-15, B1-16. Vérifier la **cohérence des totaux** (tableau de bord et listes) ; que la préférence `elements_par_page` s'applique à **toutes** les listes connectées (clients, comptes, catégories, événements, types de billet, commandes, journal) ; la liste de contrôle « pagination, tri, recherche, filtres » sur chaque liste ; les états chargement/vide/erreur/succès sur chaque écran. Tag `jalon-niveau-2`, suivi à jour.
- **Fichiers :** `tests/smoke_b1.sh`, `tests/smoke_b2.sh`, `docs/Flightphp-Avancement-20260712.md`.
- **Dépendances :** I-03, B2-21, B2-22, B1-15, B1-16.
- **Résultat attendu :** niveau 2 livré.
- **Vérifications :** mêmes chiffres partout ; préférence respectée après reconnexion ; aucune liste sans état vide.
- **Commit :** `Intégrer le niveau 2 : tableau de bord et profil`

#### I-05 — Intégrer le niveau 3 : corbeille, journal et réinitialisation
- **Binôme :** les deux (B1 pilote).
- **Objectif :** niveau 3 complet.
- **Instructions :** fusionner B1-17 et B1-18. **B2 ajoute** l'appel au partiel `journal/historique` dans `evenements/detail.php`, `types_billet/detail.php` et `commandes/detail.php` (visible gestionnaire/administrateur). Vérifier : corbeille pour les 4 types (suppression → restauration → purge) ; journal contenant **chaque action de RG-19** (contrôle action par action) ; réinitialisation du mot de passe de bout en bout. Tag `jalon-niveau-3`.
- **Fichiers :** `views/evenements/detail.php`, `views/types_billet/detail.php`, `views/commandes/detail.php`, `tests/smoke_b1.sh`, `tests/smoke_b2.sh`, `docs/Flightphp-Avancement-20260712.md`.
- **Dépendances :** I-04, B1-17, B1-18.
- **Résultat attendu :** niveaux 1, 2 et 3 livrés.
- **Vérifications :** historique visible sur les 4 types de fiches pour G/A et invisible pour `utilisateur` ; restauration et purge conformes ; aucune action de RG-19 sans trace.
- **Commit :** `Intégrer le niveau 3 : corbeille, journal et réinitialisation`

#### I-06 — Documenter la recette et corriger les anomalies
- **Binôme :** les deux (**B2 pilote**).
- **Objectif :** recette complète et démonstration prête.
- **Instructions :** `docs/recette.md` (cas, rôle testé, résultat attendu, résultat obtenu, date, testeur) couvrant toute la section H. `docs/demonstration.md` : déroulé minuté du scénario du cahier (s'inscrire, créer un client et une commande, filtrer une liste, tenter une action interdite, supprimer avec confirmation, consulter le tableau de bord), comptes à utiliser, qui présente quoi. **Répétition** : chaque membre présente chaque écran. Corriger les anomalies par commits `Corriger …` (un par anomalie).
- **Fichiers :** `docs/recette.md`, `docs/demonstration.md` (+ fichiers corrigés).
- **Dépendances :** I-05, B1-19, B1-20, B2-23.
- **Résultat attendu :** recette sans anomalie bloquante ; démonstration maîtrisée par les deux.
- **Vérifications :** toutes les cases de H cochées ou justifiées ; démonstration complète réussie sur un clone neuf, dans le temps imparti.
- **Commit :** `Documenter la recette et corriger les anomalies`

#### I-07 — Préparer la version finale livrable
- **Binôme :** les deux (**B1 pilote**, B2 teste sur une machine propre).
- **Objectif :** livraison.
- **Instructions :** assembler `docs/NOTE_DE_RECHERCHE.md` (ordre du cahier : §4 puis §6, réponses reprises de `recherche_b1.md` et `recherche_b2.md`, section « Points ouverts » issue de A.7) ; README final (présentation, prérequis, installation, configuration, base de données avec script SQL et jeu de démo, lancement, comptes de démonstration, structure, tests, liens vers `docs/`, limites connues) ; suivi finalisé (statuts, dates, journal de séance, répartition globale, bilan ; **structure du fichier inchangée**, rendu en Markdown) via `Mettre à jour le suivi d'avancement` ; B2 clone sur une machine propre et suit le README ; PR `dev → main`, tag `v1.0.0`, adresse du dernier commit reportée dans le suivi.
- **Fichiers :** `docs/NOTE_DE_RECHERCHE.md`, `README.md`, `docs/Flightphp-Avancement-20260712.md`.
- **Dépendances :** I-06.
- **Résultat attendu :** version finale livrable sur `main`.
- **Vérifications :** clone neuf + README = application opérationnelle ; `tests/lancer_tous.sh` OK ; `git status` propre ; aucun secret, `.sqlite` ou `config.php` versionné ; tous les livrables du cahier présents.
- **Commit :** `Préparer la version finale livrable`

---

## H. Vérification finale des exigences du professeur

### H.1 Livrables (CDC §8)
- [ ] Dépôt Git propre, historique lisible (un commit par étape, messages en français), `README.md` d'installation et de lancement
- [ ] `database/schema.sql` + `database/seed.sql` ; base créée par `php bin/installer_base.php`
- [ ] Maquettes dans `docs/design/maquettes/` (B1 et B2), états inclus
- [ ] Application fonctionnelle (niveaux 1, 2, 3)
- [ ] `docs/NOTE_DE_RECHERCHE.md` : une réponse de 3 à 5 lignes par piste, ≥ 1 source fiable, chiffres sourcés, points ouverts signalés
- [ ] Fichier de suivi `docs/Flightphp-Avancement-20260712.md` complété, structure inchangée, rendu en Markdown

### H.2 Démonstration attendue
- [ ] S'inscrire
- [ ] Créer un client et une commande
- [ ] Filtrer une liste
- [ ] Tenter une action interdite (refus visible : 403 ou 404 selon le cas)
- [ ] Supprimer avec confirmation
- [ ] Consulter le tableau de bord
- [ ] Chaque membre sait présenter **tous** les écrans

### H.3 Les dix besoins
- [ ] **Authentification** : inscription, connexion, déconnexion, réinitialisation ; mot de passe haché ; message d'erreur unique ; limite de tentatives ; jeton expirant ; aucun secret versionné
- [ ] **Autorisation** : 4 rôles conformes à A.3 ; **chaque** route (page et API) protégée côté serveur ; rôle jamais lu de la requête ; commandes d'autrui inaccessibles
- [ ] **Navigation** : menu par rôle, une adresse par écran, fil d'Ariane, 404 HTML et JSON, aucun lien mort
- [ ] **Liste** : clients, types de billet (produits) et commandes (+ événements, comptes, journal) avec pagination serveur, tri, recherche avec délai, filtres, état vide, état conservé dans l'URL
- [ ] **Détail** : fiches avec données liées, 404 sur identifiant inexistant, pas de N+1, aucune donnée sensible exposée, actions masquées et refusées sans droit
- [ ] **Formulaire** : validation serveur autoritaire, erreurs par champ, saisie conservée, pas de double envoi (bouton + `cle_idempotence`)
- [ ] **Suppression** : confirmation, suppression logique/définitive conformes à RG-09, pas d'orphelins, corbeille, journal
- [ ] **Tableau de bord** : indicateurs clés et graphique, période, date des données, totaux cohérents avec les listes
- [ ] **Profil** : profil, mot de passe avec ancien mot de passe, e-mail avec mot de passe actuel, préférences persistantes
- [ ] **Retour utilisateur** : succès, erreurs génériques avec référence, chargement, états vides, texte + icône (jamais la couleur seule)

### H.4 Stack et architecture
- [ ] PHP + FlightPHP (routes `Flight::route`/`Flight::group`, gardes en middlewares) ; HTML/CSS (Bootstrap local) ; JavaScript vanilla (modules ES) ; SQLite + PDO
- [ ] MVC respecté : aucun SQL hors modèles, aucune règle métier dans les vues ou le JS, contrôleurs fins, règles dans les services
- [ ] Arborescence conforme à la section C ; aucun fichier hors plan ; aucune dépendance Composer en plus de `flightphp/core`
- [ ] Chaque choix technique justifié (A.5) et repris dans la note

### H.5 AJAX
- [ ] Toutes les pages de données passent par `fetch()` via `noyau/api.js`
- [ ] Format JSON conforme à B.8 ; codes HTTP conformes
- [ ] Jeton CSRF envoyé sur toute requête non-GET ; 401 → redirection vers la connexion
- [ ] Annulation de la requête précédente à chaque nouvelle recherche
- [ ] Les quatre états (chargement, succès, erreur, vide) existent sur chaque écran

### H.6 Règles de gestion et données
- [ ] RG-01 à RG-20 vérifiées (cas de refus 409/422 testés)
- [ ] Aucune survente, y compris sous accès simultané ; un billet ne peut pas être utilisé deux fois
- [ ] Contraintes de `schema.sql` effectives (`CHECK`, `UNIQUE`, clés étrangères actives)
- [ ] Données de démonstration cohérentes (stocks, totaux, billets)

### H.7 Intégration des deux parties
- [ ] Les contrats (`docs/contrat_api.md`) correspondent au code réel
- [ ] `tests/lancer_tous.sh` passe sur `dev` puis sur `main`
- [ ] Aucune étape non intégrée ; tags `contrats-v1`, `jalon-socle`, `jalon-niveau-1/2/3`, `v1.0.0` posés

### H.8 Exécutable et présentable
- [ ] Clone neuf + README = application opérationnelle sans intervention hors README
- [ ] Interface cohérente (charte, composants), responsive, navigable au clavier
- [ ] Aucun secret, `config.php`, `.sqlite`, journal ou `vendor/` dans le dépôt

### H.9 Conventions
- [ ] Code, commentaires et libellés métier en français, hors noms imposés par les outils
- [ ] Messages de commit en français clair, conformes à la section G
- [ ] `php -l` sans erreur sur tous les fichiers PHP

---

## Annexe 1 — Correspondance avec le fichier de suivi du professeur

À remplir **sans changer la structure** du fichier. Choix de départ à indiquer à l'étape 3 : **minimal** (barrer « squelette »).

| Étape du suivi | Étapes du plan |
|---|---|
| 1 Organisation du binôme | C-01 |
| 2 Environnement installé | C-02 |
| 3 Premier « Hello » avec Flight | B1-01 |
| 4 Cahier des charges lu et note de recherche commencée | B1-02, B2-04 (note commencée), B1-19, B2-23 |
| 5 Modèle de données et base SQLite | B2-01, B2-02, B2-03, B1-04 |
| 6 Première entité de bout en bout (clients) | Liste et pagination : B1-11 · Détail et page 404 : B1-12 · Création avec validation serveur et modification : B1-13 · Suppression avec confirmation : B1-14 |
| 7 Authentification et rôles | Inscription : B1-08 · Connexion avec mot de passe haché et déconnexion : B1-09 · Protection des pages et contrôle des droits sur chaque route : B1-07, B1-10, I-02 · Test de sécurité (changer l'identifiant dans l'adresse) : I-02 |
| 8 Maquettes et retours visuels | B1-03, B2-05, B2-06 (messages, état vide, chargement) |
| 9 Jalon de fin de séance | I-02 |
| Journal de séance, répartition globale, bilan | « Mettre à jour le suivi d'avancement » après chaque séance ; finalisation en I-07 |

Mises à jour du suivi : uniquement aux étapes C et I et par des commits `Mettre à jour le suivi d'avancement`, toujours après `git pull` (lignes du journal ajoutées, jamais réécrites).

## Annexe 2 — Contrôle de cohérence (fonctionnalité → emplacement → étape)

| Fonctionnalité | Routes / contrôleur | Fichiers principaux | Étapes |
|---|---|---|---|
| Authentification | B.6 « Système et authentification » · `AuthentificationControleur` | `AuthentificationService`, `UtilisateurModele`, `TentativeConnexionModele`, `views/authentification/*` | B1-07, 08, 09, 18 |
| Droits et menu | `GardeDroit`, `Autorisation` | `droits.php`, `menu.php`, `docs/droits_par_role.md` | B1-02, B1-07 |
| Clients | `ClientControleur` | `ClientModele`, `views/clients/*`, `clients.js` | B1-11 à B1-14 |
| Comptes, profil | `UtilisateurControleur`, `ProfilControleur` | `views/utilisateurs/*`, `views/profil/*` | B1-10, B1-15 |
| Journal, historique | `JournalControleur` | `JournalService`, `journal/historique.php` | B1-05, B1-16, I-05 |
| Corbeille | `CorbeilleControleur` | `BaseModele` (restauration, purge) | B1-04, B1-17 |
| Catégories | `CategorieControleur` | `CategorieModele`, `views/categories/*` | B2-08 |
| Événements | `EvenementControleur` | `EvenementModele`, `StockService`, `views/evenements/*` | B2-09 à B2-12 |
| Types de billet (produits) | `TypeBilletControleur` | `TypeBilletModele`, `views/types_billet/*` | B2-13, B2-14 |
| Catalogue public, accueil | `CatalogueControleur` | `views/catalogue/*` | B2-15 |
| Commandes | `CommandeControleur` | `CommandeService`, `CommandeModele`, `LigneCommandeModele`, `views/commandes/*` | B2-16 à B2-19, B2-21 |
| Billets, contrôle d'entrée | `BilletControleur` | `BilletService`, `BilletModele`, `views/billets/*` | B2-19, B2-20 |
| Tableau de bord | `TableauBordControleur` | `TableauBordService`, `graphique.js` | B2-22 |
| Gabarit, composants, listes | — | `layouts/*`, `partiels/*`, `interface.js`, `liste.js`, `url.js` | B2-06, B2-07 |
| Base de données | — | `schema.sql`, `seed.sql`, `installer_base.php` | B2-01 à B2-03, B1-04 |
| Erreurs et réponses | `GestionnaireErreurs`, `ReponseJson` | `app/erreurs/*`, `views/erreurs/*` | B1-05, B2-06 |