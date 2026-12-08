<?php
$hasFilters = $filters['search'] !== '' || $filters['status'] !== '' || $filters['customer_id'] > 0
    || $filters['date_from'] !== '' || $filters['date_to'] !== '';
$statuses = [
    '' => 'Tous les statuts',
    'draft' => 'Brouillon',
    'validated' => 'Validée',
    'delivered' => 'Livrée',
    'cancelled' => 'Annulée',
];
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Service</p>
        <h1>Commandes</h1>
        <p class="page-subtitle">
            <?= $only_mine ? 'Vos commandes, de la prise d’ordre à la livraison.' : 'Suivez et faites avancer toutes les commandes du restaurant.' ?>
        </p>
    </div>
    <a class="btn btn--primary" href="/admin/orders/create"><?= icon('plus', 18) ?> Nouvelle commande</a>
</div>

<div class="kpi-strip">
    <div class="kpi-strip__item">
        <span class="kpi-strip__label">Commandes filtrées</span>
        <span class="kpi-strip__value"><?= (int) $pagination['total'] ?></span>
    </div>
    <div class="kpi-strip__item">
        <span class="kpi-strip__label">Montant total</span>
        <span class="kpi-strip__value tabular"><?= e(money($totaux['total'])) ?></span>
    </div>
    <div class="kpi-strip__item">
        <span class="kpi-strip__label">Chiffre d’affaires</span>
        <span class="kpi-strip__value tabular"><?= e(money($totaux['revenue'])) ?></span>
        <span class="kpi-strip__hint">Validées et livrées</span>
    </div>
</div>

<form class="filter-panel" method="GET" action="/admin/orders" role="search">
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="direction" value="<?= e($direction) ?>">
    <div class="filter-panel__grid">
        <div class="field">
            <label class="field__label" for="recherche-commandes">Recherche</label>
            <div class="search-field">
                <?= icon('search', 18) ?>
                <input type="search" id="recherche-commandes" name="search" value="<?= e($filters['search']) ?>"
                       placeholder="Client, téléphone ou n° de commande…" data-search-debounce autocomplete="off">
            </div>
        </div>
        <div class="field">
            <label class="field__label" for="filtre-statut">Statut</label>
            <select id="filtre-statut" name="statut" data-custom>
                <?php foreach ($statuses as $value => $label): ?>
                    <option value="<?= e($value) ?>"<?= $filters['status'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label class="field__label" for="filtre-client">Client</label>
            <select id="filtre-client" name="client" data-custom>
                <option value="0">Tous les clients</option>
                <?php foreach ($clients as $client): ?>
                    <option value="<?= (int) $client['id'] ?>"<?= $filters['customer_id'] === (int) $client['id'] ? ' selected' : '' ?>>
                        <?= e($client['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label class="field__label" for="filtre-du">Du</label>
            <input class="field__input" type="date" id="filtre-du" name="du" value="<?= e($filters['date_from']) ?>">
        </div>
        <div class="field">
            <label class="field__label" for="filtre-au">Au</label>
            <input class="field__input" type="date" id="filtre-au" name="au" value="<?= e($filters['date_to']) ?>">
        </div>
        <div class="filter-panel__actions">
            <button type="submit" class="btn btn--secondary">Filtrer</button>
            <?php if ($hasFilters): ?>
                <a class="btn btn--ghost" href="/admin/orders">Réinitialiser</a>
            <?php endif; ?>
        </div>
    </div>
</form>

<?php if ($commandes === []): ?>
    <div class="empty-state empty-state--bordered">
        <?= icon('receipt', 38) ?>
        <?php if ($hasFilters): ?>
            <h2>Aucune commande trouvée</h2>
            <p>Aucune commande ne correspond à ces critères. Élargissez la recherche ou les dates.</p>
            <a class="btn btn--secondary btn--sm" href="/admin/orders">Effacer les filtres</a>
        <?php else: ?>
            <h2>Pas encore de commande</h2>
            <p>Créez une première commande pour démarrer le service.</p>
            <a class="btn btn--primary btn--sm" href="/admin/orders/create">Nouvelle commande</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th scope="col"<?= sort_aria('created_at', $sort, $direction) ?>><?= sort_link('created_at', 'Commande', $sort, $direction) ?></th>
                <th scope="col"<?= sort_aria('customer', $sort, $direction) ?>><?= sort_link('customer', 'Client', $sort, $direction) ?></th>
                <th scope="col"<?= sort_aria('status', $sort, $direction) ?>><?= sort_link('status', 'Statut', $sort, $direction) ?></th>
                <th scope="col">Serveur</th>
                <th scope="col"<?= sort_aria('total', $sort, $direction) ?> class="text-right"><?= sort_link('total', 'Total', $sort, $direction) ?></th>
                <th scope="col" class="text-right">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($commandes as $commande): ?>
                <tr>
                    <td>
                        <a class="order-ref" href="/admin/orders/<?= (int) $commande['id'] ?>">
                            <strong>#<?= (int) $commande['id'] ?></strong>
                            <small><?= e(date_fr($commande['created_at'], true)) ?></small>
                        </a>
                    </td>
                    <td><?= e($commande['customer_name']) ?></td>
                    <td><?= order_status_badge($commande['status']) ?></td>
                    <td class="muted"><?= e($commande['user_name']) ?></td>
                    <td class="text-right tabular"><?= e(money($commande['total'])) ?></td>
                    <td>
                        <div class="row-actions">
                            <a class="icon-button" href="/admin/orders/<?= (int) $commande['id'] ?>"
                               title="Voir la commande" aria-label="Voir la commande #<?= (int) $commande['id'] ?>"><?= icon('eye', 18) ?></a>
                            <?php if ($commande['status'] === 'draft'): ?>
                                <a class="icon-button" href="/admin/orders/<?= (int) $commande['id'] ?>/edit"
                                   title="Modifier" aria-label="Modifier la commande #<?= (int) $commande['id'] ?>"><?= icon('pencil', 18) ?></a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="list-footer">
        <p><?= (int) $pagination['from'] ?>–<?= (int) $pagination['to'] ?> sur <?= (int) $pagination['total'] ?> commande(s)</p>
        <?= pagination_links($pagination) ?>
    </div>
<?php endif; ?>
