<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Gargotte</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
<div class="auth-page">
    <div class="auth-visual">
        <div class="logo">🍽️</div>
        <h1>Rejoignez la Gargotte</h1>
        <p>Créez votre compte employé pour commencer.</p>
    </div>
    <div class="auth-form-side">
        <div class="auth-box">
            <h2>Inscription</h2>
            <p class="subtitle">Créez votre compte pour accéder à l'application.</p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?= icon('exclamation', 18) ?> <?= $error ?></div>
            <?php endif; ?>

            <form method="POST" action="/register">
                <div class="form-group">
                    <label class="form-label">Adresse email</label>
                    <input type="email" name="email" required class="form-input" placeholder="vous@exemple.fr">
                </div>
                <div class="form-group">
                    <label class="form-label">Mot de passe</label>
                    <input type="password" name="password" required class="form-input" placeholder="••••••••">
                </div>
                <button type="submit" class="auth-submit">S'inscrire</button>
            </form>

            <p class="auth-footer">Déjà un compte ? <a href="/login">Se connecter</a></p>
        </div>
    </div>
</div>
</body>
</html>