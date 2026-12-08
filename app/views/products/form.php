<?php
$isEdit = $produit !== null;
$action = $isEdit ? '/admin/products/' . (int) $produit['id'] : '/admin/products';
$cancel = $isEdit ? '/admin/products/' . (int) $produit['id'] : '/admin/products';
?>
<div class="page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Modification' : 'Nouveau plat ou boisson' ?></p>
        <h1><?= $isEdit ? 'Modifier le produit' : 'Nouveau produit' ?></h1>
        <p class="page-subtitle">Renseignez le prix et le stock disponibles sur la carte.</p>
    </div>
</div>

<div class="form-card">
    <form method="POST" action="<?= e($action) ?>" data-loading>
        <?= csrf_field() ?>

        <div class="field">
            <label class="field__label" for="name">Nom du produit <span class="required" aria-hidden="true">*</span></label>
            <input class="field__input<?= field_class($errors, 'name') ?>" type="text" id="name" name="name"
                   value="<?= old_value($values, 'name') ?>" required maxlength="120"
                   placeholder="Ex. Poulet rôti"<?= field_describedby($errors, 'name') ?>>
            <?= field_error($errors, 'name') ?>
        </div>

        <div class="field">
            <label class="field__label" for="category_id">Catégorie <span class="required" aria-hidden="true">*</span></label>
            <select class="field__select<?= field_class($errors, 'category_id') ?>" id="category_id" name="category_id"
                    required data-custom<?= field_describedby($errors, 'category_id') ?>>
                <option value="">Choisir une catégorie…</option>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id'] ?>"
                        <?= (string) $values['category_id'] === (string) $categorie['id'] ? ' selected' : '' ?>>
                        <?= e($categorie['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?= field_error($errors, 'category_id') ?>
        </div>

        <div class="field">
            <label class="field__label" for="description">Description</label>
            <textarea class="field__input field__textarea<?= field_class($errors, 'description') ?>" id="description"
                      name="description" rows="3" maxlength="500"
                      placeholder="Ingrédients, accompagnement, particularité…"<?= field_describedby($errors, 'description') ?>><?= old_value($values, 'description') ?></textarea>
            <p class="field__hint">500 caractères maximum.</p>
            <?= field_error($errors, 'description') ?>
        </div>

        <div class="field-grid">
            <div class="field">
                <label class="field__label" for="price">Prix unitaire <span class="required" aria-hidden="true">*</span></label>
                <div class="input-suffix">
                    <input class="field__input<?= field_class($errors, 'price') ?>" type="text" id="price" name="price"
                           value="<?= old_value($values, 'price') ?>" required inputmode="decimal"
                           placeholder="12,50"<?= field_describedby($errors, 'price') ?>>
                    <span class="input-suffix__unit"><?= e(currency()) ?></span>
                </div>
                <?= field_error($errors, 'price') ?>
            </div>
            <div class="field">
                <label class="field__label" for="stock">Stock disponible <span class="required" aria-hidden="true">*</span></label>
                <input class="field__input<?= field_class($errors, 'stock') ?>" type="number" id="stock" name="stock"
                       value="<?= old_value($values, 'stock') ?>" required min="0" max="99999" step="1"
                       inputmode="numeric"<?= field_describedby($errors, 'stock') ?>>
                <?= field_error($errors, 'stock') ?>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn--secondary" href="<?= e($cancel) ?>">Annuler</a>
            <button type="submit" class="btn btn--primary" data-loading-label="Enregistrement…">
                <?= $isEdit ? 'Enregistrer les modifications' : 'Ajouter à la carte' ?>
            </button>
        </div>
    </form>
</div>
