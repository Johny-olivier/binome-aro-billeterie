# Maquettes et parcours — Gargotte

Rendus réels avec Playwright, navigateur Chromium, base réinstallée (`php bin/install.php --force`), compte `admin@gargotte.fr`, mot de passe `password`. Images dans `docs/maquettes/`. Design précis dans `docs/charte-graphique.md`. Pas d'image externe inventée. Pas de test avec personne extérieure au binôme.

## Maquettes des écrans principaux

| Écran | Fichier | Largeur | Contenu vérifié |
|---|---|---|---|
| Connexion | `login-desktop.png`, `login-mobile.png` | 1440 / 375 | Carte centrée, e-mail, mot de passe, CSRF, erreurs, inscription, marque Gargotte, page connexion |
| Tableau de bord | `dashboard-desktop.png`, `dashboard-mobile.png` | 1440 / 375 | KPIs, période, aujourd'hui, graphique barres, commandes à traiter, navigation, fil d’Ariane, responsive |
| Commandes | `orders-list-desktop.png` | 1440 | Filtres, tri, recherche, pagination, statuts, KPIs, actions ; responsive testée 375 / 768 / 1024 |
| Nouvelle commande | `order-form-desktop.png`, `order-form-mobile.png` | 1440 / 375 | Client, produits multiples, quantités, `unit_price`, sous-totaux, total auto, ajouter/retirer, enregistrer brouillon, erreurs, mobile |
| Clients | `customers-list-desktop.png` | 1440 | Recherche, tri, pagination, création, corbeille, actions ; détail + formulaire testés |
| Carte produits | `products-list-desktop.png` | 1440 | Recherche, catégorie, tri, pagination, prix, stock, corbeille, actions ; détail + formulaire testés |
| Catégories | `categories-desktop.png` | 1440 | Création/modification, doublon, produits liés, corbeille, restauration, purge admin |
| Profil | `profile-desktop.png` | 1440 | Informations, e-mail + mot de passe actuel, changement mot de passe, accès comptes admin, aucun rôle éditable |
| Comptes | `users-desktop.png` | 1440 | Liste, création, rôle, protection admin, menu par rôle |
| Mot de passe oublié | `forgot-password-desktop.png` | 1440 | Demande de lien, message identique si adresse inconnue |
| Alertes tableau de bord | `dashboard-alertes-desktop.png` | 1440 | Stock bas, commande en retard, liens filtrés |
| Journal | `journal-desktop.png` | 1440 | Filtres action/utilisateur/dates, admin seulement |
| Corbeille | `corbeille-desktop.png`, `corbeille-mobile.png` | 1440 / 375 | Clients, catégories, produits supprimés, restauration, purge admin |
| Historique commande | `order-history-desktop.png` | 1440 | Statuts datés avec utilisateur |
| Préférences | `profile-preferences-desktop.png` | 1440 | Langue fr/en, alertes activées/désactivées |

## Scénario « prendre une commande »

1. Connexion `serveur@gargotte.fr`, `serveuse@gargotte.fr`, `gerant@gargotte.fr` ou `admin@gargotte.fr`. Mot de passe `password`.
2. `/admin/orders/create`.
3. Choisir **Jean Dupont**.
4. Ajouter **Soupe du jour** quantité 1 + **Steak frites** quantité 1, ou autre produit + plusieurs lignes.
5. Vérifier prix unitaire, sous-total, total auto. Ex. `13,50 €`, `15,50 €`, `31,00 €`, `8,00 €`. Suppression de ligne. Ajout ligne.
6. Ligne vide permise seulement si totalement vide. Quantité invalide → erreur + saisie. Produit inexistant/inactif → refus.
7. Enregistrer brouillon. Post/Redirect/Get vers `/admin/orders/@id`. Flash. Fil d’Ariane. Statut **Brouillon**. Total serveur identique.
8. Modifier brouillon. Données renvoyées. Enregistrer.
9. Gestionnaire/admin : **Valider la commande** → **Validée**. **Marquer comme livrée** → **Livrée**. Transition inverse refusée. Utilisateur non gestionnaire sur commande autrui → accès refusé.
10. Annuler (gestionnaire/admin) brouillon ou validée avec confirmation. Commande livrée/annulée ne peut plus évoluer.
11. Retour liste + filtres conservés. Retour arrière + refresh sans renvoi accidentel.

## Niveau 3 : démonstration

1. Demander un mot de passe oublié, ouvrir le lien dans `storage/logs/emails.log`, changer le mot de passe. Réutiliser le lien : refusé.
2. S’inscrire avec une nouvelle adresse, essayer d’ouvrir les clients : bloqué. Ouvrir le lien de vérification reçu dans le fichier d’e-mails, puis les clients s’ouvrent.
3. Changer un statut de commande, ouvrir son détail et montrer l’historique.
4. Supprimer un client sans commande, le retrouver dans `/admin/corbeille`, restaurer. Purge définitive seulement en administrateur.
5. Tableau de bord : `Salade fraîche` est en stock bas dans le jeu de démonstration, la commande #7 est en retard. Cliquer sur les liens.
6. Profil : passer en English, désactiver les alertes, se déconnecter, se reconnecter depuis une autre session : les choix restent.
7. Journal en administrateur : retrouver connexion refusée, suppression et changement de statut.
8. Couper la connexion dans le navigateur, envoyer un formulaire, voir le message, remettre la connexion, cliquer Réessayer : une seule ligne créée.

## Démonstration finale

Rejouer `php bin/install.php --force`. Sessions serveur + gestionnaire + admin.

- **S'inscrire**, puis se connecter. Connexion + mot de passe haché + déconnexion.
- **Créer un client avec erreur volontaire**. Ex. nom `A`, téléphone `xx`, e-mail `pas-un-mail`. 422. Erreurs près des champs. Saisie. Correction. Succès. Édition. Fiche + données liées.
- **Créer une commande de deux lignes** pour ce client. Vérifier `SUM(unit_price * quantity)`, `unit_price`, `order_id`, `product_id`, statuts. `order_lines`. Total.
- **Filtrer et trier la liste des commandes.** Recherche client / n°. Statut. Date. Client. Tri colonnes. Page. Filtres URL. Ouvrir détail.
- **Tenter une action interdite avec un compte utilisateur.** Tableau de bord. Produit/catégorie. Commande d'autre. Changement statut. Suppression. Compte. Injection `role`, `is_admin`, `user_id`, `id`, `password`. Accès par identifiant. Refus clair `/403`. Contrôle serveur. Aucune mutation.
- **Supprimer un élément avec confirmation.** Client ou produit ou catégorie sans liens ; retrait produit avec commandes intactes. Confirmation. `deleted_at`. Listes. Commandes liées. Corbeille. Restauration. Purge admin si données liées absentes. Blocage si données liées.
- **Consulter le tableau de bord.** Jour / 7j / 30j / mois. Chiffre d'affaires `validated` + `delivered`. Commandes du jour. En attente. Panier moyen. Graphique. `OrderModel::summary`. `OrderModel::sum`. SQL. Cohérence totaux listes.
- **Changer son mot de passe en saisissant l'ancien.** Ancien incorrect refusé. Nouveau + confirmation + différence + 8 caractères. Restaurer `password` ou `php bin/install.php --force` pour démo.

## Vérifications

- Lint `find app bin -name '*.php' -exec php -l {} \;`. OK.
- `php bin/install.php`. `php bin/install.php --force`.
- SQLite `PRAGMA integrity_check`. `PRAGMA foreign_key_check`. `PRAGMA table_info`. Tables `users`, `customers`, `categories`, `products`, `orders`, `order_lines`. FK + `CHECK` + `UNIQUE`. DB reset.
- Suite HTTP + FlightPHP + CSRF + rôles + validation + erreurs + CSRF + injection. Suite `test_gargotte` 65 + catégorie + perf + scénario. Résultat vert.
- Playwright. Custom selects. Recherche débounce. Tri/filtres. Pagination. Multi-lignes. Total JS + serveur. Erreurs. CSRF. Corbeille. Profil. Confirmation.
- Contraste WCAG calculé. Cibles. Clavier structurel. `document.fonts`. Manrope. Overflow. Console `error` / `warning`. Screenshots.
- Responsive 375 / 768 / 1024 / 1440. Mobile nav + topbar. Tables `.table-wrap`. Formulaires. `.period-switch`. `scrollWidth <= innerWidth`.
- PHP syntaxe + DB + docs. Pas de secret. `git diff`. `git diff --check`. Fichiers interdits scan. Git branches.

### Prototyper et tester

Prototyper avec Figma / FigJam ou Excalidraw. Rendus réels Playwright. Petit test utilisateur. Source : Figma https://www.figma.com ; Excalidraw https://excalidraw.com ; NN/g Card Sorting https://www.nngroup.com/articles/card-sorting-definition/ ; Storytelling with Data https://www.storytellingwithdata.com/blog ; W3C WAI Form Validation https://www.w3.org/WAI/tutorials/forms/validation/

## Points laissés ouverts

- Test externe non réalisé. Pas de retour inventé.
- Reset password par e-mail, vérification e-mail, préférences/langue/notifications, `AuditLog`, historique détaillé, suppression logique commandes, corbeille avancée : non implémentés niveau 3 ou hors niveau 1-2.
- Pas d'audit humain lecteur d'écran / expert a11y. Pas de test avec personne extérieure.
- Pas d'inspection image par modèle sans vision. Captures vérifiées structurellement + DOM + screenshots.
- Push/PR + rename distant déjà fait dans session ; push non fait. **Repo renommé `binome-aro-gargotte`.**
