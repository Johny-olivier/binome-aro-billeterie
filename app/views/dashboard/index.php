<div class="page-head">
    <div>
        <p class="eyebrow">Vue d’ensemble</p>
        <h1>Tableau de bord</h1>
        <p class="page-subtitle">Activité du <?= e(date_fr($from)) ?> au <?= e(date_fr($to)) ?>.</p>
    </div>
    <a class="btn btn--primary" href="/admin/orders/create"><?= icon('plus', 18) ?> Nouvelle commande</a>
</div>

<div class="period-switch" role="group" aria-label="Choisir la période">
    <?php foreach ($periods as $key => $label): ?>
        <a class="period-switch__item<?= $period === $key ? ' is-active' : '' ?>"
           href="<?= e(query_url(['periode' => $key])) ?>"<?= $period === $key ? ' aria-current="true"' : '' ?>>
            <?= e($label) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="kpi-grid">
    <article class="kpi kpi--brand">
        <span class="kpi__icon"><?= icon('euro', 21) ?></span>
        <p class="kpi__label">Chiffre d’affaires</p>
        <p class="kpi__value"><?= e(money($summary['revenue'])) ?></p>
        <p class="kpi__hint">Commandes validées et livrées</p>
    </article>
    <article class="kpi kpi--blue">
        <span class="kpi__icon"><?= icon('receipt', 21) ?></span>
        <p class="kpi__label">Commandes</p>
        <p class="kpi__value"><?= (int) $summary['orders_count'] ?></p>
        <p class="kpi__hint"><?= (int) $summary['delivered_count'] ?> livrée(s) sur la période</p>
    </article>
    <article class="kpi kpi--amber">
        <span class="kpi__icon"><?= icon('clock', 21) ?></span>
        <p class="kpi__label">En attente</p>
        <p class="kpi__value"><?= (int) $pending_count ?></p>
        <p class="kpi__hint">Brouillons et commandes à préparer</p>
    </article>
    <article class="kpi kpi--green">
        <span class="kpi__icon"><?= icon('chart-line', 21) ?></span>
        <p class="kpi__label">Panier moyen</p>
        <p class="kpi__value"><?= e(money($summary['average_ticket'])) ?></p>
        <p class="kpi__hint">Sur <?= (int) $summary['paid_orders'] ?> commande(s) facturée(s)</p>
    </article>
</div>

<section class="today-strip" aria-label="Résumé du jour">
    <div class="today-strip__intro">
        <?= icon('calendar', 20) ?>
        <div>
            <strong>Aujourd’hui</strong>
            <span><?= e(date_fr($to)) ?></span>
        </div>
    </div>
    <dl class="today-strip__stats">
        <div><dt>Commandes</dt><dd><?= (int) $today_summary['orders_count'] ?></dd></div>
        <div><dt>Chiffre d’affaires</dt><dd><?= e(money($today_summary['revenue'])) ?></dd></div>
        <div><dt>Livrées</dt><dd><?= (int) $today_summary['delivered_count'] ?></dd></div>
    </dl>
</section>


<?php if (!empty($notifications_enabled)): ?>
<section class="section-block" aria-label="Alertes">
    <div class="section-head"><div><h2>Alertes</h2><p>Stock bas (5 ou moins) et commandes validées depuis plus de 2 heures.</p></div></div>
    <?php if ($stock_bas === [] && $commandes_retard === []): ?>
        <div class="banner banner--success" role="status"><?= icon('check-circle', 20) ?><div><strong>Aucune alerte.</strong><span>Les stocks sont suffisants et aucune commande validée n’est en retard.</span></div></div>
    <?php else: ?>
        <div class="alert-list">
            <?php foreach ($stock_bas as $produit): ?>
                <div class="banner banner--warning" role="status"><?= icon('alert-triangle', 20) ?><div><strong>Stock bas : <?= e($produit['name']) ?></strong><span><?= (int) $produit['stock'] ?> restant(s) · <?= e($produit['category_name']) ?></span></div><div class="banner__actions"><a class="btn btn--secondary btn--sm" href="/admin/products?stock_bas=1&sort=stock&direction=asc">Voir les produits</a></div></div>
            <?php endforeach; ?>
            <?php foreach ($commandes_retard as $retard): ?>
                <div class="banner banner--danger" role="status"><?= icon('clock', 20) ?><div><strong>Commande en retard #<?= (int) $retard['id'] ?></strong><span><?= e($retard['customer_name']) ?> · validée le <?= e(date_fr($retard['created_at'], true)) ?></span></div><div class="banner__actions"><a class="btn btn--secondary btn--sm" href="/admin/orders?retard=1&statut=validated">Voir les commandes</a></div></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php else: ?>
<p class="muted">Alertes désactivées dans vos préférences.</p>
<?php endif; ?>

<section class="panel">
    <div class="panel__head">
        <div>
            <h2>Évolution du chiffre d’affaires</h2>
            <p>Montants des commandes validées et livrées, jour par jour.</p>
        </div>
        <span class="badge badge--neutral"><?= e($period_label) ?></span>
    </div>

    <?php if ($max_revenue <= 0): ?>
        <div class="empty-state">
            <?= icon('chart-bar', 38) ?>
            <h3>Aucune vente sur cette période</h3>
            <p>Les prochaines commandes validées alimenteront ce graphique.</p>
            <a class="btn btn--secondary btn--sm" href="/admin/orders/create">Créer une commande</a>
        </div>
    <?php else: ?>
        <div class="chart-scroll">
            <div class="chart" role="list" aria-label="Chiffre d’affaires par jour">
                <?php foreach ($chart as $index => $point):
                    $height = $max_revenue > 0 ? max(3, (int) round(($point['revenue'] / $max_revenue) * 100)) : 3;
                    $showLabel = count($chart) <= 10 || $index === 0 || $index === count($chart) - 1 || $index % 3 === 0;
                ?>
                    <div class="chart__col" role="listitem" aria-label="<?= e($point['label'] . ' : ' . money($point['revenue'])) ?>">
                        <span class="chart__value"><?= $point['revenue'] > 0 ? e(money($point['revenue'])) : '—' ?></span>
                        <span class="chart__track"><span class="chart__bar" style="height: <?= $height ?>%"></span></span>
                        <span class="chart__label"><?= $showLabel ? e($point['label']) : '' ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <table class="sr-only">
            <caption>Chiffre d’affaires par jour</caption>
            <thead><tr><th scope="col">Date</th><th scope="col">Montant</th><th scope="col">Commandes</th></tr></thead>
            <tbody>
            <?php foreach ($chart as $point): ?>
                <tr>
                    <td><?= e(date_fr($point['day'])) ?></td>
                    <td><?= e(money($point['revenue'])) ?></td>
                    <td><?= (int) $point['orders'] ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<section class="section-block">
    <div class="section-head">
        <div>
            <h2>Commandes à traiter</h2>
            <p>Les plus anciennes apparaissent en premier.</p>
        </div>
        <a class="link-arrow" href="/admin/orders">Toutes les commandes <?= icon('arrow-right', 15) ?></a>
    </div>

    <?php if ($pending_orders === []): ?>
        <div class="empty-state empty-state--bordered">
            <?= icon('check-circle', 36) ?>
            <h3>Aucune commande en attente</h3>
            <p>Tout est à jour. Créez une commande pour lancer le service.</p>
        </div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                <tr>
                    <th scope="col">Commande</th>
                    <th scope="col">Client</th>
                    <th scope="col">Date</th>
                    <th scope="col">Statut</th>
                    <th scope="col" class="text-right">Total</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($pending_orders as $order): ?>
                    <tr>
                        <td><a class="table-link" href="/admin/orders/<?= (int) $order['id'] ?>">#<?= (int) $order['id'] ?></a></td>
                        <td><?= e($order['customer_name']) ?></td>
                        <td><?= e(date_fr($order['created_at'], true)) ?></td>
                        <td><?= order_status_badge($order['status']) ?></td>
                        <td class="text-right tabular"><?= e(money($order['total'])) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
