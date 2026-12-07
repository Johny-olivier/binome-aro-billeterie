# Architecture de l'information et menu

> Conception B1-02. Décisions de navigation et protocole de tri par cartes.

---

## 1. Principes de navigation

1. **Une adresse par écran** : chaque écran a une URL partageable placée dans le fil d'Ariane.
2. **Deux niveaux maximum** dans le menu (le plan en autorise trois) : une section, puis ses entrées.
3. **Menu par rôle** : le menu est filtré à partir de `app/config/menu.php` et de `app/config/droits.php`. Masquer une entrée ne protège rien : chaque route porte sa garde.
4. **Libellés stables** : les mêmes mots dans le menu, le fil d'Ariane et les pages.
5. **Trois clics maximum** entre l'accueil et une action courante.
6. **Aucun lien mort** : chaque entrée du menu correspond à une route du contrat (B.6).

## 2. Menu retenu

| Section | Entrées | Droit | Visible pour |
|---|---|---|---|
| Ventes | Nouvelle commande · Commandes · Contrôle d'entrée | `commandes.creer`, `commandes.voir`, `billets.controler` | Utilisateur, gestionnaire, administrateur |
| Clients | Clients | `clients.voir` | Utilisateur, gestionnaire, administrateur |
| Référentiels | Catégories · Événements · Types de billet | `categories.voir`, `evenements.voir`, `types_billet.voir` | Utilisateur, gestionnaire, administrateur |
| Pilotage | Tableau de bord · Journal · Corbeille | `tableau_bord.voir`, `journal.voir`, `corbeille.gerer` | Gestionnaire, administrateur |
| Administration | Comptes | `utilisateurs.gerer` | Administrateur |
| Catalogue public | Catalogue public | `catalogue.voir` | Tous, visiteur compris |
| Mon compte | Mon compte | `profil.modifier` | Utilisateur, gestionnaire, administrateur |

**Justification de l'ordre.** Les tâches quotidiennes du guichet (« vendre », « contrôler ») sont en tête ; viennent ensuite les données de travail (clients, référentiels), puis le pilotage réservé à l'encadrement, puis l'administration des comptes. Le catalogue public reste accessible mais n'est pas la tâche du personnel.

**Conséquences.** Un visiteur ne voit que « Catalogue public ». Un guichetier voit Ventes, Clients, Référentiels, Catalogue public et Mon compte. Un gestionnaire ajoute Pilotage. Un administrateur ajoute Administration.

## 3. Tri par cartes (card sorting)

### 3.1 Protocole prévu

- **Support** : cartes papier, une par tâche (14 cartes : vendre des billets, contrôler un billet, chercher un client, créer un client, créer un événement, publier un événement, gérer les tarifs, consulter les ventes, rembourser, consulter le journal, restaurer un élément, gérer les comptes, voir le catalogue, modifier son profil).
- **Participants** : 5 personnes minimum, dont au moins une du profil guichet et une du profil gestion (nombre à justifier dans la note de recherche).
- **Déroulement** : 15 minutes par personne, sans intervention. La personne regroupe les cartes qui vont ensemble, donne un nom à chaque groupe, puis classe les groupes.
- **Mesures** : groupes obtenus, noms proposés, hésitations, temps passé.
- **Analyse** : fréquence de chaque paire de cartes placées ensemble ; les groupes les plus consensuels deviennent les sections du menu.

### 3.2 Résultat

**Prévisionnel, à confirmer.** Le découpage retenu ci-dessus est dérivé des personas et des parcours (section 2), pas encore d'un tri par cartes réel. Le protocole est prêt ; le résultat et les ajustements seront consignés ici après la séance, avant la maquette finale (B1-03 est déjà alignée sur ce découpage).

| Groupe prévu | Cartes attendues |
|---|---|
| Ventes | vendre des billets, contrôler un billet, rembourser |
| Clients | chercher un client, créer un client |
| Référentiels | créer un événement, publier un événement, gérer les tarifs |
| Pilotage | consulter les ventes, consulter le journal, restaurer un élément |
| Administration | gérer les comptes |
| Compte | modifier son profil |
| Catalogue | voir le catalogue |

**À faire** : séance de tri par cartes avec 5 personnes, puis mise à jour de ce tableau et, si besoin, de `app/config/menu.php` avant `C-03`.
