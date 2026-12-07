# Recherche B1 — accès, navigation et conception

> Fichier commencé à B1-02, complété à B1-19.
> Règles : une réponse de 3 à 5 lignes par piste, **au moins une source fiable lue par un humain** (titre, URL, date de consultation), chaque valeur chiffrée sourcée ou présentée comme un choix du binôme.
> Aucune source n'est citée sans avoir été lue : les mentions « à compléter » sont des emplacements à remplir, pas des références.

---

## Sources déjà à remplir (pistes commencées)

### 1.1 Authentification et autorisation : quelle différence ?

**Question.** En quoi authentifier et autoriser sont-ils deux mécanismes distincts ?

**Réponse (brouillon, à valider).** L'authentification répond à « qui es-tu ? » : elle vérifie une identité (ici, e-mail + mot de passe) et ouvre une session. L'autorisation répond à « as-tu le droit ? » : elle compare le rôle et la propriété des données à une règle, pour chaque page et chaque action. Une application peut authentifier correctement et mal autoriser : les deux contrôles sont indépendants et doivent être testés séparément.

**Source.** À compléter (lecture humaine).

**Lien dans le projet.** `app/config/droits.php`, `docs/droits_par_role.md`, étapes B1-07 à B1-10.

### 1.2 Où vérifier les droits ?

**Question.** Faut-il contrôler les droits dans l'interface, dans le contrôleur ou dans la base ?

**Réponse (brouillon, à valider).** Le serveur est l'autorité : le contrôle se fait à l'entrée de chaque route (page et API), avant toute lecture ou écriture. Masquer un bouton côté navigateur n'est qu'un confort ; une requête forgée doit être refusée de la même façon. La propriété des données (une commande appartient à un vendeur) s'ajoute au rôle et se vérifie dans le contrôleur, car elle dépend de la ligne consultée.

**Source.** À compléter (lecture humaine).

**Lien dans le projet.** Gardes `GardeAuthentification`, `GardeDroit`, `GardeCsrf` (B1-07) ; test de sécurité de I-02 ; RG-14.

### 1.3 Que désigne un persona ? Que désigne un parcours utilisateur ?

**Question.** À quoi servent les personas et les parcours dans un projet web ?

**Réponse (brouillon, à valider).** Un persona est un archétype de utilisateur construit à partir d'observations : profil, contexte, objectifs, frustrations. Un parcours décrit, étape par étape, la suite d'écrans et d'actions qu'une personne enchaîne pour atteindre un objectif. Les deux servent à prioriser les écrans et à repérer les points de friction avant d'écrire le code, pas à décorer un dossier.

**Source.** À compléter (lecture humaine).

**Lien dans le projet.** `docs/design/personas_parcours.md` (4 personas, 4 parcours).

### 1.4 Comment organiser un menu ? Que montre un tri par cartes ?

**Question.** Comment regrouper les entrées d'un menu et que révèle un tri par cartes ?

**Réponse (brouillon, à valider).** Un menu se construit par tâches, pas par table de base de données : les actions fréquentes d'abord, des libellés stables, un nombre de niveaux limité. Le tri par cartes demande à quelques personnes de regrouper des tâches écrites sur des cartes et de nommer les groupes ; les regroupements récurrents indiquent la structure attendue. C'est une méthode rapide et peu coûteuse, utile avant de figer l'arborescence.

**Source.** À compléter (lecture humaine).

**Lien dans le projet.** `app/config/menu.php`, `docs/design/architecture_information.md` (protocole et résultat à consigner).

---

## Pistes restantes (à traiter à B1-19)

- [ ] Comment stocker un mot de passe en sécurité ? (hachage, coût, mise à jour)
- [ ] Session ou jeton : quelle différence ? (révocation, expiration, contexte web)
- [ ] Que désigne une route ? (URL, méthode, paramètres)
- [ ] Comment traiter une adresse inexistante ? (404 HTML et JSON)
- [ ] Suppression logique ou définitive ? (corbeille, historique)
- [ ] Que devient une donnée liée ? (clés étrangères, RESTRICT, CASCADE, SET NULL)
- [ ] Quelles modifications demandent une vérification supplémentaire ? (e-mail, mot de passe)
- [ ] Quels outils de maquette existent ? Comment mener un test avec peu d'utilisateurs ?

## Points ouverts

- Sources à lire et à dater par un membre du binôme.
- Tri par cartes à réaliser avec 5 personnes (B1-02, section 3 de `architecture_information.md`).
- Nombre de testeurs du test utilisateur (B1-20) : à justifier.
