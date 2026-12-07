<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gargotte Manager</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f9f9f9; }
        .navbar { background: #2c3e50; color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .navbar a { color: white; text-decoration: none; margin-right: 15px; transition: opacity 0.2s; }
        .navbar a:hover { opacity: 0.7; }
        .navbar .brand { font-weight: bold; font-size: 1.2em; margin-right: 20px; }
        .container { max-width: 1000px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { display: inline-block; padding: 8px 12px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
        .role-badge { background: #34495e; padding: 4px 8px; border-radius: 4px; font-size: 0.85em; text-transform: capitalize; }
    </style>
</head>
<body>
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="navbar">
        <div>
            <span class="brand">🍽️ Gargotte</span>
            
            <?php if (in_array($_SESSION['user_role'] ?? '', ['gestionnaire', 'administrateur'])): ?>
                <a href="/admin/dashboard">Dashboard</a>
            <?php endif; ?>
            
            <a href="/admin/customers">Clients</a>
            <a href="/admin/products">Carte</a>
            <a href="/admin/orders">Commandes</a>
        </div>
        <div>
            <span class="role-badge"><?= htmlspecialchars($_SESSION['user_role'] ?? 'inconnu') ?></span>
            <a href="/logout" style="margin-left: 15px;">Déconnexion</a>
        </div>
    </div>
    <?php endif; ?>

    <div class="container">
        <?= $content ?>
    </div>
</body>
</html>