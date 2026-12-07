# Maquettes basse fidélité — écrans du Binôme 1

> Livrable **B1-03** · outil : **HTML statique + CSS écrits à la main** (aucun outil de maquettage externe, aucun export Figma).
> Aucune connexion au serveur : les maquettes s'ouvrent directement dans un navigateur.

## 1. Contenu

| Fichier | Écrans couverts | Rôles |
|---|---|---|
| `index.html` | Galerie et tableau de couverture des états | Tous |
| `authentification.html` | Inscription, connexion, mot de passe oublié, réinitialisation | Visiteur |
| `profil.html` | Profil, mot de passe, préférences | Utilisateur, gestionnaire, administrateur |
| `comptes.html` | Liste des comptes, fiche d'un compte (rôle, statut) | Administrateur |
| `clients.html` | Liste, fiche, formulaire de création/modification | Utilisateur, gestionnaire, administrateur |
| `journal.html` | Journal global, bloc d'historique d'une fiche | Gestionnaire, administrateur |
| `corbeille.html` | Liste par type, restauration, purge avec modale | Gestionnaire (restaurer), administrateur (purger) |
| `erreurs.html` | 403, 404, 500 | Tous |
| `style.css` | Styles communs (palette grise neutre, volon­tairement basse fidélité) | — |
| `maquettes.js` | Bascule des états Normal / Chargement / Vide / Erreur / Succès | — |

**Nombre d'écrans maquettés : 16** (4 + 1 + 2 + 3 + 2 + 1 + 3).

## 2. Les cinq états

Chaque carte d'écran porte une barre de boutons qui bascule l'affichage :

| État | Ce qui est montré |
|---|---|
| **Normal** | Données représentatives, actions disponibles. |
| **Chargement** | Squelette ou indicateur, actions désactivées, jamais de données partielles présentées comme complètes. |
| **Vide** | Message explicite et action de sortie (« Réinitialiser les filtres ») quand l'écran peut être vide. |
| **Erreur** | Message compréhensible, erreurs rattachées aux champs pour les formulaires, référence courte pour les erreurs serveur. |
| **Succès** | Confirmation de l'action et conséquence attendue (redirection, rechargement, journal). |

Les états sans objet sont **expliqués** dans la maquette (par exemple : un formulaire vide est l'état normal) au lieu d'être laissés vides. Le tableau de couverture de `index.html` liste les cas.

## 3. Décisions de maquettage

- **Basse fidélité** : palette grise neutre, zones à construire en traits pointillés, aucun logo, aucune image. La charte graphique, la typographie et les composants définitifs appartiennent à B2-04/B2-06 : ces maquettes fixent la structure, la hiérarchie et les états, pas l'habillage.
- **Authentification** : carte unique centrée, une colonne, boutons arrondis ; boutons Google/Facebook présents mais non fonctionnels. Réponse identique pour un e-mail inconnu (anti-énumération).
- **Navigation** : le menu esquissé dans chaque maquette suit `app/config/menu.php` et est filtré selon le rôle annoncé. Aucune entrée de menu ne pointe vers une route absente du contrat B.6.
- **Listes** : recherche, filtres et pagination visibles ; l'état des filtres vit dans l'URL ; retour depuis une fiche = page et filtres conservés.
- **Formulaires** : un libellé par champ, astérisque sur les champs obligatoires, message d'erreur sous le champ concerné, saisie conservée après erreur, bouton désactivé pendant l'envoi.
- **Actions destructrices** : modale de confirmation nommant l'élément ; suppression logique vers la corbeille ; purge définitive réservée à l'administrateur.
- **Erreurs** : gabarit unique 403/404/500, message sans détail technique, référence `E-XXXXXX` pour retrouver la trace dans `storage/logs/erreurs.log`.
- **Accessibilité** (à vérifier à l'intégration) : boutons d'état réels avec `aria-pressed`, en-têtes de tableau `scope="col"`, aucun état signalé par la couleur seule, contrastes suffisants même en gris.

## 4. Vérification

- Ouvrir `index.html` dans un navigateur, puis chaque fichier depuis la navigation.
- Sur chaque écran, cliquer les cinq boutons d'état et vérifier que le bloc correspondant apparaît.
- Vérifier la cohérence avec `docs/design/architecture_information.md` (menu) et `docs/droits_par_role.md` (rôles).
- Vérifier l'affichage à 375 px, 768 px et 1024 px de large (les grilles passent en une colonne sur mobile).

## 5. Limites connues

- Le tri par cartes prévu à B1-02 n'a pas encore été réalisé : le menu esquissé est le découpage prévisionnel et pourra être ajusté (voir `architecture_information.md` §3.2).
- Les maquettes ne remplacent pas le test utilisateur : B1-20 mesurera les parcours sur l'application réelle ou sur ces écrans.
- Aucune interaction métier n'est simulée (pas de calcul de total, pas de validation réelle) : c'est volontaire pour un livrable basse fidélité.
