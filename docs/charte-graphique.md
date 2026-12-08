# Charte d'identité visuelle — Gargotte

Application web de gestion d'un restaurant. Ton des messages : clair, courtois, précis, sans jargon technique. Succès et erreurs explicites. Formulations françaises. Verbes à l'infinitif pour les actions.

## Identité

- **Nom** : Gargotte.
- **Logo** : pastille arrondie terracotta avec lettre « G ». Favicon `public/favicon.svg`. Pas de logo inventé, pas d'emoji. Version texte : pastille « G » + nom Gargotte.
- **Persona** : Aina, serveuse et gestionnaire. Elle prend des commandes, vérifie la carte, suit les commandes du jour, consulte le chiffre d'affaires. Parfois administrateur pour les comptes. Besoins : aller vite, faire peu d'erreurs, avoir un retour clair, écran lisible sur tablette et téléphone. Source : NN/g Persona https://www.nngroup.com/articles/persona/
- **Parcours principal « prendre une commande »** : connexion → client (recherche ou création) → commande → plusieurs produits → vérification total → enregistrement brouillon → validation (gestionnaire) → livraison. Source : Journey Mapping 101 https://www.nngroup.com/articles/journey-mapping-101/

## Couleur

Palette terracotta / crème. Pas violet-bleu. Tokens CSS dans `public/css/style.css`, `:root`. Pas de hexadécimal en dur dans les vues. Les classes utilisent `var(--…)`.

| Token | Valeur | Usage |
|---|---|---|
| `--bg` | `#f5f0e7` | Fond de page crème |
| `--bg-deep` | `#efe7da` | Fond secondaire |
| `--surface` | `#fffdf9` | Cartes, formulaires, tableaux |
| `--surface-soft` | `#f9f4eb` | Zones secondaires |
| `--surface-muted` | `#f1e9dc` | Badges neutres, champs |
| `--ink` | `#241f1a` | Texte principal |
| `--ink-soft` | `#6d6155` | Texte secondaire |
| `--ink-muted` | `#77695b` | Texte atténué, métadonnées, libellés tableau |
| `--line` | `#e5dbcb` | Bordures |
| `--line-strong` | `#d6c9b6` | Bordures accentuées |
| `--sidebar` | `#211c18` | Barre latérale, en-tête mobile |
| `--sidebar-soft` | `#2d2620` | Surfaces sombres secondaires |
| `--sidebar-ink` | `#f4ecdf` | Texte clair sur fond sombre |
| `--sidebar-muted` | `#b3a695` | Texte atténué sur fond sombre |
| `--brand` | `#b4452e` | Couleur principale terracotta |
| `--brand-dark` | `#923421` | Survol / accent foncé |
| `--brand-soft` | `#f7e3db` | Fond accentué |
| `--brand-tint` | `#fbf1ec` | Fond accentué léger |
| `--green` / `--green-soft` | `#2f7d5c` / `#e1efe7` | Succès, badge livrée (texte `#236447`) |
| `--amber` / `--amber-soft` | `#a8721f` / `#f7ead2` | Avertissement, badge validée (texte `#86590f`) |
| `--red` / `--red-soft` | `#b23a2f` / `#f8e0dc` | Erreur, danger, annulation (texte `#8d2c23`) |
| `--blue` / `--blue-soft` | `#3c6275` / `#e2edf1` | Information secondaire ponctuelle |

Boutons. Trois niveaux maximum : `.btn--primary`, `.btn--secondary`, `.btn--danger`. Variantes `.btn--danger-ghost`, `.btn--sm`, `.btn--block`. Pas de niveaux supplémentaires. CTA `.btn--primary` : `--brand`, texte clair.

**Contraste mesuré.** Le 08/12/2026, contraste calculé sur valeurs rendues + algorithme luminance WCAG. Analyse automatique des nœuds de texte. Seuils WCAG : 4,5:1 normal, 3:1 grand texte. Aucune violation restante sur tableau de bord, commandes, clients, formulaires, connexion. Couples mesurés :

| Couple | Ratio mesuré |
|---|---|
| `--ink` / `--bg` | 14,39 |
| `--ink` / `--surface` | 16,07 |
| `--ink-soft` / `--bg` | 5,30 |
| `--ink-soft` / `--surface` | 5,92 |
| `--ink-muted` / `--bg` | 4,68 |
| `--ink-muted` / `--surface` | 5,22 |
| blanc / `--brand` | 5,48 |
| blanc / `--brand-dark` | 7,68 |
| `--brand` / `--bg` | 4,83 |
| `--sidebar-ink` / `--sidebar` | 14,40 |
| `--sidebar-muted` / `--sidebar` | 7,08 |
| badge succès `#236447` / `--green-soft` | 5,93 |
| badge avertissement `#86590f` / `--amber-soft` | 5,12 |
| badge danger `#8d2c23` / `--red-soft` | 6,63 |
| badge neutre `#6a5b4a` / `--surface-muted` | 5,43 |

Source : WCAG 2.1 Understanding Contrast (Minimum) https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html ; WCAG 2.1 https://www.w3.org/TR/WCAG21/

**Zones tactiles.** Cibles minimum 24 × 24 px. Actions principales + navigation minimum 44 px haut. Champs + selects 44 px. Contrôles larges en mobile. Recommandation renforcée 44 × 44 px. Vérification scan `getBoundingClientRect`. Minimum contractuel WCAG 2.2 24 × 24 px. WCAG 2.1 AAA vise 44 × 44 px.

Source : WCAG 2.2 Target Size Minimum https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html ; WCAG 2.1 Target Size (Minimum + Enhanced) https://www.w3.org/WAI/WCAG21/Understanding/target-size.html

## Typographie

**Police unique : Manrope**, toutes pages, titres, corps, formulaires, tableaux, boutons, navigation, erreurs, connexion. Embarquée localement. Fichiers `public/fonts/manrope-latin.woff2`, `manrope-latin-ext.woff2`. Licence SIL OFL 1.1 `public/fonts/Manrope-OFL.txt`. Source originale Google Fonts. Repli `"Segoe UI", system-ui, sans-serif`. `@font-face`, Latin + Latin-ext, accents FR.

`--font-body`, `--font-display`. Plus de serif d'affichage.

Graisses : 400 corps ; 500 renforcement ; 600 titres / libellés ; 700 chiffres. `font-variant-numeric: tabular-nums` montants + compteurs. Manrope variable `200 800`.

Échelle. Corps 15 px. Petit texte 12–14 px. Labels tableau 11,5 px. `h1` 30 px (26 mobile). `h2` 19 px. `h3` 17 px. KPI 32 px (22 mobile). Connexion `h1` 28 px. Interligne 1,55 corps, 1,18 titres. Source : Material Typography https://material.io/design/typography/the-type-system.html

Hiérarchie. `eyebrow` + `h1` + `page-subtitle`. `h2` panneaux. `h3` sous-titres. `.muted`, `.field__hint`. `.kpi__value`.

## Espacement, grille, forme

Espacements multiples de 4 px : 4, 8, 12, 16, 20, 24, 32, 40. `.container` max 1160 px. `.field-grid`. `.kpi-grid`. `.filter-panel__grid`. `.detail-grid`. `.split-layout`. `.order-summary`. Marges 38 px desktop / 14 px mobile. Mobile-first. Breakpoints 480, 760, 1024, 1180 px. Rendu vérifié 375 / 768 / 1024 / 1440 px. `scrollWidth <= innerWidth`.

Source : Material Spacing https://material.io/design/layout/spacing-methods.html ; Material Grid https://material.io/design/layout/responsive-layout-grid.html

Rayons. `--radius-sm` 8 px. `--radius` 12 px. `--radius-lg` 18 px. `--radius-xl` 24 px. Pilules badges. Ombres `--shadow-sm`, `--shadow`, `--shadow-lg`. Discrètes. Pas de glassmorphisme. Mouvement 150–250 ms. Pas de rebond. `prefers-reduced-motion`.

## Composants

`.btn`. `.field`. `.field__input`. `.field__select`. Select personnalisé `.custom-select`. `.table-wrap`. `.panel`. `.badge`. `.flash`. `.confirm-card`. `.kpi`. `.chart`. `.pagination`. `.filter-panel`. `.breadcrumb`. `.banner`. `.empty-state`. `.line-row`. `.order-summary`. `.order-steps`. `.stat-list`. `.role-form`. `.mobile-nav`. `.mobile-topbar`. `.auth-card`.

Formulaire. Labels liés. Champs typés. Validation native + serveur. Erreurs proches du champ. `aria-describedby`. `aria-invalid`. Saisie conservée. Annuler + enregistrer. `.field-error`. `.is-invalid`. `.field__hint`.

**Design system.** Système interne léger fondé sur tokens + composants récurrents + contraste + cibles + états + responsive. Source : Design Systems 101 https://www.nngroup.com/articles/design-systems-101/ ; USWDS Design tokens https://designsystem.digital.gov/design-tokens/ ; Atlassian Color https://atlassian.design/foundations/color

**Information.** Navigation simple. Menu par rôle. Liste + détail + formulaire + confirmation + corbeille + tableau + profil. Un écran = une adresse. Fil d’Ariane. Filtres + recherche + tri + pagination. Tri par colonnes serveur. Tri par cartes pensé pour grouper la carte mais non reproduit. Source : Information Architecture https://www.nngroup.com/topic/information-architecture/ ; Card Sorting https://www.nngroup.com/articles/card-sorting-definition/

## Retour utilisateur

`.flash`. `.flash--success`. `.flash--error`. `.flash--info`. `.banner--danger`. `.field-error`. `.empty-state`. Indicateur `.btn[disabled]`. `aria-busy`. `data-loading-label`. Protection anti double envoi. États vides + consigne + action. Erreurs sans détail technique. Messages toujours texte + icône, pas seulement couleur.

Succès + erreur après chaque action. Chargement + libellé + disabled. Confirmation pour suppression + annulation + danger. Post/Redirect/Get. Flash succès + erreur. Message vide. Retour arrière + refresh + filtres conservés.

Source : WCAG Status Messages https://www.w3.org/WAI/WCAG21/Understanding/status-messages.html ; WCAG Error Identification https://www.w3.org/WAI/WCAG21/Understanding/error-identification.html ; NN/g Error Messages https://www.nngroup.com/articles/error-message-guidelines/ ; NN/g Visibility of System Status https://www.nngroup.com/articles/visibility-system-status/ ; Material Empty States https://material.io/design/communication/empty-states.html

## Maquettes

`docs/maquettes/`, `docs/maquettes.md`, rendus Playwright. `docs/recherche.md`.

## Prototyper et tester

Prototyper avec Figma / FigJam ou Excalidraw. Rendus réels Playwright. Petit test utilisateur : 5 participants, une session chacun, consigne identique, tester « prendre une commande », notes, trier problèmes, corrections, retest. **Test externe non réalisé.** Pas de retour inventé.
