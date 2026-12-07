<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gargotte</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-visual">
        <div class="logo">🍽️</div>
        <h1>Bienvenue à la Gargotte</h1>
        <p>Gérez vos clients, votre carte et vos commandes en toute simplicité.</p>
    </div>
    <div class="auth-form-side">
        <div class="auth-box">
            <h2>Connexion</h2>
            <p class="subtitle">Entrez vos identifiants pour accéder à votre espace.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?= icon('exclamation', 18) ?> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST" action="/login">
                <div class="form-group">
                    <label class="form-label">Adresse email</label>
                    <input type="email" name="email" required class="form-input" placeholder="vous@exemple.fr">
                </div>
                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" required class="form-input" placeholder="••••••••">
                </div>
                <button type="submit" class="auth-submit">Se connecter</button>
            </form>

            <p class="auth-footer">Pas encore de compte ? <a href="/register">Créer un compte</a></p>
        </div>
    </div>
</div>
</body>
</html>