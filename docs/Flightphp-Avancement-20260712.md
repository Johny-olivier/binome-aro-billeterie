# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Johny-olivier |
| ETU 1 (numéro étudiant du membre 1) | ETU004282 |
| Membre 2 (nom, prénom) | hectorfresh |
| ETU 2 (numéro étudiant du membre 2) | ETU4275 |
| Contexte choisi (gargote, papeterie, autre) | Billeterie |
| Nom du projet | BilleterieApp |
| Adresse du dépôt Git | https://github.com/Johny-olivier/binome-aro-billeterie.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | À faire | … |
| 2 | Environnement installé | À faire | … |
| 3 | Premier « Hello » avec Flight | À faire | … |
| 4 | Cahier des charges lu et note de recherche commencée | En cours | … |
| 5 | Modèle de données et base SQLite | À faire | … |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | En cours | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [ ] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** B1 (ETU004282) : dépôt, `.gitignore`, règles, structure, remote GitHub poussé (`main` et `dev`). B2 (hectorfresh) : accepter l'invitation, cloner et pousser une branche d'essai.

**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.3.6 — minimum 8.2)
- [x] Composer installé (version : 2.7.1)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [ ] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** client `sqlite3` absent en ligne de commande ; l'inspection de la base se fera avec `php -r` (prévu par le plan). Le script `bin/verifier_environnement.php` répond « OK » chez le membre 1 ; à exécuter chez le membre 2.

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : **minimal** / ~~squelette~~
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

Le navigateur demande `GET /`. `public/index.php` charge l'autoload de Composer puis `app/config/bootstrap.php` (configuration, fuseau horaire, chemin des vues, routes). `app/config/routes.php` inclut `app/routes/systeme.php`, où `Flight::route('GET /', …)` associe l'adresse à la fonction qui rend la vue `provisoire` dans le gabarit `layouts/principal`, renvoyé en HTML.

---

## Étape 4 : Cahier des charges et note de recherche

- [ ] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| Catalogue public | ✓ | ✓ | ✓ | ✓ |
| Profil | ✗ | ✓ | ✓ | ✓ |
| Clients : voir, créer, modifier | ✗ | ✓ | ✓ | ✓ |
| Clients : supprimer | ✗ | ✗ | ✓ | ✓ |
| Catégories, événements, types de billet : voir | ✗ | ✓ | ✓ | ✓ |
| Catégories, événements, types de billet : gérer | ✗ | ✗ | ✓ | ✓ |
| Commandes : créer, voir, modifier, confirmer, annuler | ✗ | siennes | toutes | toutes |
| Commandes : rembourser, supprimer | ✗ | ✗ | ✓ | ✓ |
| Billets : contrôle d'entrée | ✗ | ✓ | ✓ | ✓ |
| Tableau de bord, journal, corbeille (restaurer) | ✗ | ✗ | ✓ | ✓ |
| Corbeille : purger | ✗ | ✗ | ✗ | ✓ |
| Comptes : gérer | ✗ | ✗ | ✗ | ✓ |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| Authentification et autorisation : quelle différence ? | L'authentification vérifie l'identité, l'autorisation vérifie les droits, pour chaque page et chaque action. Les deux contrôles sont indépendants. | À compléter (lecture humaine) |
| Où vérifier les droits ? | Côté serveur, à l'entrée de chaque route ; masquer un bouton n'est qu'un confort. La propriété des données s'ajoute au rôle. | À compléter (lecture humaine) |
| Que désigne un persona ? Un parcours ? | Archétype d'utilisateur (profil, objectifs, frustrations) et suite d'étapes pour atteindre un objectif. | À compléter (lecture humaine) |
| Comment organiser un menu ? Que montre un tri par cartes ? | Regrouper par tâches, libellés stables, niveaux limités ; le tri par cartes fait émerger les groupes attendus. | À compléter (lecture humaine) |

---

## Étape 5 : Modèle de données et base SQLite

- [ ] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [ ] Fichier `schema.sql` écrit
- [ ] Fichier `seed.sql` avec des données de démonstration
- [ ] Base SQLite créée à partir des scripts
- [ ] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ ] | … | … |
| Connexion avec mot de passe haché | [ ] | … | … |
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [x] Croquis ou maquettes des écrans principaux ajoutés au dépôt — écrans B1 (16 écrans, `docs/design/maquettes/b1/index.md`) ; écrans billetterie à ajouter par B2-05
- [x] Messages de succès et d'erreur présents
- [x] État « liste vide » présent
- [x] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** pour les maquettes B1, basse fidélité volontaire (gris neutres, traits pointillés, HTML/CSS sans outil externe) : elles fixent la structure, la hiérarchie et les cinq états, pas l'habillage. Carte unique centrée pour l'authentification (boutons sociaux présents, non fonctionnels) ; tableaux sans carte imbriquée ; modale de confirmation pour toute action destructrice. La palette, la typographie et les composants définitifs relèvent de B2-04/B2-06.

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 07/12/2026 | — | C-01 dépôt et règles ; C-02 vérification de l'environnement ; B1-01 FlightPHP et première page ; B1-02 droits, menu, personas, début de recherche ; B1-03 maquettes B1 (16 écrans, 5 états) | B1-04 en attente du schéma SQL et de l'installateur de B2 ; tri par cartes ; sources de recherche | Schéma/seed SQL non encore livrés par B2 |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | Dépôt, structure, environnement, socle FlightPHP, droits et menu, documentation de conception (personas, parcours, architecture de l'information), maquettes des écrans B1. |
| Membre 2 | Modèle de données et scripts SQL, design system et front commun, billetterie (référentiels, commandes, billets, tableau de bord), recette. |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
