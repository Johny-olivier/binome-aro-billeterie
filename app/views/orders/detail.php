<?php
$status = $commande['status'];
$steps = ['draft' => 'Brouillon', 'validated' => 'Validée', 'delivered' => 'Livrée'];
$order = ['draft' => 0, 'validated' => 1, 'delivered' => 2];
$currentStep = $status === 'cancelled' ? -1 : ($order[$status] ?? 0);
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Commande #<?= (int) $commande['id'] ?> · <?= e(date_fr($commande['created_at'], true)) ?></p>
        <h1><?= e($commande['customer_name']) ?></h1>
        <p class="page-subtitle">
            <?= order_status_badge($status) ?>
            <span class="muted">Prise par <?= e($commande['user_name']) ?></span>
        </p>
    </div>
    <div class="page-head__actions">
        <?php if ($peut_modifier): ?>
            <a class="btn btn--secondary" href="/admin/orders/<?= (int) $commande['id'] ?>/edit">Modifier</a>
        <?php endif; ?>
        <?php if (is_manager() && $status === 'draft'): ?>
            <form method="POST" action="/admin/orders/<?= (int) $commande['id'] ?>/status" data-loading>
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="validated">
                <button type="submit" class="btn btn--primary" data-loading-label="Validation…">Valider la commande</button>
            </form>
        <?php elseif (is_manager() && $status === 'validated'): ?>
            <form method="POST" action="/admin/orders/<?= (int) $commande['id'] ?>/status" data-loading>
                <?= csrf_field() ?>
                <input type="hidden" name="status" value="delivered">
                <button type="submit" class="btn btn--primary" data-loading-label="Livraison…">Marquer comme livrée</button>
            </form>
        <?php endif; ?>
        <?php if (is_manager() && in_array($status, ['draft', 'validated'], true)): ?>
            <a class="btn btn--danger-ghost" href="/admin/orders/<?= (int) $commande['id'] ?>/cancel">Annuler</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($status === 'cancelled'): ?>
    <div class="banner banner--danger" role="status">
        <?= icon('alert-triangle', 20) ?>
        <div>
            <strong>Cette commande est annulée.</strong>
            <span>Elle reste consultable dans l’historique mais ne peut plus évoluer.</span>
        </div>
    </div>
<?php else: ?>
    <ol class="order-steps" aria-label="Progression de la commande">
        <?php $index = 0; foreach ($steps as $key => $label): ?>
            <li class="order-steps__item<?= $index < $currentStep ? ' is-done' : '' ?><?= $index === $currentStep ? ' is-current' : '' ?>"
                <?= $index === $currentStep ? 'aria-current="step"' : '' ?>>
                <span class="order-steps__dot"><?= $index < $currentStep ? icon('check', 14) : $index + 1 ?></span>
                <span class="order-steps__label"><?= e($label) ?></span>
            </li>
        <?php $index++; endforeach; ?>
    </ol>
<?php endif; ?>

<div class="detail-grid">
    <section class="panel panel--compact">
        <div class="panel__head">
            <h2>Client</h2>
        </div>
        <dl class="info-list">
            <div>
                <dt><?= icon('user', 17) ?> Nom</dt>
                <dd>
                    <?php if (empty($commande['customer_deleted_at'])): ?>
                        <a href="/admin/customers/<?= (int) $commande['customer_id'] ?>"><?= e($commande['customer_name']) ?></a>
                    <?php else: ?>
                        <?= e($commande['customer_name']) ?> <span class="badge badge--neutral">Corbeille</span>
                    <?php endif; ?>
                </dd>
            </div>
            <div>
                <dt><?= icon('phone', 17) ?> Téléphone</dt>
                <dd><?= $commande['customer_phone'] ? e($commande['customer_phone']) : '<span class="muted">Non renseigné</span>' ?></dd>
            </div>
            <div>
                <dt><?= icon('mail', 17) ?> E-mail</dt>
                <dd><?= $commande['customer_email'] ? e($commande['customer_email']) : '<span class="muted">Non renseigné</span>' ?></dd>
            </div>
        </dl>
    </section>

    <section class="panel panel--compact">
        <div class="panel__head">
            <h2>Suivi</h2>
        </div>
        <dl class="stat-list">
            <div>
                <dt>Statut</dt>
                <dd><?= order_status_badge($status) ?></dd>
            </div>
            <div>
                <dt>Prise de commande</dt>
                <dd><?= e(date_fr($commande['created_at'], true)) ?></dd>
            </div>
            <div>
                <dt>Dernière mise à jour</dt>
                <dd><?= e(date_fr($commande['updated_at'], true)) ?></dd>
            </div>
            <div>
                <dt>Serveur</dt>
                <dd><?= e($commande['user_name']) ?></dd>
            </div>
        </dl>
    </section>
</div>

<section class="section-block">
    <div class="section-head">
        <div>
            <h2>Détail des lignes</h2>
            <p><?= count($lignes) ?> ligne(s) de commande.</p>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th scope="col">Produit</th>
                <th scope="col">Catégorie</th>
                <th scope="col" class="text-right">Quantité</th>
                <th scope="col" class="text-right">Prix unitaire</th>
                <th scope="col" class="text-right">Sous-total</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <td><strong><?= e($ligne['product_name']) ?></strong></td>
                    <td><span class="badge badge--neutral"><?= e($ligne['category_name']) ?></span></td>
                    <td class="text-right tabular"><?= (int) $ligne['quantity'] ?></td>
                    <td class="text-right tabular"><?= e(money($ligne['unit_price'])) ?></td>
                    <td class="text-right tabular"><strong><?= e(money((float) $ligne['unit_price'] * (int) $ligne['quantity'])) ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
            <tr>
                <th scope="row" colspan="4" class="text-right">Total de la commande</th>
                <td class="text-right tabular total-cell"><?= e(money($commande['total'])) ?></td>
            </tr>
            </tfoot>
        </table>
    </div>
</section>


<section class="section-block">
    <div class="section-head">
        <div>
            <h2>Historique des statuts</h2>
            <p>Chaque changement est enregistré avec la date et l’utilisateur.</p>
        </div>
    </div>
    <?php if (empty($historique)): ?>
        <div class="empty-state empty-state--bordered">
            <?= icon('clock', 34) ?>
            <h3>Aucun historique</h3>
            <p>Aucun changement de statut n’a encore été enregistré.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead><tr><th scope="col">Date</th><th scope="col">Ancien statut</th><th scope="col">Nouveau statut</th><th scope="col">Par</th></tr></thead>
                <tbody>
                <?php foreach ($historique as $entry): ?>
                    <tr>
                        <td><?= e(date_fr($entry['created_at'], true)) ?></td>
                        <td><?= $entry['old_status'] ? order_status_badge($entry['old_status']) : '<span class="muted">Création</span>' ?></td>
                        <td><?= order_status_badge($entry['new_status']) ?></td>
                        <td><?= e($entry['changed_by_name'] ?? 'Système') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
