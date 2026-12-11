<?php $globalError = $errors['global'] ?? ''; ?>
<div class="auth-shell">
    <section class="auth-card" aria-labelledby="titre-reset">
        <a class="auth-brand" href="/">
            <span class="brand-mark" aria-hidden="true">G</span>
            <span class="brand-text"><strong><?= e(app_name()) ?></strong><small>Gestion du restaurant</small></span>
        </a>
        <div class="auth-heading">
            <p class="eyebrow">Sécurité</p>
            <h1 id="titre-reset">Nouveau mot de passe</h1>
            <p>Choisissez un mot de passe d’au moins 8 caractères.</p>
        </div>
        <?php if ($globalError !== ''): ?>
            <div class="alert alert--error" role="alert"><?= icon('alert-triangle', 19) ?><span><?= e($globalError) ?></span></div>
        <?php endif; ?>
        <?php if ($token !== ''): ?>
            <form method="POST" action="/reset-password" class="auth-form" data-loading>
                <?= csrf_field() ?>
                <input type="hidden" name="token" value="<?= e($token) ?>">
                <div class="field">
                    <label class="field__label" for="new_password">Nouveau mot de passe</label>
                    <input class="field__input<?= field_class($errors, 'new_password') ?>" type="password" id="new_password" name="new_password" autocomplete="new-password" required minlength="8"<?= field_describedby($errors, 'new_password') ?>>
                    <?= field_error($errors, 'new_password') ?>
                </div>
                <div class="field">
                    <label class="field__label" for="new_password_confirm">Confirmer le mot de passe</label>
                    <input class="field__input<?= field_class($errors, 'new_password_confirm') ?>" type="password" id="new_password_confirm" name="new_password_confirm" autocomplete="new-password" required<?= field_describedby($errors, 'new_password_confirm') ?>>
                    <?= field_error($errors, 'new_password_confirm') ?>
                </div>
                <button type="submit" class="btn btn--primary btn--block auth-submit" data-loading-label="Modification…">Changer le mot de passe</button>
            </form>
        <?php else: ?>
            <p class="auth-footer"><a href="/forgot-password">Demander un nouveau lien</a></p>
        <?php endif; ?>
        <p class="auth-footer">Retour à la <a href="/login">connexion</a></p>
    </section>
</div>
