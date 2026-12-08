<div class="page-head">
    <div>
        <p class="eyebrow">Administration</p>
        <h1>Nouveau compte</h1>
        <p class="page-subtitle">Créez un accès pour un membre de l’équipe et choisissez son rôle.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="/admin/users" data-loading>
        <?= csrf_field() ?>

        <div class="field">
            <label class="field__label" for="name">Nom complet <span class="required" aria-hidden="true">*</span></label>
            <input class="field__input<?= field_class($errors, 'name') ?>" type="text" id="name" name="name"
                   value="<?= old_value($values, 'name') ?>" required maxlength="80" autocomplete="off"
                   placeholder="Ex. Aina Rakoto"<?= field_describedby($errors, 'name') ?>>
            <?= field_error($errors, 'name') ?>
        </div>

        <div class="field">
            <label class="field__label" for="email">Adresse e-mail <span class="required" aria-hidden="true">*</span></label>
            <input class="field__input<?= field_class($errors, 'email') ?>" type="email" id="email" name="email"
                   value="<?= old_value($values, 'email') ?>" required maxlength="190" autocomplete="off"
                   placeholder="prenom@gargotte.fr"<?= field_describedby($errors, 'email') ?>>
            <?= field_error($errors, 'email') ?>
        </div>

        <div class="field">
            <label class="field__label" for="role">Rôle <span class="required" aria-hidden="true">*</span></label>
            <select class="field__select<?= field_class($errors, 'role') ?>" id="role" name="role" required
                    data-custom<?= field_describedby($errors, 'role') ?>>
                <?php foreach ($roles as $role): ?>
                    <option value="<?= e($role) ?>"<?= $values['role'] === $role ? ' selected' : '' ?>>
                        <?= e(role_label($role)) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <p class="field__hint">
                Utilisateur : commandes uniquement. Gestionnaire : gestion complète. Administrateur : comptes et suppressions définitives.
            </p>
            <?= field_error($errors, 'role') ?>
        </div>

        <div class="field">
            <label class="field__label" for="password">Mot de passe provisoire <span class="required" aria-hidden="true">*</span></label>
            <input class="field__input<?= field_class($errors, 'password') ?>" type="password" id="password" name="password"
                   required minlength="8" autocomplete="new-password"<?= field_describedby($errors, 'password') ?>>
            <p class="field__hint">8 caractères minimum. Le membre pourra le changer depuis son profil.</p>
            <?= field_error($errors, 'password') ?>
        </div>

        <div class="form-actions">
            <a class="btn btn--secondary" href="/admin/users">Annuler</a>
            <button type="submit" class="btn btn--primary" data-loading-label="Création…">Créer le compte</button>
        </div>
    </form>
</div>
