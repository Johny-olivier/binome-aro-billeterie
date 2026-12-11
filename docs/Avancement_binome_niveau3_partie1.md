# Suivi d'avancement du binôme : niveau 3, partie 1 (sécurité du compte et traçabilité)

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (user git) | Johny-olivier |
| ETU 1 (numéro étudiant du membre 1) | ETU004282 |
| Membre 2 (user git) | hectorfresh |
| ETU 2 (numéro étudiant du membre 2) | ETU4275 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | binome-aro-gargotte |
| Adresse du dépôt Git | https://github.com/Johny-olivier/binome-aro-gargotte.git |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Prérequis : niveau 2 validé

- [x] Produits, commandes et lignes de commande fonctionnent, avec le total recalculé
- [x] Tri, recherche et filtres fonctionnent côté serveur
- [x] La suppression logique (`deleted_at`) fonctionne
- [x] Le tableau de bord, le profil et les retours à l'utilisateur sont en place
- [x] Le `README` et les scripts `schema.sql` et `seed.sql` sont à jour

**Points du niveau 2 encore fragiles à corriger avant de continuer :** Le test avec une personne extérieure au binôme n’a pas été fait. La relecture du code par les deux membres reste à faire : dans cette session, seul le travail du membre 1 est vérifié par les tests. Les anciens suivis indiquaient aussi l’absence de vrai envoi d’e-mail, corrigée ici par un envoi simulé dans un fichier local.

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Mot de passe oublié | Terminé | 11/12/2026 |
| 2 | Vérification de l'adresse e-mail | Terminé | 11/12/2026 |
| 3 | Journal des actions sensibles | Terminé | 11/12/2026 |
| 4 | Historique des changements de statut des commandes | Terminé | 11/12/2026 |
| 5 | Tests de sécurité de la partie 1 | Terminé | 11/12/2026 |
| 6 | Jalon de la partie 1 | Terminé | 11/12/2026 |

---

## Étape 1 : Mot de passe oublié

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Page de demande de réinitialisation | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Jeton aléatoire stocké avec une date d'expiration | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Lien de réinitialisation envoyé (envoi réel ou simulé) | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Page de saisie du nouveau mot de passe | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Jeton à usage unique, invalidé après emploi | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Message identique que le compte existe ou non | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Limite du nombre de demandes par adresse ou par période | [x] | 11/12/2026 | Johny-olivier (ETU004282) |

**Choix à justifier :**

- Durée de validité du jeton et raison de ce choix : 30 minutes. Un délai court limite la fenêtre d’utilisation si le lien traîne dans un e-mail.
- Jeton stocké en clair ou haché, avec la raison : haché avec SHA-256. Si la base fuit, on ne peut pas réutiliser le jeton directement.
- Envoi réel d’e-mail ou envoi simulé (fichier de log, outil de test) : envoi simulé. Le lien est écrit dans `storage/logs/emails.log`. Il n’y a pas de serveur de messagerie dans le projet.

**Explication en 3 lignes : pourquoi le jeton doit expirer et ne servir qu'une fois :**

Si le lien traîne, n’importe qui peut changer le mot de passe plus tard. S’il expire, la fenêtre est fermée. S’il ne sert qu’une fois, on ne peut pas le rejouer après le premier changement.

---

## Étape 2 : Vérification de l'adresse e-mail

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Champ de suivi de la vérification (par exemple `email_verified_at`) | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Lien de vérification envoyé à l'inscription | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Renvoi possible du lien | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Accès limité tant que l'adresse n'est pas vérifiée | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Changement d'adresse : nouvelle adresse vérifiée avant remplacement | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Ancienne adresse conservée jusqu'à la confirmation | [x] | 11/12/2026 | Johny-olivier (ETU004282) |

**Règle retenue pour l'accès avant vérification (fonctions bloquées ou non) et justification :**

La personne peut se connecter, ouvrir son profil et demander un nouveau lien. Les autres pages sont bloquées. Sans adresse vérifiée, on ne peut rien faire dans l’application. Quand l’adresse change dans le profil, la nouvelle adresse est gardée dans `pending_email`. L’ancienne adresse reste celle du compte jusqu’au clic sur le lien de vérification ; à ce moment-là seulement, elle est remplacée.

---

## Étape 3 : Journal des actions sensibles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table `AuditLog` ajoutée au schéma | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Connexions échouées enregistrées | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Suppressions (logiques et définitives) enregistrées | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Changements de rôle enregistrés | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Écran `/admin/journal` réservé à l'administrateur | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Liste paginée avec filtre par action, utilisateur et date | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Aucune donnée sensible écrite dans le journal (mots de passe, jetons) | [x] | 11/12/2026 | Johny-olivier (ETU004282) |

**Liste des actions journalisées et justification de chacune :**

| Action | Raison de la journaliser |
|---|---|
| Connexion réussie ou refusée | Retrouver les tentatives et les accès |
| Création, modification et suppression d’un client, produit ou catégorie | Savoir qui a touché la carte et le répertoire |
| Restauration et suppression définitive | Actions sensibles, surtout la purge |
| Création de commande et changement de statut ou annulation | Suivre les ventes importantes |
| Changement de rôle, création de compte | Droits modifiés |
| Mot de passe oublié demandé ou réinitialisé, e-mail vérifié, mot de passe changé | Sécurité du compte |
| Profil et préférences modifiés | Changements sur le compte personnel |

---

## Étape 4 : Historique des changements de statut des commandes

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Table d'historique (commande, ancien statut, nouveau statut, utilisateur, date) | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Enregistrement automatique à chaque changement de statut | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Affichage chronologique dans le détail d'une commande | [x] | 11/12/2026 | Johny-olivier (ETU004282) |
| Transitions de statut autorisées définies et contrôlées côté serveur | [x] | 11/12/2026 | Johny-olivier (ETU004282) |

**Transitions autorisées (à compléter) :**

| Statut de départ | Statuts possibles ensuite | Rôle autorisé |
|---|---|---|
| (création) | Brouillon | Utilisateur, gestionnaire, administrateur |
| Brouillon | Validée | Gestionnaire, administrateur |
| Validée | Livrée | Gestionnaire, administrateur |
| Brouillon ou Validée | Annulée | Gestionnaire, administrateur |

---

## Étape 5 : Tests de sécurité de la partie 1

| Test | Résultat attendu | Résultat constaté |
|---|---|---|
| Jeton de réinitialisation expiré | Refusé avec un message clair | Refusé : message « a expiré ou a déjà été utilisé ». |
| Jeton de réinitialisation déjà utilisé | Refusé | Refusé : même message après un premier usage réussi. |
| Demande de réinitialisation pour une adresse inconnue | Même message que pour une adresse connue | Même message que pour une adresse connue, et aucun jeton créé. |
| Plusieurs demandes rapprochées | Limite appliquée | Limite appliquée : 3 jetons en une heure, la 4e demande n’en crée plus. |
| Accès au journal avec un compte non administrateur | Refus (403) | Refus 403, page « Accès refusé ». |
| Changement de statut non autorisé par un utilisateur | Refus | Refus : un utilisateur simple ne peut pas valider une commande, même la sienne. |

**Autres tests réalisés :** inscription puis accès bloqué avant vérification, déblocage après clic sur le lien ; changement d’adresse dans le profil puis blocage jusqu’à la nouvelle vérification ; ancien mot de passe refusé après réinitialisation ; journal filtré par action ; historique création → validée → livrée dans le détail ; recherche d’un mot de passe ou d’un jeton dans les descriptions du journal : aucun résultat.

---

## Étape 6 : Jalon de la partie 1

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration, méthode d'envoi des e-mails)
- [x] `schema.sql` et `seed.sql` à jour
- [x] Les trois fonctions (mot de passe oublié, vérification de l'e-mail, journal) présentables en démonstration

**Adresse du dernier commit :** SHA local `8c5c06d188c96206a3ae05fe7cf04d7da114b389` (branche `feat/documentation-niveau3`, non poussé) ; adresse distante après push : https://github.com/Johny-olivier/binome-aro-gargotte/commit/8c5c06d188c96206a3ae05fe7cf04d7da114b389

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| 1–2 | Assistant IA (OpenCode) | Expliquer les jetons, la vérification d’e-mail et le journal, puis aider à écrire le code. | Tests HTTP sur chaque parcours, lecture du diff, relance de la suite niveau 2. | Le jeton est stocké haché, les e-mails sont simulés dans un fichier, et les anciens tests ont servi à corriger un bug d’historique. |
| 3–4 | Assistant IA (OpenCode) | Aider pour le journal, l’historique des statuts et l’écran du journal. | Journal ouvert en administrateur, refus en utilisateur, détail d’une commande après deux changements de statut. | L’historique est dans sa propre table, pas seulement dans le journal général. |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

Une première version ajoutait l’historique de création aussi dans la modification d’un brouillon, avec une variable qui n’existait pas dans cette fonction. La modification répondait 500. On l’a vu en relançant l’ancienne suite de tests (65 contrôles), pas seulement le nouveau test. Correction : l’historique de création reste dans la création, la modification ne touche pas au statut.

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| 11/12/2026 | Session niveau 3 (parties 1 et 2) | Mot de passe oublié, vérification d’e-mail, journal, historique des statuts, corbeille unifiée, alertes, préférences, hors-ligne, tests. | Relecture par les deux membres, test avec une personne extérieure, vrai envoi d’e-mail. | Aucun blocage technique. Les scripts de test utilisés pendant la session ne sont pas versionnés dans le dépôt. |

---

## Répartition du travail pour la partie 1

| Membre | Principales contributions |
|---|---|
| Membre 1 (ETU 1) | Code du niveau 3, tests, documentation et commits de cette session. C’est le travail vérifié ici. |
| Membre 2 (ETU 2) | Accès au dépôt vérifié. Ses contributions dans cette session ne sont pas vérifiables ici ; rien n’est inventé. La relecture à deux reste à faire. |

---

## Bilan de la partie 1

**Points réussis :** Le mot de passe oublié marche avec un jeton qui expire et qui ne sert qu’une fois. L’e-mail doit être vérifié avant d’utiliser l’application. Le journal se consulte en administrateur. L’historique des statuts s’affiche dans le détail d’une commande.

**Difficultés principales :** Ne pas révéler si une adresse existe, tout en gardant un message clair. Écrire assez dans le journal sans y mettre de données sensibles. Garder l’application utilisable quand l’e-mail n’est pas encore vérifié.

**Notion de sécurité mieux comprise après cette partie, expliquée avec les mots du binôme :** Un lien utile doit être court dans le temps et ne servir qu’une fois. On garde son hash en base, pas le jeton en clair. Et le serveur revérifie toujours : rôle, propriétaire, état et expiration.

**Points à reprendre avec l'enseignant :** Relecture du code par les deux membres. Test avec une personne qui n’est pas dans le binôme. Faut-il un vrai envoi d’e-mail ou le fichier simulé suffit-il pour la démo ?
