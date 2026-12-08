<?php
$isDeleted = !empty($produit['deleted_at']);
$canWrite = is_manager();
$stock = (int) $produit['stock'];
?>
<?php if ($isDeleted): ?>
    <div class="banner banner--warning" role="status">
        <?= icon('alert-triangle', 20) ?>
        <div>
            <strong>Ce produit est dans la corbeille.</strong>
            <span>Il n’apparaît plus dans la carte active ni dans le formulaire de commande.</span>
        </div>
        <div class="banner__actions">
            <form method="POST" action="/admin/products/<?= (int) $produit['id'] ?>/restore">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn--secondary btn--sm">Restaurer</button>
            </form>
            <?php if (is_admin()): ?>
                <a class="btn btn--danger btn--sm" href="/admin/products/<?= (int) $produit['id'] ?>/purge">Supprimer définitivement</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<div class="page-head">
    <div class="identity identity--hero">
        <span class="product-mark product-mark--lg" aria-hidden="true"><?= e(mb_substr($produit['name'], 0, 1)) ?></span>
        <div>
            <p class="eyebrow">Produit #<?= (int) $produit['id'] ?></p>
            <h1><?= e($produit['name']) ?></h1>
            <p class="page-subtitle">
                <span class="badge badge--neutral"><?= e($produit['category_name']) ?></span>
                <?php if ($stock === 0): ?>
                    <span class="badge badge--danger">Rupture de stock</span>
                <?php elseif ($stock <= 5): ?>
                    <span class="badge badge--warning">Stock faible</span>
                <?php else: ?>
                    <span class="badge badge--success">Disponible</span>
                <?php endif; ?>
            </p>
        </div>
    </div>
    <?php if (!$isDeleted && $canWrite): ?>
        <div class="page-head__actions">
            <a class="btn btn--secondary" href="/admin/products/<?= (int) $produit['id'] ?>/edit">Modifier</a>
            <a class="btn btn--danger-ghost" href="/admin/products/<?= (int) $produit['id'] ?>/delete">Retirer de la carte</a>
        </div>
    <?php endif; ?>
</div>

<div class="detail-grid detail-grid--three">
    <section class="panel panel--compact">
        <p class="eyebrow">Prix</p>
        <p class="stat-value tabular"><?= e(money($produit['price'])) ?></p>
        <p class="muted">Prix unitaire actuel</p>
    </section>
    <section class="panel panel--compact">
        <p class="eyebrow">Stock</p>
        <p class="stat-value tabular"><?= $stock ?></p>
        <p class="muted"><?= $stock === 0 ? 'Plus aucune portion disponible' : 'Portions disponibles' ?></p>
    </section>
    <section class="panel panel--compact">
        <p class="eyebrow">Catégorie</p>
        <p class="stat-value stat-value--text"><?= e($produit['category_name']) ?></p>
        <p class="muted">Ajouté le <?= e(date_fr($produit['created_at'])) ?></p>
    </section>
</div>

<section class="panel panel--compact">
    <div class="panel__head">
        <h2>Description</h2>
    </div>
    <?php if (!empty($produit['description'])): ?>
        <p class="prose"><?= nl2br(e($produit['description'])) ?></p>
    <?php else: ?>
        <p class="muted">Aucune description renseignée.</p>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-head">
        <div>
            <h2>Dernières commandes</h2>
            <p>Commandes récentes contenant ce produit.</p>
        </div>
    </div>

    <?php if ($commandes === []): ?>
        <div class="empty-state empty-state--bordered">
            <?= icon('receipt', 36) ?>
            <h3>Aucune commande</h3>
            <p>Ce produit n’a pas encore été commandé.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th scope="col">Commande</th>
                    <th scope="col">Client</th>
                    <th scope="col">Date</th>
                    <th scope="col" class="text-right">Quantité</th>
                    <th scope="col" class="text-right">Prix unitaire</th>
                    <th scope="col">Statut</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><a class="table-link" href="/admin/orders/<?= (int) $commande['id'] ?>">#<?= (int) $commande['id'] ?></a></td>
                        <td><?= e($commande['customer_name']) ?></td>
                        <td><?= e(date_fr($commande['created_at'], true)) ?></td>
                        <td class="text-right tabular"><?= (int) $commande['quantity'] ?></td>
                        <td class="text-right tabular"><?= e(money($commande['unit_price'])) ?></td>
                        <td><?= order_status_badge($commande['status']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
