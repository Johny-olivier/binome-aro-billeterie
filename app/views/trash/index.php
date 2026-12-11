<div class="page-head">
    <div>
        <p class="eyebrow">Suppression logique</p>
        <h1>Corbeille</h1>
        <p class="page-subtitle">Les éléments supprimés restent ici. Vous pouvez les restaurer, ou les supprimer définitivement si vous êtes administrateur.</p>
    </div>
</div>

<?php if ($clients === [] && $categories === [] && $produits === []): ?>
    <div class="empty-state empty-state--bordered">
        <?= icon('trash', 38) ?>
        <h2>Corbeille vide</h2>
        <p>Aucun élément supprimé pour le moment.</p>
    </div>
<?php endif; ?>

<?php if ($clients !== []): ?>
<section class="section-block">
    <div class="section-head"><div><h2>Clients</h2><p><?= count($clients) ?> client(s) dans la corbeille.</p></div></div>
    <div class="table-wrap"><table>
        <thead><tr><th scope="col">Client</th><th scope="col">Supprimé le</th><th scope="col" class="text-right">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($clients as $item): ?>
            <tr>
                <td><strong><?= e($item['name']) ?></strong><br><small class="muted"><?= e($item['phone'] ?: '—') ?> · <?= e($item['email'] ?: '—') ?></small></td>
                <td><?= e(date_fr($item['deleted_at'], true)) ?></td>
                <td><div class="row-actions">
                    <form method="POST" action="/admin/customers/<?= (int) $item['id'] ?>/restore" data-loading><?= csrf_field() ?><button type="submit" class="icon-button" title="Restaurer" aria-label="Restaurer <?= e($item['name']) ?>"><?= icon('restore', 18) ?></button></form>
                    <?php if (is_admin()): ?><a class="icon-button icon-button--danger" href="/admin/customers/<?= (int) $item['id'] ?>/purge" title="Supprimer définitivement" aria-label="Supprimer définitivement <?= e($item['name']) ?>"><?= icon('trash', 18) ?></a><?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php endif; ?>

<?php if ($categories !== []): ?>
<section class="section-block">
    <div class="section-head"><div><h2>Catégories</h2><p><?= count($categories) ?> catégorie(s) dans la corbeille.</p></div></div>
    <div class="table-wrap"><table>
        <thead><tr><th scope="col">Catégorie</th><th scope="col">Supprimée le</th><th scope="col" class="text-right">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($categories as $item): ?>
            <tr>
                <td><strong><?= e($item['name']) ?></strong></td>
                <td><?= e(date_fr($item['deleted_at'], true)) ?></td>
                <td><div class="row-actions">
                    <form method="POST" action="/admin/categories/<?= (int) $item['id'] ?>/restore" data-loading><?= csrf_field() ?><button type="submit" class="icon-button" title="Restaurer" aria-label="Restaurer <?= e($item['name']) ?>"><?= icon('restore', 18) ?></button></form>
                    <?php if (is_admin()): ?><a class="icon-button icon-button--danger" href="/admin/categories/<?= (int) $item['id'] ?>/purge" title="Supprimer définitivement" aria-label="Supprimer définitivement <?= e($item['name']) ?>"><?= icon('trash', 18) ?></a><?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php endif; ?>

<?php if ($produits !== []): ?>
<section class="section-block">
    <div class="section-head"><div><h2>Produits</h2><p><?= count($produits) ?> produit(s) dans la corbeille.</p></div></div>
    <div class="table-wrap"><table>
        <thead><tr><th scope="col">Produit</th><th scope="col">Catégorie</th><th scope="col">Supprimé le</th><th scope="col" class="text-right">Actions</th></tr></thead>
        <tbody>
        <?php foreach ($produits as $item): ?>
            <tr>
                <td><strong><?= e($item['name']) ?></strong></td>
                <td><span class="badge badge--neutral"><?= e($item['category_name']) ?></span></td>
                <td><?= e(date_fr($item['deleted_at'], true)) ?></td>
                <td><div class="row-actions">
                    <form method="POST" action="/admin/products/<?= (int) $item['id'] ?>/restore" data-loading><?= csrf_field() ?><button type="submit" class="icon-button" title="Restaurer" aria-label="Restaurer <?= e($item['name']) ?>"><?= icon('restore', 18) ?></button></form>
                    <?php if (is_admin()): ?><a class="icon-button icon-button--danger" href="/admin/products/<?= (int) $item['id'] ?>/purge" title="Supprimer définitivement" aria-label="Supprimer définitivement <?= e($item['name']) ?>"><?= icon('trash', 18) ?></a><?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php endif; ?>

<p class="muted">Restaurer un client ne touche pas à ses commandes : elles n’ont jamais été supprimées. Restaurer un produit ne le rend visible que si sa catégorie est active.</p>
