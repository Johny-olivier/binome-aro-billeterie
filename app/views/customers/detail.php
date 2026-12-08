<?php
$isDeleted = !empty($client['deleted_at']);
$canDelete = is_manager();
?>
<?php if ($isDeleted): ?>
    <div class="banner banner--warning" role="status">
        <?= icon('alert-triangle', 20) ?>
        <div>
            <strong>Ce client est dans la corbeille.</strong>
            <span>Il n’apparaît plus dans la liste active. Les commandes existantes restent consultables par les gestionnaires.</span>
        </div>
        <div class="banner__actions">
            <form method="POST" action="/admin/customers/<?= (int) $client['id'] ?>/restore">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn--secondary btn--sm">Restaurer</button>
            </form>
            <?php if (is_admin()): ?>
                <a class="btn btn--danger btn--sm" href="/admin/customers/<?= (int) $client['id'] ?>/purge">Supprimer définitivement</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>

<div class="page-head">
    <div class="identity identity--hero">
        <span class="avatar avatar--lg" aria-hidden="true"><?= e(initials($client['name'])) ?></span>
        <div>
            <p class="eyebrow">Fiche client #<?= (int) $client['id'] ?></p>
            <h1><?= e($client['name']) ?></h1>
            <p class="page-subtitle">Client depuis le <?= e(date_fr($client['created_at'])) ?>.</p>
        </div>
    </div>
    <?php if (!$isDeleted): ?>
        <div class="page-head__actions">
            <a class="btn btn--secondary" href="/admin/customers/<?= (int) $client['id'] ?>/edit">Modifier</a>
            <?php if ($canDelete): ?>
                <a class="btn btn--danger-ghost" href="/admin/customers/<?= (int) $client['id'] ?>/delete">Supprimer</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<div class="detail-grid">
    <section class="panel panel--compact">
        <div class="panel__head">
            <h2>Coordonnées</h2>
        </div>
        <dl class="info-list">
            <div>
                <dt><?= icon('phone', 17) ?> Téléphone</dt>
                <dd>
                    <?php if (!empty($client['phone'])): ?>
                        <a href="tel:<?= e(preg_replace('/\s+/', '', $client['phone'])) ?>"><?= e($client['phone']) ?></a>
                    <?php else: ?>
                        <span class="muted">Non renseigné</span>
                    <?php endif; ?>
                </dd>
            </div>
            <div>
                <dt><?= icon('mail', 17) ?> E-mail</dt>
                <dd>
                    <?php if (!empty($client['email'])): ?>
                        <a href="mailto:<?= e($client['email']) ?>"><?= e($client['email']) ?></a>
                    <?php else: ?>
                        <span class="muted">Non renseigné</span>
                    <?php endif; ?>
                </dd>
            </div>
            <div>
                <dt><?= icon('calendar', 17) ?> Dernière mise à jour</dt>
                <dd><?= e(date_fr($client['updated_at'], true)) ?></dd>
            </div>
        </dl>
    </section>

    <section class="panel panel--compact">
        <div class="panel__head">
            <h2>Activité</h2>
        </div>
        <dl class="stat-list">
            <div>
                <dt>Commandes</dt>
                <dd><?= (int) $stats['orders_count'] ?></dd>
            </div>
            <div>
                <dt>Chiffre d’affaires</dt>
                <dd><?= e(money($stats['revenue'])) ?></dd>
            </div>
            <div>
                <dt>Dernière commande</dt>
                <dd class="stat-list__date"><?= e($stats['last_order_at'] ? date_fr($stats['last_order_at'], true) : 'Aucune') ?></dd>
            </div>
        </dl>
        <a class="btn btn--primary btn--block" href="/admin/orders/create?client=<?= (int) $client['id'] ?>"><?= icon('plus', 17) ?> Prendre une commande</a>
    </section>
</div>

<section class="section-block">
    <div class="section-head">
        <div>
            <h2>Historique des commandes</h2>
            <p><?= is_manager() ? 'Toutes les commandes de ce client.' : 'Vos commandes pour ce client.' ?></p>
        </div>
        <a class="link-arrow" href="/admin/orders?client=<?= (int) $client['id'] ?>">Voir dans la liste <?= icon('arrow-right', 15) ?></a>
    </div>

    <?php if ($commandes === []): ?>
        <div class="empty-state empty-state--bordered">
            <?= icon('receipt', 36) ?>
            <h3>Aucune commande</h3>
            <p>Ce client n’a pas encore de commande enregistrée.</p>
            <a class="btn btn--secondary btn--sm" href="/admin/orders/create?client=<?= (int) $client['id'] ?>">Créer une commande</a>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th scope="col">Commande</th>
                    <th scope="col">Date</th>
                    <th scope="col">Lignes</th>
                    <th scope="col">Statut</th>
                    <th scope="col" class="text-right">Total</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><a class="table-link" href="/admin/orders/<?= (int) $commande['id'] ?>">#<?= (int) $commande['id'] ?></a></td>
                        <td><?= e(date_fr($commande['created_at'], true)) ?></td>
                        <td><?= (int) $commande['line_count'] ?> ligne(s)</td>
                        <td><?= order_status_badge($commande['status']) ?></td>
                        <td class="text-right tabular"><?= e(money($commande['total'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
