<?php
$globalError = $errors['global'] ?? '';
?>
<div class="auth-shell">
    <section class="auth-card" aria-labelledby="titre-inscription">
        <a class="auth-brand" href="/">
            <span class="brand-mark" aria-hidden="true">G</span>
            <span class="brand-text">
                <strong><?= e(app_name()) ?></strong>
                <small>Gestion du restaurant</small>
            </span>
        </a>

        <div class="auth-heading">
            <p class="eyebrow">Nouveau membre</p>
            <h1 id="titre-inscription">Créer un compte</h1>
            <p>Rejoignez l’équipe et commencez à prendre les commandes.</p>
        </div>

        <?php if ($globalError !== ''): ?>
            <div class="alert alert--error" role="alert">
                <?= icon('alert-triangle', 19) ?>
                <span><?= e($globalError) ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="/register" class="auth-form" data-loading>
            <?= csrf_field() ?>
            <div class="field">
                <label class="field__label" for="name">Nom complet</label>
                <input class="field__input<?= field_class($errors, 'name') ?>" type="text" id="name" name="name"
                       value="<?= old_value($values, 'name') ?>" autocomplete="name" required
                       placeholder="Jean Serveur"<?= field_describedby($errors, 'name') ?>>
                <?= field_error($errors, 'name') ?>
            </div>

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
                       autocomplete="new-password" required minlength="8"<?= field_describedby($errors, 'password') ?>>
                <p class="field__hint">8 caractères minimum.</p>
                <?= field_error($errors, 'password') ?>
            </div>

            <div class="field">
                <label class="field__label" for="password_confirm">Confirmer le mot de passe</label>
                <input class="field__input<?= field_class($errors, 'password_confirm') ?>" type="password" id="password_confirm"
                       name="password_confirm" autocomplete="new-password" required
                       <?= field_describedby($errors, 'password_confirm') ?>>
                <?= field_error($errors, 'password_confirm') ?>
            </div>

            <button type="submit" class="btn btn--primary btn--block auth-submit" data-loading-label="Création du compte…">
                S’inscrire
            </button>
        </form>

        <p class="auth-footer">Déjà un compte ? <a href="/login">Se connecter</a></p>
    </section>
    <p class="auth-legal"><?= e(app_name()) ?> · Application de gestion · ITUniversity</p>
</div>
