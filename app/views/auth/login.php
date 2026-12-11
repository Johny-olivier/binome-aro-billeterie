<?php
$globalError = $errors['global'] ?? '';
?>
<div class="auth-shell">
    <section class="auth-card" aria-labelledby="titre-connexion">
        <a class="auth-brand" href="/">
            <span class="brand-mark" aria-hidden="true">G</span>
            <span class="brand-text">
                <strong><?= e(app_name()) ?></strong>
                <small>Gestion du restaurant</small>
            </span>
        </a>

        <div class="auth-heading">
            <p class="eyebrow">Espace équipe</p>
            <h1 id="titre-connexion">Connexion</h1>
            <p>Entrez vos identifiants pour retrouver votre service.</p>
        </div>

        <?php if ($globalError !== ''): ?>
            <div class="alert alert--error" role="alert">
                <?= icon('alert-triangle', 19) ?>
                <span><?= e($globalError) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="/login" class="auth-form" data-loading>
            <?= csrf_field() ?>
            <div class="field">
                <label class="field__label" for="email">Adresse e-mail</label>
                <input class="field__input<?= field_class($errors, 'email') ?>" type="email" id="email" name="email"
                       value="<?= old_value($values, 'email') ?>" autocomplete="username" required
                       placeholder="vous@gargotte.fr"<?= field_describedby($errors, 'email') ?>>
                <?= field_error($errors, 'email') ?>
            </div>

            <div class="field">
                <label class="field__label" for="password">Mot de passe</label>
                <input class="field__input<?= field_class($errors, 'password') ?>" type="password" id="password" name="password"
                       autocomplete="current-password" required<?= field_describedby($errors, 'password') ?>>
                <?= field_error($errors, 'password') ?>
            </div>

            <button type="submit" class="btn btn--primary btn--block auth-submit" data-loading-label="Connexion…">
                Se connecter
            </button>
        </form>

        <p class="auth-footer"><a href="/forgot-password">Mot de passe oublié ?</a></p>
        <p class="auth-footer">Pas encore de compte ? <a href="/register">Créer un compte</a></p>
        <p class="auth-note"><?= icon('lock', 14) ?> Connexion sécurisée, mots de passe hachés.</p>
    </section>
    <p class="auth-legal"><?= e(app_name()) ?> · Application de gestion · ITUniversity</p>
</div>
