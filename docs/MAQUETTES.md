# Maquettes et parcours — Gargotte

Rendus réels (Playwright, navigateur Chromium, base réinstallée `php bin/install.php --force`, compte `admin@gargotte.fr`, mot de passe `password`). Les images sont dans `docs/maquettes/`. Le design précis est dans `docs/CHARTE_GRAPHIQUE.md`. Aucune image externe inventée ; aucun test avec personne extérieure au binôme n'a eu lieu.

## Maquettes des écrans principaux

| Écran | Fichier | Largeur | Contenu vérifié |
|---|---|---|---|
| Connexion | `login-desktop.png`, `login-mobile.png` | 1440 / 375 | Carte centrée, e-mail, mot de passe, CSRF caché, erreurs, inscription, marque Gargotte, page connexion |
| Tableau de bord | `dashboard-desktop.png`, `dashboard-mobile.png` | 1440 / 375 | KPIs, période, aujourd'hui, graphique barres, commandes à traiter, navigation, fil d’Ariane, responsive sans overflow |
| Commandes | `orders-list-desktop.png` | 1440 | Filtres, tri, recherche, pagination, statuts, KPIs, actions, responsive vérifiée 375/768/1024 en test DOM |
| Nouvelle commande | `order-form-desktop.png`, `order-form-mobile.png` | 1440 / 375 | Client, produits multiples, quantités, `unit_price`, sous-totaux, total auto, ajouter/retirer, enregistrer brouillon, erreurs, mobile |
| Clients | `customers-list-desktop.png` | 1440 | Recherche, tri, pagination, création lien, corbeille (gestionnaire+), actions, détail/formulaire vérifiés |
| Carte produits | `products-list-desktop.png` | 1440 | Recherche, catégorie, tri, pagination, prix, stock, corbeille, actions, détail/formulaire vérifiés |
| Catégories | `categories-desktop.png` | 1440 | Création/modification, doublon, produits liés, corbeille, restauration, suppression définitive (admin) |
| Profil | `profile-desktop.png` | 1440 | Informations, e-mail + mot de passe actuel, changement mot de passe, accès comptes (admin), aucun rôle éditable |
| Comptes | `users-desktop.png` | 1440 | Liste, création, rôle, protection admin, menu rôle personnalisé |

## Scénario « prendre une commande » (testé sans erreur, données remises au jeu de démo)

1. Connexion `serveur` / `serveur@gargotte.fr` (`password`) ou `admin`.
2. `/admin/orders/create`.
3. Choisir **Jean Dupont**.
4. Ajouter **Soupe du jour** quantité 1 + **Steak frites** quantité 1 (ou plusieurs lignes) ; vérifier prix unitaire recopié, sous-total, total auto (ex. `13,50 €`, `15,50 €`, `31,00 €` selon choix), suppression de ligne, ajout ligne.
5. Vérifier qu'une ligne vide est permise seulement si entièrement vide ; quantité invalide → erreur + saisie conservée ; produit inexistant/inactif → refus.
6. Enregistrer le brouillon → Post/Redirect/Get vers `/admin/orders/@id`, flash succès, fil d’Ariane, statut **Brouillon**, total serveur identique.
7. Modifier le brouillon (données renvoyées) ; enregistrer.
8. Gestionnaire/admin : **Valider la commande** → **Validée** ; **Marquer comme livrée** → **Livrée** ; transition inverse refusée. Utilisateur non gestionnaire sur commande autrui → **Accès refusé**.
9. Annuler (gestionnaire/admin) un brouillon ou une validée avec confirmation ; commande livrée/annulée ne peut plus évoluer.
10. Revenir liste + filtres conservés ; retour arrière + rafraîchissement sans renvoi accidentel.

## Démonstration finale proposée (rejouer `php bin/install.php --force`, session serveur + gestionnaire + admin)

- **S'inscrire**, puis se connecter (mot de passe haché, session) / connexion compte de démo ; déconnexion.
- **Créer un client avec une erreur volontaire** (ex. nom `A`, téléphone `xx`, e-mail `pas-un-mail`) → 422, erreurs près des champs, saisie conservée, correction → succès ; édition ; fiche + données liées.
- **Créer une commande de deux lignes** pour ce client (deux produits quantité 1 ou plus) ; total vérifié `SUM(unit_price * quantity)`, `unit_price` recopié, `order_id`, `product_id`, statuts.
- **Filtrer et trier la liste des commandes** (recherche client/n°, statut, date, client, tri colonnes, page, filtres URL) puis ouvrir le détail d'une commande.
- **Tenter une action interdite avec un compte utilisateur** : tableau de bord, produit/catégorie, commande d'un autre, changement statut, suppression, compte, injection `role`, accès par identifiant → refus clair `/403`, contrôles serveur, aucune modification.
- **Supprimer un élément avec confirmation** (client ou produit ou catégorie sans liens, ou retrait produit avec commandes intactes) ; vérifier `deleted_at`, listes/recherches, commandes liées ; corbeille + restauration ; **suppression définitive admin + blocage données liées**.
- **Consulter le tableau de bord** (jour/7j/30j/mois) ; vérifier chiffre d'affaires `validated`+`delivered`, commandes du jour, en attente, panier moyen, graphique ; totaux identiques `OrderModel::summary` vs `OrderModel::sum` vs SQL.
- **Changer son mot de passe en saisissant l'ancien** ; ancien incorrect refusé ; nouveau + confirmation + différence + 8 caractères ; restaurer mot de passe de démonstration `password` ou `php bin/install.php --force`.

## Parcours testés automatiquement

- **HTTP/FlightPHP + CSRF + rôles + validations** : suite `test_gargotte.py` (65 contrôles + catégories restauration/purge + scénario perf), résultat **tout vert** avant reset DB.
- **Lint** : `find app bin -name '*.php' -exec php -l {} \;`, résultat **aucune erreur**.
- **SQLite** : `php bin/install.php`, `php bin/install.php --force`, `PRAGMA integrity_check`, `PRAGMA foreign_key_check`, `PRAGMA table_info`, tables `users`, `customers`, `categories`, `products`, `orders`, `order_lines`, comptes/categories/produits/commandes/lignes vérifiés ; contraintes + index.
- **Playwright navigateur** : pages publiques + admin + rôles ; connexion + inscription ; custom selects ; recherche débounce ; tri/filtres ; pagination ; formulaire multi-lignes ; total JS + total serveur ; erreurs volontaires ; CSRF ; corbeille ; profil ; contraste WCAG calculé ; cibles tactiles ; overflow horizontal ; console `error`/`warning`.
- **Responsive** : 375, 768, 1024, 1440 px ; mobile navigation + mobile topbar + tables `.table-wrap` + formulaires + `.period-switch` scroll + no horizontal body overflow.
- **Police** : `document.fonts.check`, `Manrope` `latin` + `latin-ext`, accents FR, graisses `200 800`, tous `font-family` tokens → Manrope.

## Points laissés ouverts

- **Test avec une personne extérieure au binôme non réalisé.**
- Réinitialisation mot de passe par e-mail, vérification e-mail, préférences/langue/notifications, journal `AuditLog`, historique détaillé complet, suppression logique commandes : **non implémentés** (niveau 3 ou hors niveau 1-2), recherche sourcée conservée.
- Pas de claim de compatibilité totale lecteur d'écran au-delà des vérifications structurelles + WCAG automatiques + contraste mesuré + cibles + `aria-*` ; pas d'audit expert humain.
- Aperçu image impossible dans cet environnement modèle (captures vérifiées structurellement + DOM + screenshot fichiers commités).
