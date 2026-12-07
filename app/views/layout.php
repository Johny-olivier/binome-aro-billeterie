<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gargotte Manager</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f9f9f9; }
        .navbar { background: #2c3e50; color: white; padding: 15px; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin-right: 15px; }
        .container { max-width: 1000px; margin: 20px auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
        .btn { padding: 8px 12px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; border: none; cursor: pointer; }
        .btn-danger { background: #e74c3c; }
        .alert { padding: 10px; margin-bottom: 15px; border-radius: 4px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <?php if(isset($_SESSION['user_id'])): ?>
    <div class="navbar">
        <div>
            <strong>🍽️ Gargotte</strong> | 
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/admin/customers">Clients</a>
            <a href="/admin/products">Carte</a>
            <a href="/admin/orders">Commandes</a>
        </div>
        <div>
            Connecté en tant que : <?= $_SESSION['user_role'] ?> | 
            <a href="/logout">Déconnexion</a>
        </div>
    </div>
    <?php endif; ?>

    <div class="container">
        <?= $content ?>
    </div>
</body>
</html>