<?php
$isEdit = $editing !== null;
$action = $isEdit ? '/admin/categories/' . (int) $editing['id'] : '/admin/categories';
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Carte du restaurant</p>
        <h1>Catégories</h1>
        <p class="page-subtitle">Organisez la carte par familles de produits : entrées, plats, desserts, boissons.</p>
    </div>
    <a class="btn btn--secondary" href="/admin/products">Retour à la carte</a>
</div>

<div class="tabs" role="group" aria-label="Filtrer les catégories">
    <a href="/admin/categories" class="tabs__item<?= empty($trash) ? ' is-active' : '' ?>">Catégories actives</a>
    <a href="/admin/categories?corbeille=1" class="tabs__item<?= !empty($trash) ? ' is-active' : '' ?>">Corbeille</a>
</div>

<div class="split-layout">
    <section class="panel panel--compact">
        <div class="panel__head">
            <h2><?= $isEdit ? 'Modifier la catégorie' : 'Nouvelle catégorie' ?></h2>
        </div>

        <form method="POST" action="<?= e($action) ?>" class="stack-form" data-loading>
            <?= csrf_field() ?>
            <div class="field">
                <label class="field__label" for="name">Nom de la catégorie <span class="required" aria-hidden="true">*</span></label>
                <input class="field__input<?= field_class($errors, 'name') ?>" type="text" id="name" name="name"
                       value="<?= old_value($values, 'name') ?>" required maxlength="60"
                       placeholder="Ex. Entrées"<?= field_describedby($errors, 'name') ?>>
                <?= field_error($errors, 'name') ?>
            </div>

            <div class="form-actions form-actions--start">
                <?php if ($isEdit): ?>
                    <a class="btn btn--secondary" href="/admin/categories">Annuler</a>
                <?php endif; ?>
                <button type="submit" class="btn btn--primary" data-loading-label="Enregistrement…">
                    <?= $isEdit ? 'Enregistrer' : 'Créer la catégorie' ?>
                </button>
            </div>
        </form>
    </section>

    <section class="section-block section-block--flush">
        <div class="section-head">
            <div>
                <h2><?= !empty($trash) ? 'Catégories supprimées' : 'Catégories existantes' ?></h2>
                <p><?= count($categories) ?> catégorie(s) <?= !empty($trash) ? 'dans la corbeille' : 'active(s)' ?>.</p>
            </div>
        </div>

        <?php if ($categories === []): ?>
            <div class="empty-state empty-state--bordered">
                <?= icon('tag', 38) ?>
                <h3><?= !empty($trash) ? 'Corbeille vide' : 'Aucune catégorie' ?></h3>
                <p><?= !empty($trash) ? 'Les catégories supprimées apparaîtront ici avant restauration ou suppression définitive.' : 'Créez une première catégorie pour classer les produits de la carte.' ?></p>
            </div>
        <?php else: ?>
            <div class="table-wrap">
                <table>
                    <thead>
                    <tr>
                        <th scope="col">Catégorie</th>
                        <th scope="col" class="text-right">Produits</th>
                        <th scope="col" class="text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($categories as $categorie): ?>
                        <tr<?= $isEdit && (int) $editing['id'] === (int) $categorie['id'] ? ' class="is-selected"' : '' ?>>
                            <td>
                                <span class="badge badge--neutral"><?= e($categorie['name']) ?></span>
                            </td>
                            <td class="text-right tabular"><?= (int) $categorie['product_count'] ?></td>
                            <td>
                                <div class="row-actions">
                                    <?php if (!empty($trash)): ?>
                                        <form method="POST" action="/admin/categories/<?= (int) $categorie['id'] ?>/restore" data-loading>
                                            <?= csrf_field() ?>
                                            <button type="submit" class="icon-button" title="Restaurer" aria-label="Restaurer <?= e($categorie['name']) ?>"><?= icon('restore', 18) ?></button>
                                        </form>
                                        <?php if (is_admin()): ?>
                                            <a class="icon-button icon-button--danger" href="/admin/categories/<?= (int) $categorie['id'] ?>/purge"
                                               title="Supprimer définitivement" aria-label="Supprimer définitivement <?= e($categorie['name']) ?>"><?= icon('trash', 18) ?></a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <a class="icon-button" href="/admin/categories/<?= (int) $categorie['id'] ?>/edit"
                                           title="Modifier" aria-label="Modifier <?= e($categorie['name']) ?>"><?= icon('pencil', 18) ?></a>
                                        <a class="icon-button icon-button--danger" href="/admin/categories/<?= (int) $categorie['id'] ?>/delete"
                                           title="Supprimer" aria-label="Supprimer <?= e($categorie['name']) ?>"><?= icon('trash', 18) ?></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
