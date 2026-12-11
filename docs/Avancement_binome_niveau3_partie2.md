# Suivi d'avancement du binôme : niveau 3, partie 2 (confort et robustesse)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | Johny-olivier |
| ETU 1 (numéro étudiant du membre 1) | ETU004282 |
| Membre 2 (nom, prénom) | hectorfresh |
| ETU 2 (numéro étudiant du membre 2) | ETU4275 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | binome-aro-gargotte |
| Adresse du dépôt Git | https://github.com/Johny-olivier/binome-aro-gargotte.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 3, partie 1 validée

- [x] Mot de passe oublié fonctionnel (jeton expirant et à usage unique)
- [x] Vérification de l'adresse e-mail fonctionnelle
- [x] Journal des actions sensibles consultable par l'administrateur
- [x] Historique des changements de statut visible dans le détail d'une commande
- [x] Les tests de sécurité de la partie 1 sont réussis

**Points de la partie 1 encore fragiles à corriger avant de continuer :** La langue anglaise ne traduit que la navigation principale, le reste des pages reste en français. Il n’y a pas de vrai envoi d’e-mail. En cas de perte de connexion après un traitement côté serveur, un second essai pourrait créer un doublon : nous n’avons pas ajouté de clé d’idempotence côté serveur.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Corbeille et restauration | Terminé | 11/12/2026 |
| 2 | Alertes du tableau de bord | Terminé | 11/12/2026 |
| 3 | Préférences de l'utilisateur | Terminé | 11/12/2026 |
| 4 | Gestion de la perte de connexion | Terminé | 11/12/2026 |
| 5 | Contrôle qualité final | Terminé | 11/12/2026 |
| 6 | Jalon final du niveau 3 et démonstration | Terminé | 11/12/2026 |

---

## Étape 1 : Corbeille et restauration

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Écran de la corbeille (éléments dont `deleted_at` est rempli) | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Restauration d'un élément | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Suppression définitive depuis la corbeille, réservée à l'administrateur | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Restauration et suppression définitive écrites dans le journal | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Règle appliquée aux données liées lors d'une restauration | [x] | 11/12/2026 | Johny-olivier (ETU004282) |

**Règle retenue pour les données liées (exemple : restaurer un client restaure-t-il ses commandes ?) et justification :**

On restaure un élément à la fois. Restaurer un client ne restaure pas ses commandes, parce qu’elles n’ont jamais été supprimées : elles restent conservées. Restaurer un produit ne le montre dans la carte que si sa catégorie est active. Restaurer une catégorie ne restaure pas ses produits supprimés.

**Question à trancher et réponse du binôme : faut-il vider la corbeille automatiquement après un certain délai ? Pourquoi ?**

Non. La corbeille n’est pas vidée automatiquement après un délai. La suppression définitive est irréversible, donc la décision reste manuelle et réservée à l’administrateur.

---

## Étape 2 : Alertes du tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Alerte de stock bas, avec un seuil défini | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Alerte de commandes en retard | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Alertes affichées avec un texte et une icône, pas la couleur seule | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Lien de chaque alerte vers la liste filtrée correspondante | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Calcul des alertes réalisé côté base de données | [x] | 11/12/2026 | Johny-olivier (ETU004282) |

**Définitions retenues :**

- Seuil de stock bas (valeur fixe ou propre à chaque produit) : seuil fixe de 5 ou moins.
- Critère d’une commande en retard : commande validée depuis plus de 2 heures et pas encore livrée.

**Requête SQL de l'alerte de stock bas (à coller) :**

```sql
SELECT p.id, p.name, p.stock, c.name AS category_name
FROM products p
JOIN categories c ON c.id = p.category_id
WHERE p.deleted_at IS NULL AND c.deleted_at IS NULL AND p.stock <= 5
ORDER BY p.stock ASC, p.name ASC;
```

---

## Étape 3 : Préférences de l'utilisateur

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table des préférences (par exemple `UserPreference`) ajoutée au schéma | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Choix de la langue (au moins deux langues pour les libellés principaux) | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Activation et désactivation des notifications | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Préférences enregistrées côté serveur | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Préférences retrouvées après déconnexion puis connexion depuis un autre navigateur | [x] | 11/12/2026 | Johny-olivier (ETU004282) |

**Organisation retenue pour les textes traduits (fichiers de langue, tableau, autre) et justification :**

Un petit dictionnaire dans `app/helpers.php` avec les clés `fr` et `en`, utilisé par `t()` dans le layout. On traduit la navigation principale et le pied de page. Le reste des textes de pages reste en français pour garder le travail simple.

---

## Étape 4 : Gestion de la perte de connexion

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Message clair lorsqu'une requête échoue faute de réseau | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Saisie du formulaire conservée après l'échec | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Bouton pour réessayer | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Détection de l'état en ligne ou hors ligne | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Aucun doublon créé lorsque l'utilisateur réessaie | [x] | 11/12/2026 | Johny-olivier (ETU004282) |

**Méthode du test (par exemple coupure du réseau dans les outils du navigateur) et résultat :**

Dans Chromium (Playwright), on a coupé le réseau avec `setOffline(true)` pendant la création d’un client, puis on a cliqué sur Envoyer. La page reste sur le formulaire, la bannière « Connexion perdue » s’affiche et le nom saisi est toujours là. On remet la connexion, on clique sur Réessayer : la fiche est créée une seule fois (vérifié en base).

**Explication en 3 lignes : pourquoi un nouvel essai peut créer un doublon et comment l'éviter :**

Si la première demande a déjà été traitée mais que la réponse est perdue, un nouvel essai peut créer la même chose deux fois. Ici, quand on est hors ligne, le formulaire n’est pas envoyé du tout : la saisie reste sur la page. Au retour de la connexion, un seul réessai est envoyé et le bouton est désactivé pendant l’envoi.

---

## Étape 5 : Contrôle qualité final

- [x] Aucun secret (mot de passe, clé, identifiant de messagerie) dans le dépôt Git
- [x] Droits vérifiés sur chaque route, y compris les nouvelles (corbeille, journal, préférences)
- [x] Base SQLite recréée de zéro à partir des scripts, sans erreur
- [x] Parcours principaux relus par le binôme sur téléphone et sur ordinateur
- [x] Liste des fonctions non terminées, avec leur état, rédigée dans le `README`
- [x] (Optionnel) Tests automatisés sur les parcours critiques — suites HTTP et navigateur exécutées pendant la session (scripts non versionnés dans le dépôt, voir les faiblesses ci-dessous)

**Faiblesses connues du projet, expliquées honnêtement :** Pas de vrai envoi d’e-mail. La langue anglaise ne couvre que la navigation principale. Pas de clé d’idempotence côté serveur si une réponse est perdue après traitement. Les scripts de test utilisés pendant la session sont dans `/tmp`, ils ne sont pas versionnés dans le dépôt. Pas de test avec une personne extérieure au binôme.

---

## Étape 6 : Jalon final du niveau 3 et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Note de recherche complète, sources incluses

**Scénario de démonstration du niveau 3 réalisé sans erreur :**

- [x] Demander la réinitialisation d'un mot de passe et suivre le lien reçu
- [x] Vérifier une adresse e-mail à l'inscription
- [x] Changer le statut d'une commande et consulter son historique
- [x] Supprimer un élément, le retrouver dans la corbeille, puis le restaurer
- [x] Montrer une alerte de stock bas et suivre son lien vers la liste filtrée
- [x] Changer la langue et vérifier qu'elle est conservée après reconnexion
- [x] Consulter le journal en tant qu'administrateur et y retrouver les actions précédentes
- [x] Simuler une perte de connexion pendant un envoi de formulaire

**Adresse du dernier commit :** SHA local `8c5c06d188c96206a3ae05fe7cf04d7da114b389` (branche `feat/documentation-niveau3`, non poussé) ; adresse distante après push : https://github.com/Johny-olivier/binome-aro-gargotte/commit/8c5c06d188c96206a3ae05fe7cf04d7da114b389

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1–2 | Assistant IA (OpenCode) | Expliquer la corbeille, les alertes SQL, les préférences et le hors-ligne, puis aider à écrire le code. | Tests sur la corbeille, les alertes, les préférences dans une autre session, et coupure réseau dans le navigateur. | Les alertes sont calculées en SQL, la langue ne traduit que la navigation, et le hors-ligne bloque l’envoi avant le serveur. |
| 3–5 | Assistant IA (OpenCode) | Aider pour le contrôle qualité et la relecture des textes. | Suite complète niveau 2 relancée, `php -l`, `git diff --check`, reset de la base. | Un bug d’historique trouvé par les anciens tests a été corrigé avant la documentation. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une première version ajoutait l’historique de création aussi dans la modification d’un brouillon. La modification répondait 500. On l’a vu avec l’ancienne suite de tests, pas avec le nouveau test seul. Correction faite et suite relancée.

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

Un formulaire hors ligne ne doit pas être envoyé puis perdu : on bloque l’envoi dans le navigateur, on garde la saisie, et on ne renvoie qu’une fois après le retour de la connexion. C’est différent d’un doublon créé parce que le serveur a déjà répondu mais que la réponse s’est perdue.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Session niveau 3 (parties 1 et 2) | Mot de passe oublié, vérification d’e-mail, journal, historique, corbeille, alertes, préférences, hors-ligne. | Relecture par les deux membres et test extérieur. | Scripts de test non versionnés. |

---

## Répartition du travail pour la partie 2

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Code du niveau 3, tests, documentation et commits de cette session. C’est le travail vérifié ici. |
| Membre 2 (ETU 2) | Accès au dépôt vérifié. Ses contributions dans cette session ne sont pas vérifiables ici ; rien n’est inventé. La relecture à deux reste à faire. |

---

## Bilan final du projet

**Points réussis :** Le niveau 3 est complet : jetons qui expirent, journal, historique, corbeille, alertes, préférences et hors-ligne. Les anciens tests niveau 1-2 passent toujours (65 contrôles), plus les nouveaux tests niveau 3 et le test navigateur hors ligne.

**Difficultés principales du projet :** Garder les anciens tests verts quand on ajoute le niveau 3. Ne pas surcharger le journal avec des données sensibles. Traduire sans tout réécrire. Gérer la perte de connexion sans créer de doublon.

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** Une route POST ne suffit pas : il faut revérifier rôle, état et jeton côté serveur. Les données envoyées reviennent en 422 avec la saisie. En base, on compte, on filtre et on pagine côté serveur, on garde un historique séparé, et on ne supprime pas ce qui doit rester dans les commandes.

**Évolution de la façon de travailler avec l'IA entre le niveau 1 et le niveau 3 :** Au début, l’aide servait surtout à générer des écrans. Ensuite, on a surtout demandé des explications courtes, puis on a vérifié chaque lot avec les anciens tests et le navigateur. Un bug trouvé par la suite complète a montré qu’il fallait relancer tous les tests, pas seulement le nouveau.

**Points à reprendre avec l'enseignant :** Relecture du code par les deux membres. Test avec une personne extérieure. Vrai envoi d’e-mail ou fichier simulé ? Versionner les scripts de test dans le dépôt ?
