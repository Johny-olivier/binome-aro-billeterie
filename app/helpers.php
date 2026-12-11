<?php

/**
 * Fonctions partagées : échappement, rendu, formulaires, droits, pagination.
 * Chargé avant le bootstrap par public/index.php.
 */

/** Échappe une valeur pour un contexte HTML. */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Icônes SVG inline (Heroicons, MIT). */
function icon(string $name, int $size = 20, string $class = ''): string
{
    static $icons = [
        'dashboard' => '<path d="M4 5a1 1 0 011-1h5v7H4V5zm10-1h5a1 1 0 011 1v4h-6V4zM4 15h6v5H5a1 1 0 01-1-1v-4zm10 0h6v4a1 1 0 01-1 1h-5v-5z"/>',
        'users' => '<path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'book' => '<path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
        'receipt' => '<path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        'plus' => '<path d="M12 4v16m8-8H4"/>',
        'search' => '<path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>',
        'eye' => '<path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>',
        'pencil' => '<path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>',
        'trash' => '<path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>',
        'arrow-left' => '<path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>',
        'arrow-right' => '<path d="M14 5l7 7m0 0l-7 7m7-7H3"/>',
        'arrow-up' => '<path d="M5 10l7-7m0 0l7 7m-7-7v18"/>',
        'arrow-down' => '<path d="M19 14l-7 7m0 0l-7-7m7 7V3"/>',
        'chevron-down' => '<path d="M19 9l-7 7-7-7"/>',
        'chevron-left' => '<path d="M15 19l-7-7 7-7"/>',
        'chevron-right' => '<path d="M9 5l7 7-7 7"/>',
        'phone' => '<path d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>',
        'mail' => '<path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        'euro' => '<path d="M15 9a2 2 0 10-4 0v5a2 2 0 104 0m-4 0h6m-6 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'clock' => '<path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'chart-line' => '<path d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/>',
        'chart-bar' => '<path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>',
        'logout' => '<path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>',
        'exclamation' => '<path d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'check' => '<path d="M5 13l4 4L19 7"/>',
        'check-circle' => '<path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'x' => '<path d="M6 18L18 6M6 6l12 12"/>',
        'user' => '<path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
        'settings' => '<path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
        'filter' => '<path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>',
        'calendar' => '<path d="M8 7V3m8 4V3M4 11h16M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
        'restore' => '<path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>',
        'lock' => '<path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>',
        'tag' => '<path d="M7 7h.01M7 3h5a2 2 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>',
        'cart' => '<path d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>',
        'alert-triangle' => '<path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>',
        'info' => '<path d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        'home' => '<path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
        'inbox' => '<path d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>',
        'spinner' => '<path d="M4 12a8 8 0 018-8" stroke-linecap="round"/>',
    ];

    $path = $icons[$name] ?? '';
    $class = trim('icon ' . $class);

    return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size
        . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" '
        . 'stroke-linecap="round" stroke-linejoin="round" class="' . e($class) . '" '
        . 'aria-hidden="true" focusable="false">' . $path . '</svg>';
}

/** Nom affiché de l'application. */
function app_name(): string
{
    $app = Flight::get('app');
    return is_array($app) && !empty($app['nom']) ? (string) $app['nom'] : 'Gargotte';
}

/** Devise affichée. */
function currency(): string
{
    $app = Flight::get('app');
    return is_array($app) && !empty($app['devise']) ? (string) $app['devise'] : '€';
}

/** Montant formaté, virgule décimale et espace insécable. */
function money($amount): string
{
    return number_format((float) $amount, 2, ',', ' ') . ' ' . currency();
}

/** Date lisible en français. */
function date_fr(?string $datetime, bool $withTime = false): string
{
    if (empty($datetime)) {
        return '—';
    }
    $timestamp = strtotime($datetime);
    if ($timestamp === false) {
        return e($datetime);
    }
    return date($withTime ? 'd/m/Y à H:i' : 'd/m/Y', $timestamp);
}

/** Initiales d'un nom (deux lettres au maximum). */
function initials(string $name): string
{
    $parts = preg_split('/\s+/u', trim($name)) ?: [];
    $letters = '';
    foreach ($parts as $part) {
        if ($part !== '') {
            $letters .= mb_substr($part, 0, 1);
        }
        if (mb_strlen($letters) >= 2) {
            break;
        }
    }
    return mb_strtoupper($letters !== '' ? $letters : '?');
}

/** Libellé d'un rôle. */
function role_label(string $role): string
{
    $labels = [
        'utilisateur' => 'Utilisateur',
        'gestionnaire' => 'Gestionnaire',
        'administrateur' => 'Administrateur',
    ];
    return $labels[$role] ?? ucfirst($role);
}

/** Libellé d'un statut de commande. */
function order_status_label(string $status): string
{
    $labels = [
        'draft' => 'Brouillon',
        'validated' => 'Validée',
        'delivered' => 'Livrée',
        'cancelled' => 'Annulée',
    ];
    return $labels[$status] ?? ucfirst($status);
}

/** Classe visuelle d'un statut. */
function order_status_tone(string $status): string
{
    $tones = [
        'draft' => 'neutral',
        'validated' => 'warning',
        'delivered' => 'success',
        'cancelled' => 'danger',
    ];
    return $tones[$status] ?? 'neutral';
}

/** Badge de statut accessible (texte + couleur). */
function order_status_badge(string $status): string
{
    return '<span class="badge badge--' . e(order_status_tone($status)) . '">'
        . e(order_status_label($status)) . '</span>';
}

/** Utilisateur connecté, ou null. */
function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }
    return [
        'id' => (int) $_SESSION['user_id'],
        'name' => (string) ($_SESSION['user_name'] ?? ''),
        'role' => (string) ($_SESSION['user_role'] ?? 'utilisateur'),
    ];
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function user_role(): string
{
    $user = current_user();
    return $user['role'] ?? 'visiteur';
}

function is_manager(): bool
{
    return in_array(user_role(), ['gestionnaire', 'administrateur'], true);
}

function is_admin(): bool
{
    return user_role() === 'administrateur';
}

/** Redirige vers la page de connexion si nécessaire. */
function require_login(): void
{
    if (!is_logged_in()) {
        flash('error', 'Veuillez vous connecter pour accéder à cette page.');
        Flight::redirect('/login');
        exit;
    }
}

/** Réserve une action aux gestionnaires et administrateurs. */
function require_manager(): void
{
    require_login();
    if (!is_manager()) {
        Flight::redirect('/403');
        exit;
    }
}

/** Réserve une action aux administrateurs. */
function require_admin(): void
{
    require_login();
    if (!is_admin()) {
        Flight::redirect('/403');
        exit;
    }
}

/** Un utilisateur ne touche qu'à ses propres commandes. */
function require_order_access(int $ownerId): void
{
    require_login();
    if (!is_manager() && (int) current_user()['id'] !== $ownerId) {
        Flight::redirect('/403');
        exit;
    }
}

/** Jeton CSRF de la session. */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

/** Champ caché CSRF. */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(csrf_token()) . '">';
}

/** Rend une page d'erreur complète avec le bon code HTTP, hors flux de route. */
function render_error_page(int $code, string $view, array $data = [], bool $exit = true): void
{
    Flight::response()->status($code);
    ob_start();
    page($view, $data);
    $html = (string) ob_get_clean();
    Flight::halt($code, $html, $exit);
}

/** Vérifie le jeton CSRF de la requête POST. */
function csrf_check(): void
{
    $token = $_POST['_token'] ?? '';
    if (!is_string($token) || $token === '' || !hash_equals(csrf_token(), $token)) {
        render_error_page(403, 'errors/403', [
            'page_title' => 'Session expirée',
            'titre' => 'Votre session a expiré',
            'message' => 'Le formulaire n’a pas pu être vérifié. Rechargez la page puis réessayez.',
        ]);
    }
}

/** Enregistre un message flash. */
function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

/** Récupère et vide les messages flash. */
function take_flashes(): array
{
    $flashes = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return is_array($flashes) ? $flashes : [];
}

/** Flash puis redirection. */
function flash_redirect(string $url, string $type, string $message): void
{
    flash($type, $message);
    Flight::redirect($url);
    exit;
}

/** Rend une vue dans le layout global. */
function page(string $view, array $data = []): void
{
    $data['flashes'] = take_flashes();
    $data['active'] = $data['active'] ?? '';
    $data['page_title'] = $data['page_title'] ?? app_name();
    $data['breadcrumbs'] = $data['breadcrumbs'] ?? [];
    $content = Flight::view()->fetch($view, $data);
    Flight::render('layout', array_merge($data, ['content' => $content]));
}

/** Fil d’Ariane : [['label' => 'Clients', 'url' => '/admin/customers'], ...]. */
function breadcrumbs(array $items): string
{
    if ($items === []) {
        return '';
    }
    $html = '<nav class="breadcrumb" aria-label="Fil d’Ariane"><ol>';
    $last = count($items) - 1;
    foreach ($items as $index => $item) {
        $label = e($item['label'] ?? '');
        if ($index === $last || empty($item['url'])) {
            $html .= '<li aria-current="page">' . $label . '</li>';
        } else {
            $html .= '<li><a href="' . e($item['url']) . '">' . $label . '</a>'
                . icon('chevron-right', 12, 'breadcrumb__sep') . '</li>';
        }
    }
    return $html . '</ol></nav>';
}

/** Lit une valeur POST texte, nettoyée. */
function post_string(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? trim($value) : '';
}

/** Lit une valeur POST entière. */
function post_int(string $key): int
{
    return (int) ($_POST[$key] ?? 0);
}

/** Adresse e-mail valide. */
function is_valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/** Valeur d'un champ conservée après erreur. */
function old_value(array $values, string $key, string $default = ''): string
{
    return e($values[$key] ?? $default);
}

/** Message d'erreur sous un champ. */
function field_error(array $errors, string $key): string
{
    if (empty($errors[$key])) {
        return '';
    }
    return '<p class="field-error" id="erreur-' . e($key) . '">' . e($errors[$key]) . '</p>';
}

/** Classe d'invalidation d'un champ. */
function field_class(array $errors, string $key): string
{
    return empty($errors[$key]) ? '' : ' is-invalid';
}

/** Attribut aria-describedby si le champ est en erreur. */
function field_describedby(array $errors, string $key): string
{
    return empty($errors[$key]) ? '' : ' aria-describedby="erreur-' . e($key) . '" aria-invalid="true"';
}

/** Pagination calculée. */
function paginate(int $total, int $page, int $perPage = 10): array
{
    $pages = max(1, (int) ceil($total / max(1, $perPage)));
    $page = max(1, min($page, $pages));
    $offset = ($page - 1) * $perPage;
    $from = $total === 0 ? 0 : $offset + 1;
    $to = min($total, $offset + $perPage);

    return [
        'total' => $total,
        'page' => $page,
        'per_page' => $perPage,
        'pages' => $pages,
        'offset' => $offset,
        'from' => $from,
        'to' => $to,
    ];
}

/** URL courante avec paramètres modifiés. */
function query_url(array $overrides = []): string
{
    $params = array_merge($_GET, $overrides);
    $params = array_filter($params, static function ($value) {
        return $value !== null && $value !== '';
    });
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $query = http_build_query($params);
    return $path . ($query !== '' ? '?' . $query : '');
}

/** URL d'une page de pagination. */
function page_url(int $page): string
{
    return query_url(['page' => $page]);
}

/** Lien d'en-tête de tableau pour changer le tri. */
function sort_link(string $column, string $label, string $sort, string $direction): string
{
    $isActive = $sort === $column;
    $next = $isActive && $direction === 'asc' ? 'desc' : 'asc';
    $arrow = $isActive ? icon($direction === 'asc' ? 'arrow-up' : 'arrow-down', 13) : '';
    $aria = $isActive ? ', tri ' . ($direction === 'asc' ? 'croissant' : 'décroissant') : '';

    return '<a class="sort-link' . ($isActive ? ' is-active' : '') . '" href="'
        . e(query_url(['sort' => $column, 'direction' => $next, 'page' => 1]))
        . '" aria-label="Trier par ' . e($label) . $aria . '">' . e($label) . $arrow . '</a>';
}

/** Attribut aria-sort pour une colonne triée. */
function sort_aria(string $column, string $sort, string $direction): string
{
    if ($sort !== $column) {
        return '';
    }
    return ' aria-sort="' . ($direction === 'asc' ? 'ascending' : 'descending') . '"';
}

/** Liens de pagination accessibles. */
function pagination_links(array $pagination): string
{
    if (($pagination['pages'] ?? 1) <= 1) {
        return '';
    }

    $page = (int) $pagination['page'];
    $pages = (int) $pagination['pages'];
    $start = max(1, $page - 2);
    $end = min($pages, $page + 2);

    $html = '<nav class="pagination" aria-label="Pagination"><ul>';
    $html .= $page > 1
        ? '<li><a class="pagination__link" href="' . e(page_url($page - 1)) . '" rel="prev">' . icon('chevron-left', 16) . '<span class="sr-only">Page précédente</span></a></li>'
        : '<li><span class="pagination__link is-disabled">' . icon('chevron-left', 16) . '<span class="sr-only">Page précédente</span></span></li>';

    if ($start > 1) {
        $html .= '<li><a class="pagination__link" href="' . e(page_url(1)) . '">1</a></li>';
        if ($start > 2) {
            $html .= '<li><span class="pagination__ellipsis">…</span></li>';
        }
    }

    for ($i = $start; $i <= $end; $i++) {
        if ($i === $page) {
            $html .= '<li><span class="pagination__link is-current" aria-current="page">' . $i . '</span></li>';
        } else {
            $html .= '<li><a class="pagination__link" href="' . e(page_url($i)) . '">' . $i . '</a></li>';
        }
    }

    if ($end < $pages) {
        if ($end < $pages - 1) {
            $html .= '<li><span class="pagination__ellipsis">…</span></li>';
        }
        $html .= '<li><a class="pagination__link" href="' . e(page_url($pages)) . '">' . $pages . '</a></li>';
    }

    $html .= $page < $pages
        ? '<li><a class="pagination__link" href="' . e(page_url($page + 1)) . '" rel="next">' . icon('chevron-right', 16) . '<span class="sr-only">Page suivante</span></a></li>'
        : '<li><span class="pagination__link is-disabled">' . icon('chevron-right', 16) . '<span class="sr-only">Page suivante</span></span></li>';

    return $html . '</ul></nav>';
}


/**
 * Écrit une action sensible dans le journal.
 * Aucun mot de passe ni jeton ne passe ici : seulement action, entité et libellé.
 */
function audit(string $action, ?string $entityType = null, ?int $entityId = null, ?string $description = null, ?int $actorId = null, ?string $actorName = null): void
{
    try {
        $user = current_user();
        $model = new \app\models\AuditLogModel(Flight::db());
        $model->log(
            $actorId ?? ($user['id'] ?? null),
            $actorName ?? ($user['name'] ?? 'Visiteur'),
            $action,
            $entityType,
            $entityId,
            $description
        );
    } catch (Throwable) {
        // Le journal ne doit jamais empêcher l'action utilisateur.
    }
}

/** Envoi simulé : le lien est écrit dans un fichier local, hors dossier public. */
function send_simulated_email(string $to, string $subject, string $link): void
{
    $directory = dirname(__DIR__) . '/storage/logs';
    if (!is_dir($directory)) {
        mkdir($directory, 0775, true);
    }
    $line = date('Y-m-d H:i:s') . ' | To: ' . $to . ' | Subject: ' . $subject . ' | Link: ' . $link . "\n";
    file_put_contents($directory . '/emails.log', $line, FILE_APPEND);
}

/** Langue courante de l'interface (français ou anglais). */
function current_locale(): string
{
    $locale = (string) ($_SESSION['user_locale'] ?? 'fr');
    return $locale === 'en' ? 'en' : 'fr';
}

/** Libellé principal traduit, pour la navigation et les boutons du layout. */
function t(string $key): string
{
    static $labels = [
        'fr' => [
            'activity' => 'Activité',
            'dashboard' => 'Tableau de bord',
            'orders' => 'Commandes',
            'customers' => 'Clients',
            'menu' => 'La carte',
            'account' => 'Compte',
            'profile' => 'Mon profil',
            'accounts' => 'Comptes',
            'trash' => 'Corbeille',
            'journal' => 'Journal',
            'signout' => 'Se déconnecter',
            'management' => 'Gestion du restaurant',
            'table' => 'Tableau',
            'card' => 'Carte',
        ],
        'en' => [
            'activity' => 'Activity',
            'dashboard' => 'Dashboard',
            'orders' => 'Orders',
            'customers' => 'Customers',
            'menu' => 'Menu',
            'account' => 'Account',
            'profile' => 'My profile',
            'accounts' => 'Accounts',
            'trash' => 'Trash',
            'journal' => 'Journal',
            'signout' => 'Sign out',
            'management' => 'Restaurant management',
            'table' => 'Dashboard',
            'card' => 'Menu',
        ],
    ];

    return $labels[current_locale()][$key] ?? $key;
}
