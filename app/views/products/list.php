<?php
$hasFilters = $search !== '' || $category_id > 0;
$canWrite = is_manager();
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Carte du restaurant</p>
        <h1>La carte</h1>
        <p class="page-subtitle"><?= $trash ? 'Produits retirés de la carte.' : 'Prix, stocks et catégories des plats et boissons.' ?></p>
    </div>
    <?php if ($canWrite && !$trash): ?>
        <div class="page-head__actions">
            <a class="btn btn--secondary" href="/admin/categories">Catégories</a>
            <a class="btn btn--primary" href="/admin/products/create"><?= icon('plus', 18) ?> Nouveau produit</a>
        </div>
    <?php endif; ?>
</div>

<?php if ($canWrite): ?>
    <div class="tabs" role="group" aria-label="Filtrer les produits">
        <a class="tabs__item<?= !$trash ? ' is-active' : '' ?>" href="<?= e(query_url(['corbeille' => null, 'page' => 1])) ?>">Carte active</a>
        <a class="tabs__item<?= $trash ? ' is-active' : '' ?>" href="<?= e(query_url(['corbeille' => 1, 'page' => 1])) ?>">Corbeille</a>
    </div>
<?php endif; ?>

<?php if (!empty($low_stock)): ?>
    <div class="banner banner--warning" role="status"><?= icon('alert-triangle', 20) ?><div><strong>Stock bas uniquement.</strong><span>Produits dont le stock est de 5 ou moins.</span></div><div class="banner__actions"><a class="btn btn--secondary btn--sm" href="<?= e(query_url(['stock_bas' => null, 'page' => 1])) ?>">Tout voir</a></div></div>
<?php endif; ?>

<form class="toolbar toolbar--wrap" method="GET" action="/admin/products" role="search">
    <?php if ($trash): ?><input type="hidden" name="corbeille" value="1"><?php endif; ?>
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="direction" value="<?= e($direction) ?>">
    <div class="search-field">
        <?= icon('search', 18) ?>
        <label class="sr-only" for="recherche-produits">Rechercher un produit</label>
        <input type="search" id="recherche-produits" name="search" value="<?= e($search) ?>"
               placeholder="Nom, description ou catégorie…" data-search-debounce autocomplete="off">
    </div>
    <div class="select-field">
        <label class="sr-only" for="filtre-categorie">Catégorie</label>
        <select id="filtre-categorie" name="categorie" data-custom>
            <option value="0">Toutes les catégories</option>
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= (int) $categorie['id'] ?>"<?= $category_id === (int) $categorie['id'] ? ' selected' : '' ?>>
                    <?= e($categorie['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn--secondary">Filtrer</button>
    <?php if ($hasFilters): ?>
        <a class="btn btn--ghost" href="<?= e(query_url(['search' => null, 'categorie' => null, 'page' => 1])) ?>">Réinitialiser</a>
    <?php endif; ?>
</form>

<?php if ($produits === []): ?>
    <div class="empty-state empty-state--bordered">
        <?= icon($trash ? 'trash' : 'book', 38) ?>
        <?php if ($hasFilters): ?>
            <h2>Aucun résultat</h2>
            <p>Aucun produit ne correspond à ces critères.</p>
            <a class="btn btn--secondary btn--sm" href="<?= e(query_url(['search' => null, 'categorie' => null, 'page' => 1])) ?>">Effacer les filtres</a>
        <?php elseif ($trash): ?>
            <h2>La corbeille est vide</h2>
            <p>Les produits retirés de la carte apparaîtront ici.</p>
            <a class="btn btn--secondary btn--sm" href="/admin/products">Voir la carte active</a>
        <?php else: ?>
            <h2>La carte est vide</h2>
            <p>Ajoutez un premier produit pour pouvoir prendre des commandes.</p>
            <?php if ($canWrite): ?>
                <a class="btn btn--primary btn--sm" href="/admin/products/create">Ajouter un produit</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th scope="col"<?= sort_aria('name', $sort, $direction) ?>><?= sort_link('name', 'Produit', $sort, $direction) ?></th>
                <th scope="col"<?= sort_aria('category', $sort, $direction) ?>><?= sort_link('category', 'Catégorie', $sort, $direction) ?></th>
                <th scope="col"<?= sort_aria('price', $sort, $direction) ?>><?= sort_link('price', 'Prix', $sort, $direction) ?></th>
                <th scope="col"<?= sort_aria('stock', $sort, $direction) ?>><?= sort_link('stock', 'Stock', $sort, $direction) ?></th>
                <th scope="col" class="text-right">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td>
                        <a class="identity" href="/admin/products/<?= (int) $produit['id'] ?>">
                            <span class="product-mark" aria-hidden="true"><?= e(mb_substr($produit['name'], 0, 1)) ?></span>
                            <span class="identity__text">
                                <strong><?= e($produit['name']) ?></strong>
                                <small>Produit #<?= (int) $produit['id'] ?></small>
                            </span>
                        </a>
                    </td>
                    <td><span class="badge badge--neutral"><?= e($produit['category_name']) ?></span></td>
                    <td class="tabular"><?= e(money($produit['price'])) ?></td>
                    <td>
                        <?php if ((int) $produit['stock'] === 0): ?>
                            <span class="badge badge--danger">Rupture</span>
                        <?php elseif ((int) $produit['stock'] <= 5): ?>
                            <span class="badge badge--warning"><?= (int) $produit['stock'] ?> restant(s)</span>
                        <?php else: ?>
                            <span class="tabular"><?= (int) $produit['stock'] ?></span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="row-actions">
                            <a class="icon-button" href="/admin/products/<?= (int) $produit['id'] ?>" title="Voir le produit" aria-label="Voir <?= e($produit['name']) ?>"><?= icon('eye', 18) ?></a>
                            <?php if (!$trash): ?>
                                <?php if ($canWrite): ?>
                                    <a class="icon-button" href="/admin/products/<?= (int) $produit['id'] ?>/edit" title="Modifier" aria-label="Modifier <?= e($produit['name']) ?>"><?= icon('pencil', 18) ?></a>
                                    <a class="icon-button icon-button--danger" href="/admin/products/<?= (int) $produit['id'] ?>/delete" title="Retirer de la carte" aria-label="Retirer <?= e($produit['name']) ?>"><?= icon('trash', 18) ?></a>
                                <?php endif; ?>
                            <?php else: ?>
                                <form method="POST" action="/admin/products/<?= (int) $produit['id'] ?>/restore" class="inline-form">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="icon-button" title="Restaurer" aria-label="Restaurer <?= e($produit['name']) ?>"><?= icon('restore', 18) ?></button>
                                </form>
                                <?php if (is_admin()): ?>
                                    <a class="icon-button icon-button--danger" href="/admin/products/<?= (int) $produit['id'] ?>/purge" title="Supprimer définitivement" aria-label="Supprimer définitivement <?= e($produit['name']) ?>"><?= icon('trash', 18) ?></a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="list-footer">
        <p><?= (int) $pagination['from'] ?>–<?= (int) $pagination['to'] ?> sur <?= (int) $pagination['total'] ?> produit(s)</p>
        <?= pagination_links($pagination) ?>
    </div>
<?php endif; ?>
