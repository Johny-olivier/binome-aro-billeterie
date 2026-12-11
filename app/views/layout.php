<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#211c18">
    <title><?php $documentTitle = $page_title ?? app_name(); ?><?= e($documentTitle) ?><?= $documentTitle !== app_name() ? ' · ' . e(app_name()) : '' ?></title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="stylesheet" href="/css/style.css">
    <script src="/js/app.js" defer></script>
</head>
<body class="app-body">
<a class="skip-link" href="#contenu">Aller au contenu</a>

<?php if (is_logged_in()): ?>
<?php $user = current_user(); ?>
<div class="app">
    <aside class="sidebar" aria-label="Navigation principale">
        <a class="brand" href="<?= is_manager() ? '/admin/dashboard' : '/admin/orders' ?>">
            <span class="brand-mark" aria-hidden="true">G</span>
            <span class="brand-text">
                <strong><?= e(app_name()) ?></strong>
                <small>Gestion du restaurant</small>
            </span>
        </a>

        <nav class="sidebar-nav">
            <p class="nav-heading">Activité</p>
            <?php if (is_manager()): ?>
                <a class="nav-link<?= $active === 'dashboard' ? ' is-active' : '' ?>" href="/admin/dashboard"<?= $active === 'dashboard' ? ' aria-current="page"' : '' ?>>
                    <?= icon('dashboard', 19) ?><span>Tableau de bord</span>
                </a>
            <?php endif; ?>
            <a class="nav-link<?= $active === 'orders' ? ' is-active' : '' ?>" href="/admin/orders"<?= $active === 'orders' ? ' aria-current="page"' : '' ?>>
                <?= icon('receipt', 19) ?><span>Commandes</span>
            </a>
            <a class="nav-link<?= $active === 'customers' ? ' is-active' : '' ?>" href="/admin/customers"<?= $active === 'customers' ? ' aria-current="page"' : '' ?>>
                <?= icon('users', 19) ?><span>Clients</span>
            </a>
            <a class="nav-link<?= $active === 'products' ? ' is-active' : '' ?>" href="/admin/products"<?= $active === 'products' ? ' aria-current="page"' : '' ?>>
                <?= icon('book', 19) ?><span>La carte</span>
            </a>

            <?php if (is_manager()): ?>
                <a class="nav-link<?= $active === 'trash' ? ' is-active' : '' ?>" href="/admin/corbeille"<?= $active === 'trash' ? ' aria-current="page"' : '' ?>>
                    <?= icon('trash', 19) ?><span>Corbeille</span>
                </a>
            <?php endif; ?>

            <p class="nav-heading nav-heading--spaced">Compte</p>
            <a class="nav-link<?= $active === 'profile' ? ' is-active' : '' ?>" href="/admin/profile"<?= $active === 'profile' ? ' aria-current="page"' : '' ?>>
                <?= icon('user', 19) ?><span>Mon profil</span>
            </a>
            <?php if (is_admin()): ?>
                <a class="nav-link<?= $active === 'users' ? ' is-active' : '' ?>" href="/admin/users"<?= $active === 'users' ? ' aria-current="page"' : '' ?>>
                    <?= icon('settings', 19) ?><span>Comptes</span>
                </a>
                <a class="nav-link<?= $active === 'journal' ? ' is-active' : '' ?>" href="/admin/journal"<?= $active === 'journal' ? ' aria-current="page"' : '' ?>>
                    <?= icon('receipt', 19) ?><span>Journal</span>
                </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <a class="user-card" href="/admin/profile">
                <span class="avatar" aria-hidden="true"><?= e(initials($user['name'])) ?></span>
                <span class="user-info">
                    <strong><?= e($user['name']) ?></strong>
                    <small><?= e(role_label($user['role'])) ?></small>
                </span>
            </a>
            <form method="POST" action="/logout" class="logout-form">
                <?= csrf_field() ?>
                <button type="submit" class="logout-button">
                    <?= icon('logout', 17) ?><span>Se déconnecter</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="mobile-topbar">
            <a class="brand brand--compact" href="<?= is_manager() ? '/admin/dashboard' : '/admin/orders' ?>">
                <span class="brand-mark" aria-hidden="true">G</span>
                <span class="brand-text"><strong><?= e(app_name()) ?></strong></span>
            </a>
            <div class="mobile-topbar__actions">
                <a class="icon-button" href="/admin/profile" aria-label="Mon profil"><?= icon('user', 20) ?></a>
                <form method="POST" action="/logout">
                    <?= csrf_field() ?>
                    <button type="submit" class="icon-button icon-button--danger" aria-label="Se déconnecter"><?= icon('logout', 20) ?></button>
                </form>
            </div>
        </header>

        <main id="contenu" class="main-content">
            <div class="container">
                <?php foreach (($flashes ?? []) as $message): ?>
                    <?php
                    $type = in_array($message['type'] ?? '', ['success', 'error', 'info'], true)
                        ? $message['type']
                        : 'info';
                    $iconName = $type === 'success' ? 'check-circle' : ($type === 'error' ? 'alert-triangle' : 'info');
                    ?>
                    <div class="flash flash--<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
                        <?= icon($iconName, 19) ?>
                        <span><?= e($message['message'] ?? '') ?></span>
                        <button type="button" class="flash__close" data-dismiss-flash aria-label="Fermer le message"><?= icon('x', 16) ?></button>
                    </div>
                <?php endforeach; ?>

                <?= breadcrumbs($breadcrumbs ?? []) ?>

                <?= $content ?>
            </div>
        </main>

        <nav class="mobile-nav" aria-label="Navigation mobile">
            <?php if (is_manager()): ?>
                <a href="/admin/dashboard" class="mobile-nav__link<?= $active === 'dashboard' ? ' is-active' : '' ?>"<?= $active === 'dashboard' ? ' aria-current="page"' : '' ?>>
                    <?= icon('dashboard', 21) ?><span>Tableau</span>
                </a>
            <?php endif; ?>
            <a href="/admin/customers" class="mobile-nav__link<?= $active === 'customers' ? ' is-active' : '' ?>"<?= $active === 'customers' ? ' aria-current="page"' : '' ?>>
                <?= icon('users', 21) ?><span>Clients</span>
            </a>
            <a href="/admin/orders" class="mobile-nav__link<?= $active === 'orders' ? ' is-active' : '' ?>"<?= $active === 'orders' ? ' aria-current="page"' : '' ?>>
                <?= icon('receipt', 21) ?><span>Commandes</span>
            </a>
            <a href="/admin/products" class="mobile-nav__link<?= $active === 'products' ? ' is-active' : '' ?>"<?= $active === 'products' ? ' aria-current="page"' : '' ?>>
                <?= icon('book', 21) ?><span>Carte</span>
            </a>
            <a href="/admin/profile" class="mobile-nav__link<?= $active === 'profile' ? ' is-active' : '' ?>"<?= $active === 'profile' ? ' aria-current="page"' : '' ?>>
                <?= icon('user', 21) ?><span>Profil</span>
            </a>
        </nav>
    </div>
</div>
<?php else: ?>
<main id="contenu" class="public-main">
    <?php foreach (($flashes ?? []) as $message): ?>
        <?php $type = in_array($message['type'] ?? '', ['success', 'error', 'info'], true) ? $message['type'] : 'info'; ?>
        <div class="flash flash--<?= e($type) ?> flash--floating" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
            <?= icon($type === 'success' ? 'check-circle' : ($type === 'error' ? 'alert-triangle' : 'info'), 19) ?>
            <span><?= e($message['message'] ?? '') ?></span>
        </div>
    <?php endforeach; ?>
    <?= $content ?>
</main>
<?php endif; ?>
</body>
</html>
