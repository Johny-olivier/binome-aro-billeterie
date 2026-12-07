# Personas et parcours utilisateurs

> Conception B1-02. Les personas sont des archétypes construits à partir du fonctionnement décrit dans le cahier des charges (guichet, gestion, administration) ; ils seront validés par le test utilisateur (B1-20).

---

## 1. Personas

### 1.1 Naina — guichetière (rôle `utilisateur`)

| Élément | Description |
|---|---|
| Profil | 27 ans, employée au guichet d'une salle de spectacle, à l'aise avec un ordinateur mais pas avec les outils techniques. |
| Contexte | Vend des billets pendant les heures d'ouverture, souvent avec une file d'attente. Utilise le catalogue et le contrôle d'entrée le soir. |
| Objectifs | Encaisser vite et juste ; retrouver un client déjà enregistré ; ne jamais vendre une place qui n'existe pas. |
| Frustrations | Ressaisir un client à chaque achat ; découvrir une survente devant le client ; chercher un billet dans un tableur. |
| Critères de succès | Une commande complète en moins de 2 minutes ; une erreur de stock affichée sur la bonne ligne, avant validation. |

### 1.2 Rado — gestionnaire (rôle `gestionnaire`)

| Élément | Description |
|---|---|
| Profil | 41 ans, responsable de l'activité, à l'aise avec les tableurs. |
| Contexte | Crée les événements et les tarifs, suit les ventes, rembourse les annulations. |
| Objectifs | Voir en un écran le chiffre d'affaires et le remplissage ; publier un événement sans risque de survente ; retrouver qui a fait quoi. |
| Frustrations | Chiffres incohérents entre deux écrans ; ne pas savoir quel événement est presque complet ; chercher une trace d'annulation. |
| Critères de succès | Tableau de bord dont les totaux correspondent aux listes ; alertes avant qu'un événement soit complet. |

### 1.3 Soa — administratrice (rôle `administrateur`)

| Élément | Description |
|---|---|
| Profil | 35 ans, responsable informatique de la structure. |
| Contexte | Crée les comptes, ajuste les rôles, intervient en cas d'erreur (restauration, purge). |
| Objectifs | Garder le contrôle des accès ; corriger une suppression par erreur ; conserver une trace des actions sensibles. |
| Frustrations | Comptes orphelins ; suppression irréversible ; ne pas pouvoir expliquer une anomalie. |
| Critères de succès | Toujours au moins un administrateur actif ; toute action sensible retrouvée dans le journal. |

### 1.4 Fara — visiteuse (non connectée)

| Élément | Description |
|---|---|
| Profil | 22 ans, consulte le programme depuis son téléphone. |
| Objectifs | Voir les événements à venir, les tarifs et les places restantes. |
| Frustrations | Page illisible sur mobile ; événements annulés encore affichés. |
| Critères de succès | Catalogue lisible à 375 px, filtres simples, aucune donnée interne exposée. |

---

## 2. Parcours utilisateurs

### 2.1 Vendre deux billets au guichet (Naina)

| Étape | Écran | Ce que fait Naina | Réponse attendue |
|---|---|---|---|
| 1 | `/connexion` | Se connecte | Redirection vers son écran de travail |
| 2 | `/commandes/nouvelle` | Recherche le client par téléphone | Résultats après 300 ms ; possibilité de créer le client |
| 3 | idem, bloc « Événement et billets » | Choisit l'événement puis deux places en tarif Standard | Places restantes affichées, quantité bornée |
| 4 | idem, récapitulatif | Vérifie le total | Total recalculé par le serveur à la validation |
| 5 | `/commandes/@id` | Confirme et choisit le mode de paiement | Commande `confirmee`, deux billets uniques émis |
| 6 | `/commandes/@id/billets` | Imprime les billets | Aperçu imprimable sans menu |

Points de douleur couverts : recherche sans rechargement, stock vérifié dans la transaction, double clic neutralisé, erreur de stock localisée sur la ligne.

### 2.2 Créer et publier un événement (Rado)

| Étape | Écran | Ce que fait Rado | Réponse attendue |
|---|---|---|---|
| 1 | `/evenements/nouveau` | Saisit titre, catégorie, lieu, dates, capacité | Validation par champ, brouillon créé |
| 2 | `/evenements/@id` | Ajoute deux types de billet (Standard, VIP) | Σ quotas contrôlée contre la capacité |
| 3 | `/types-billet/nouveau` | Définit prix et quota | Refus si quota > capacité restante |
| 4 | `/evenements/@id` | Publie l'événement | Refus si aucun type actif ; événement visible au catalogue |
| 5 | `/tableau-de-bord` | Vérifie le remplissage | Compteurs cohérents avec la fiche |

Points de douleur couverts : publication impossible sans tarif, capacité jamais dépassée, filtres et tri conservés au retour.

### 2.3 Contrôler un billet à l'entrée (Naina)

| Étape | Écran | Ce que fait Naina | Réponse attendue |
|---|---|---|---|
| 1 | `/billets/controle` | Saisit le code du billet | Code normalisé (espaces retirés, majuscules) |
| 2 | idem | Valide | Billet marqué `utilise` une seule fois, avec date et contrôleur |
| 3 | idem | Saisit à nouveau le même code | Refus 409 avec date, heure et contrôleur du premier passage |
| 4 | idem | Saisit un code inconnu | Message générique, sans indice exploitable |

Points de douleur couverts : double passage impossible, y compris en cas de requêtes simultanées.

### 2.4 Consulter le catalogue (Fara, visiteuse)

| Étape | Écran | Ce que fait Fara | Réponse attendue |
|---|---|---|---|
| 1 | `/` | Ouvre le catalogue | Événements publiés et à venir uniquement |
| 2 | `/` | Filtre par catégorie et par date | Filtres conservés dans l'URL |
| 3 | `/catalogue/@id` | Ouvre une fiche | Description, tarifs, places restantes ou « Complet » |
| 4 | `/catalogue/@id` | Cherche à acheter en ligne | Message clair : vente au guichet, bouton « Se connecter » pour le personnel |

Point de douleur couvert : aucune donnée interne (quotas bruts, créateur) dans la réponse publique.
