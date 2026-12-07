<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gargotte Manager</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<?php if(isset($_SESSION['user_id'])): ?>
<div class="app">

    <!-- SIDEBAR (desktop) -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <span>🍽️</span> Gargotte
        </div>
        <nav class="sidebar-nav">
            <?php if (in_array($_SESSION['user_role'] ?? '', ['gestionnaire', 'administrateur'])): ?>
            <a href="/admin/dashboard" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>">
                <?= icon('dashboard', 20) ?> Tableau de bord
            </a>
            <?php endif; ?>
            <a href="/admin/customers" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'customers') !== false ? 'active' : '' ?>">
                <?= icon('users', 20) ?> Clients
            </a>
            <a href="/admin/products" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'products') !== false ? 'active' : '' ?>">
                <?= icon('book', 20) ?> La Carte
            </a>
            <a href="/admin/orders" class="nav-link <?= strpos($_SERVER['REQUEST_URI'], 'orders') !== false ? 'active' : '' ?>">
                <?= icon('receipt', 20) ?> Commandes
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-card">
                <div class="user-avatar"><?= substr($_SESSION['user_role'] ?? 'U', 0, 1) ?></div>
                <div class="user-info">
                    <div class="user-role"><?= htmlspecialchars($_SESSION['user_role']) ?></div>
                    <a href="/logout" class="logout-link"><?= icon('logout', 12) ?> Déconnexion</a>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN -->
    <div class="main">
        <!-- Mobile header -->
        <header class="mobile-header">
            <div class="brand"><span>🍽️</span> Gargotte</div>
            <a href="/logout" style="color:var(--red-500)"><?= icon('logout', 20) ?></a>
        </header>
        <nav class="mobile-nav">
            <?php if (in_array($_SESSION['user_role'] ?? '', ['gestionnaire', 'administrateur'])): ?>
            <a href="/admin/dashboard" class="<?= strpos($_SERVER['REQUEST_URI'], 'dashboard') !== false ? 'active' : '' ?>">Dashboard</a>
            <?php endif; ?>
            <a href="/admin/customers" class="<?= strpos($_SERVER['REQUEST_URI'], 'customers') !== false ? 'active' : '' ?>">Clients</a>
            <a href="/admin/products" class="<?= strpos($_SERVER['REQUEST_URI'], 'products') !== false ? 'active' : '' ?>">Carte</a>
            <a href="/admin/orders" class="<?= strpos($_SERVER['REQUEST_URI'], 'orders') !== false ? 'active' : '' ?>">Commandes</a>
        </nav>

        <div class="main-content">
            <div class="container">
                <?= $content ?>
            </div>
        </div>
    </div>
</div>
<?php else: ?>
    <?= $content ?>
<?php endif; ?>

</body>
</html>