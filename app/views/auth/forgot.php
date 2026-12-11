<?php $globalError = $errors['global'] ?? ''; ?>
<div class="auth-shell">
    <section class="auth-card" aria-labelledby="titre-oubli">
        <a class="auth-brand" href="/">
            <span class="brand-mark" aria-hidden="true">G</span>
            <span class="brand-text"><strong><?= e(app_name()) ?></strong><small>Gestion du restaurant</small></span>
        </a>
        <div class="auth-heading">
            <p class="eyebrow">Compte</p>
            <h1 id="titre-oubli">Mot de passe oublié</h1>
            <p>Indiquez votre adresse e-mail. Si un compte correspond, nous envoyons un lien pour choisir un nouveau mot de passe.</p>
        </div>
        <?php if ($globalError !== ''): ?>
            <div class="alert alert--error" role="alert"><?= icon('alert-triangle', 19) ?><span><?= e($globalError) ?></span></div>
        <?php endif; ?>
        <form method="POST" action="/forgot-password" class="auth-form" data-loading>
            <?= csrf_field() ?>
            <div class="field">
                <label class="field__label" for="email">Adresse e-mail</label>
                <input class="field__input" type="email" id="email" name="email" value="<?= old_value($values, 'email') ?>" autocomplete="username" required placeholder="vous@gargotte.fr">
            </div>
            <button type="submit" class="btn btn--primary btn--block auth-submit" data-loading-label="Envoi…">Recevoir le lien</button>
        </form>
        <p class="auth-footer">Retour à la <a href="/login">connexion</a></p>
    </section>
</div>
