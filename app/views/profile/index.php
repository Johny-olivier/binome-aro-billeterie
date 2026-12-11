<?php
$since = $utilisateur['created_at'] ?? null;
?>
<div class="page-head">
    <div class="identity identity--hero">
        <span class="avatar avatar--lg" aria-hidden="true"><?= e(initials($utilisateur['name'])) ?></span>
        <div>
            <p class="eyebrow">Compte personnel</p>
            <h1><?= e($utilisateur['name']) ?></h1>
            <p class="page-subtitle">
                <span class="badge badge--neutral"><?= e(role_label($utilisateur['role'])) ?></span>
                <?php if ($since): ?>
                    <span class="muted">Membre depuis le <?= e(date_fr($since)) ?></span>
                <?php endif; ?>
            </p>
        </div>
    </div>
</div>

<div class="split-layout">
    <section class="panel panel--compact">
        <div class="panel__head">
            <div>
                <h2>Informations personnelles</h2>
                <p>Votre nom et votre adresse de connexion.</p>
            </div>
        </div>

        <form method="POST" action="/admin/profile" class="stack-form" data-loading>
            <?= csrf_field() ?>

            <div class="field">
                <label class="field__label" for="profile-name">Nom complet <span class="required" aria-hidden="true">*</span></label>
                <input class="field__input<?= field_class($profile_errors, 'name') ?>" type="text" id="profile-name" name="name"
                       value="<?= old_value($profile_values, 'name') ?>" required maxlength="80"
                       autocomplete="name"<?= field_describedby($profile_errors, 'name') ?>>
                <?= field_error($profile_errors, 'name') ?>
            </div>

            <div class="field">
                <label class="field__label" for="profile-email">Adresse e-mail <span class="required" aria-hidden="true">*</span></label>
                <input class="field__input<?= field_class($profile_errors, 'email') ?>" type="email" id="profile-email" name="email"
                       value="<?= old_value($profile_values, 'email') ?>" required maxlength="190"
                       autocomplete="username"<?= field_describedby($profile_errors, 'email') ?>>
                <?= field_error($profile_errors, 'email') ?>
            </div>

            <div class="field">
                <label class="field__label" for="profile-current">Mot de passe actuel</label>
                <input class="field__input<?= field_class($profile_errors, 'current_password') ?>" type="password"
                       id="profile-current" name="current_password" autocomplete="current-password"
                       placeholder="Requis uniquement pour changer d’e-mail"<?= field_describedby($profile_errors, 'current_password') ?>>
                <p class="field__hint">Pour des raisons de sécurité, confirmez votre mot de passe avant de changer d’adresse.</p>
                <?= field_error($profile_errors, 'current_password') ?>
            </div>

            <div class="form-actions form-actions--start">
                <button type="submit" class="btn btn--primary" data-loading-label="Enregistrement…">
                    Enregistrer les informations
                </button>
            </div>
        </form>
    </section>

    <section class="panel panel--compact">
        <div class="panel__head">
            <div>
                <h2>Mot de passe</h2>
                <p>Choisissez un mot de passe long et unique.</p>
            </div>
        </div>

        <form method="POST" action="/admin/profile/password" class="stack-form" data-loading>
            <?= csrf_field() ?>
            <input type="hidden" name="username" value="<?= e($utilisateur['email'] ?? '') ?>" autocomplete="username">

            <div class="field">
                <label class="field__label" for="old-password">Mot de passe actuel <span class="required" aria-hidden="true">*</span></label>
                <input class="field__input<?= field_class($password_errors, 'old_password') ?>" type="password"
                       id="old-password" name="old_password" required autocomplete="current-password"
                       <?= field_describedby($password_errors, 'old_password') ?>>
                <?= field_error($password_errors, 'old_password') ?>
            </div>

            <div class="field">
                <label class="field__label" for="new-password">Nouveau mot de passe <span class="required" aria-hidden="true">*</span></label>
                <input class="field__input<?= field_class($password_errors, 'new_password') ?>" type="password"
                       id="new-password" name="new_password" required minlength="8" autocomplete="new-password"
                       <?= field_describedby($password_errors, 'new_password') ?>>
                <p class="field__hint">8 caractères minimum, différent de l’ancien.</p>
                <?= field_error($password_errors, 'new_password') ?>
            </div>

            <div class="field">
                <label class="field__label" for="new-password-confirm">Confirmer le nouveau mot de passe <span class="required" aria-hidden="true">*</span></label>
                <input class="field__input<?= field_class($password_errors, 'new_password_confirm') ?>" type="password"
                       id="new-password-confirm" name="new_password_confirm" required autocomplete="new-password"
                       <?= field_describedby($password_errors, 'new_password_confirm') ?>>
                <?= field_error($password_errors, 'new_password_confirm') ?>
            </div>

            <div class="form-actions form-actions--start">
                <button type="submit" class="btn btn--secondary" data-loading-label="Modification…">
                    Modifier le mot de passe
                </button>
            </div>
        </form>
    </section>
</div>


<section class="panel panel--compact section-block">
    <div class="panel__head">
        <div>
            <h2>Préférences</h2>
            <p>Langue de la navigation et alertes du tableau de bord. Ces choix sont enregistrés sur votre compte.</p>
        </div>
    </div>
    <form method="POST" action="/admin/profile/preferences" class="stack-form" data-loading>
        <?= csrf_field() ?>
        <div class="field-grid">
            <div class="field">
                <label class="field__label" for="pref-locale">Langue de l’interface</label>
                <select class="field__select<?= field_class($preference_errors, 'locale') ?>" id="pref-locale" name="locale" data-custom<?= field_describedby($preference_errors, 'locale') ?>>
                    <option value="fr"<?= ($preferences['locale'] ?? 'fr') === 'fr' ? ' selected' : '' ?>>Français</option>
                    <option value="en"<?= ($preferences['locale'] ?? 'fr') === 'en' ? ' selected' : '' ?>>English</option>
                </select>
                <?= field_error($preference_errors, 'locale') ?>
            </div>
            <div class="field">
                <label class="field__label" for="pref-notifications">Alertes du tableau de bord</label>
                <select class="field__select<?= field_class($preference_errors, 'notifications') ?>" id="pref-notifications" name="notifications" data-custom<?= field_describedby($preference_errors, 'notifications') ?>>
                    <option value="1"<?= (int) ($preferences['notifications_enabled'] ?? 1) === 1 ? ' selected' : '' ?>>Activées</option>
                    <option value="0"<?= (int) ($preferences['notifications_enabled'] ?? 1) === 0 ? ' selected' : '' ?>>Désactivées</option>
                </select>
                <?= field_error($preference_errors, 'notifications') ?>
            </div>
        </div>
        <div class="form-actions form-actions--start">
            <button type="submit" class="btn btn--secondary" data-loading-label="Enregistrement…">Enregistrer les préférences</button>
        </div>
    </form>
</section>

<?php if (is_admin()): ?>
    <section class="panel panel--compact section-block">
        <div class="panel__head">
            <div>
                <h2>Administration</h2>
                <p>Gérez les comptes de l’équipe et leurs droits d’accès.</p>
            </div>
            <a class="btn btn--secondary btn--sm" href="/admin/users"><?= icon('users', 17) ?> Gérer les comptes</a>
        </div>
    </section>
<?php endif; ?>
