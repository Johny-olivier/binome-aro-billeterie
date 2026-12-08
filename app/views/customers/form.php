<?php
$isEdit = $client !== null;
$action = $isEdit ? '/admin/customers/' . (int) $client['id'] : '/admin/customers';
$cancel = $isEdit ? '/admin/customers/' . (int) $client['id'] : '/admin/customers';
?>
<div class="page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Modification' : 'Nouvelle fiche' ?></p>
        <h1><?= $isEdit ? 'Modifier le client' : 'Nouveau client' ?></h1>
        <p class="page-subtitle">Les champs marqués d’un astérisque sont obligatoires.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e($action) ?>" data-loading>
        <?= csrf_field() ?>

        <div class="field">
            <label class="field__label" for="name">Nom complet <span class="required" aria-hidden="true">*</span></label>
            <input class="field__input<?= field_class($errors, 'name') ?>" type="text" id="name" name="name"
                   value="<?= old_value($values, 'name') ?>" required maxlength="100" autocomplete="name"
                   placeholder="Ex. Jean Dupont"<?= field_describedby($errors, 'name') ?>>
            <?= field_error($errors, 'name') ?>
        </div>

        <div class="field-grid">
            <div class="field">
                <label class="field__label" for="phone">Téléphone</label>
                <input class="field__input<?= field_class($errors, 'phone') ?>" type="tel" id="phone" name="phone"
                       value="<?= old_value($values, 'phone') ?>" maxlength="30" autocomplete="tel"
                       placeholder="034 12 345 67"<?= field_describedby($errors, 'phone') ?>>
                <?= field_error($errors, 'phone') ?>
            </div>
            <div class="field">
                <label class="field__label" for="email">Adresse e-mail</label>
                <input class="field__input<?= field_class($errors, 'email') ?>" type="email" id="email" name="email"
                       value="<?= old_value($values, 'email') ?>" maxlength="190" autocomplete="email"
                       placeholder="client@exemple.mg"<?= field_describedby($errors, 'email') ?>>
                <?= field_error($errors, 'email') ?>
            </div>
        </div>

        <p class="form-hint"><?= icon('info', 15) ?> Le téléphone et l’e-mail restent facultatifs, mais facilitent le contact.</p>

        <div class="form-actions">
            <a class="btn btn--secondary" href="<?= e($cancel) ?>">Annuler</a>
            <button type="submit" class="btn btn--primary" data-loading-label="Enregistrement…">
                <?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?>
            </button>
        </div>
    </form>
</div>
