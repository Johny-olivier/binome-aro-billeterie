# Charte d'identité visuelle — Gargotte

Application web de gestion d'un restaurant. Ton des messages : **clair, courtois, précis, sans jargon technique** ; succès et erreurs explicites, formulations françaises, verbes à l'infinitif pour les actions.

## Identité

- **Nom** : Gargotte. **Logo** : pastille arrondie terracotta avec la lettre « G » en serif clair (version embarquée : `public/favicon.svg`) ; version texte : pastille « G » + nom Gargotte. Pas de logo inventé extérieur, pas d'emoji.
- **Persona** : Aina, serveuse et gestionnaire, prend des commandes au comptoir, vérifie la carte, suit les commandes du jour, consulte le chiffre d'affaires ; parfois administrateur pour les comptes. Besoins : aller vite, peu d'erreurs, retour clair, écrans lisibles sur tablette et téléphone. (Source : méthode persona Nielsen Norman Group, https://www.nngroup.com/articles/persona/)
- **Parcours utilisateur** principal « prendre une commande » : connexion → client (recherche ou création) → commande → ajout de plusieurs produits → vérification du total → enregistrement en brouillon → validation (gestionnaire) → livraison. (Source : Journey Mapping 101, NN/g, https://www.nngroup.com/articles/journey-mapping-101/)

## Couleur

Palette « terracotta / crème », calme, sans violet-bleu. Tokens CSS (`public/css/style.css`, `:root`), jamais d'hexadécimal en dur dans les vues ; les classes utilisent `var(--…)`.

| Token | Valeur | Usage |
|---|---|---|
| `--bg` | `#f5f0e7` | Fond de page crème |
| `--bg-deep` | `#efe7da` | Fond secondaire |
| `--surface` | `#fffdf9` | Cartes, formulaires, tableaux |
| `--surface-soft` | `#f9f4eb` | Zones secondaires |
| `--surface-muted` | `#f1e9dc` | Badges neutres, champs |
| `--ink` | `#241f1a` | Texte principal |
| `--ink-soft` | `#6d6155` | Texte secondaire |
| `--ink-muted` | `#77695b` | Texte atténué, métadonnées, libellés de tableau |
| `--line` | `#e5dbcb` | Bordures |
| `--line-strong` | `#d6c9b6` | Bordures accentuées |
| `--sidebar` | `#211c18` | Barre latérale, en-tête mobile, pied |
| `--sidebar-soft` | `#2d2620` | Surfaces sombres secondaires |
| `--sidebar-ink` | `#f4ecdf` | Texte clair sur fond sombre |
| `--sidebar-muted` | `#b3a695` | Texte atténué sur fond sombre |
| `--brand` | `#b4452e` | Couleur principale (terracotta) |
| `--brand-dark` | `#923421` | Survol / accent foncé |
| `--brand-soft` | `#f7e3db` | Fond accentué |
| `--brand-tint` | `#fbf1ec` | Fond accentué léger |
| `--green` / `--green-soft` | `#2f7d5c` / `#e1efe7` | Succès, badge livrée (texte badge `#236447`) |
| `--amber` / `--amber-soft` | `#a8721f` / `#f7ead2` | Avertissement, badge validée (texte badge `#86590f`) |
| `--red` / `--red-soft` | `#b23a2f` / `#f8e0dc` | Erreur, danger, annulation (texte badge `#8d2c23`) |
| `--blue` / `--blue-soft` | `#3c6275` / `#e2edf1` | Information secondaire ponctuelle |

Boutons : trois niveaux maximum — `.btn--primary`, `.btn--secondary`, `.btn--danger` (plus `.btn--danger-ghost`, `.btn--sm`, `.btn--block` comme variantes, pas de niveaux supplémentaires). Accent CTA : `.btn--primary` sur `--brand`, texte clair.

**Contraste mesuré** le 08/12/2026 avec l'algorithme de luminance WCAG 2.1 (formule relative luminance + ratio `(L1 + 0,05) / (L2 + 0,05)`) appliqué aux valeurs réellement rendues dans le navigateur, plus une analyse automatique de chaque nœud de texte (seuils WCAG : 4,5:1 normal, 3:1 grand texte) sur les écrans tableau de bord, commandes, clients, formulaires, connexion : **aucune violation restante**. Couples mesurés :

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

Minimum contractuel WCAG : 4,5:1 pour le texte normal, 3:1 pour le grand texte. (Source : WCAG 2.1, Understanding Contrast (Minimum), https://www.w3.org/WAI/WCAG21/Understanding/contrast-minimum.html ; seuils confirmés par WCAG 2.1 Full, https://www.w3.org/TR/WCAG21/)

**Zones tactiles** : les contrôles principaux (`.btn`, `.nav-link`, `.logout-button`, `.mobile-nav__link`, `.icon-button`, champs, selects, `.period-switch__item`, `.sort-link`, `.table-link`, `.link-arrow`, `.breadcrumb a`) prévoient une cible d'au moins 24 × 24 px, les actions principales et la navigation au moins 44 px de haut ; contrôles larges en mobile. Minimum contractuel WCAG 2.2 : 24 × 24 px ; recommandation renforcée 44 × 44 px. (Sources : WCAG 2.2 Understanding Target Size (Minimum) https://www.w3.org/WAI/WCAG22/Understanding/target-size-minimum.html ; WCAG 2.1 Understanding Target Size https://www.w3.org/WAI/WCAG21/Understanding/target-size.html ; WCAG 2.1 Understanding Target Size (Enhanced) https://www.w3.org/WAI/WCAG21/Understanding/target-size.html lorsque le niveau AAA est visé.)

## Typographie

- **Police unique : Manrope** pour toutes les pages, titres, corps, formulaires, tableaux, boutons, navigation, pages d'erreur et connexion. Police embarquée localement (`public/fonts/manrope-latin.woff2`, `manrope-latin-ext.woff2`, licence SIL OFL 1.1 `public/fonts/Manrope-OFL.txt`, obtenue via Google Fonts) ; repli `"Segoe UI", system-ui, sans-serif`. Les deux tokens `--font-body` et `--font-display` pointent vers Manrope ; plus de serif d'affichage.
- **Graisses** : 400 corps, 500 renforcement, 600 titres / libellés, 700 chiffres (font-variant-numeric `tabular-nums` pour montants et compteurs). Manrope embarquée en variable `200 800`.
- **Échelle** : corps 15 px ; petit texte 12–14 px ; labels tableau 11,5 px capitales ; `h1` 30 px (26 px mobile), `h2` 19 px, `h3` 17 px ; KPI 32 px (22 px mobile) ; page auth `h1` 28 px ; `.kpi__value` ; interligne 1,55 corps, 1,18 titres. (Sources : échelle typographique Material, https://material.io/design/typography/the-type-system.html ; hiérarchie et mesure NN/g.)
- **Hiérarchie** : `eyebrow` + `h1` + `page-subtitle` en tête de page ; `h2` panneaux ; `h3` sous-titres ; texte atténué `.muted`, `.field__hint`. (Source : https://www.nngroup.com/articles/dashboards-preattentive/)

## Espacement, grille, forme

- **Espacements** : multiples de 4 px (4, 8, 12, 16, 20, 24, 32, 40) ; grilles `.field-grid`, `.kpi-grid`, `.filter-panel__grid`, `.detail-grid`, `.split-layout`, `.order-summary` ; contenu `.container` max 1160 px ; marges page 38 px desktop / 14 px mobile ; mobile-first, breakpoints 480, 760, 1024, 1180 px (rendu vérifié 375 / 768 / 1024 / 1440 px). (Source : Spacing Methods, Material, https://material.io/design/layout/spacing-methods.html ; grille responsive https://material.io/design/layout/responsive-layout-grid.html ; breakpoints WCAG reflow.)
- **Arrondis** : `--radius-sm` 8 px ; `--radius` 12 px ; `--radius-lg` 18 px ; `--radius-xl` 24 px ; pilules pour badges / boutons pilule.
- **Ombres** : `--shadow-sm`, `--shadow`, `--shadow-lg`, discrètes, chaudes ; pas de glassmorphisme.
- **Mouvement** : transitions 0,15–0,25 s, pas de rebond ; `prefers-reduced-motion` respecté.

## Composants cohérents

`.btn`, `.field`, `.field__input`, `.field__select`, select personnalisé `.custom-select`, `.table-wrap`, `.panel`, `.badge`, `.flash`,  `.tabs`, `.kpi`, `.chart`, `.pagination`, `.filter-panel`, `.breadcrumb`, `.banner`, `.empty-state`, `.confirm-card`, `.line-row`, `.order-summary`, `.order-steps`, `.stat-list`, `.role-form`, `.mobile-nav`, `.mobile-topbar`, `.auth-card`. Composants internes rendus en liste blanche ; formulaire = labels liés, champs typés, validation native + serveur, erreurs proches du champ + `aria-describedby`, saisie conservée, `aria-invalid`.

**Design system** : système interne léger fondé sur tokens + composants récurrents, documenté ici. (Source : Design Systems 101, NN/g, https://www.nngroup.com/articles/design-systems-101/ ; USWDS Design tokens https://designsystem.digital.gov/design-tokens/ ; Atlassian Color https://atlassian.design/foundations/color.)

## Retour utilisateur

Succès `.flash--success`, erreur `.flash--error`, info `.flash--info`, `.banner--danger`, `.field-error`, `.empty-state`, indicateur de chargement `.btn[disabled]`, `aria-busy`, `data-loading-label`, protection anti double envoi. États vides avec consigne + action. Erreurs sans détail technique. Messages toujours accompagnés de texte + icône, pas seulement de la couleur. Fil d'ariane `.breadcrumb`. (Sources : WCAG Status Messages https://www.w3.org/WAI/WCAG21/Understanding/status-messages.html ; Error Identification https://www.w3.org/WAI/WCAG21/Understanding/error-identification.html ; Error Message Guidelines NN/g https://www.nngroup.com/articles/error-message-guidelines/ ; Visibility of System Status NN/g https://www.nngroup.com/articles/visibility-system-status/ ; Empty States Material https://material.io/design/communication/empty-states.html.)
