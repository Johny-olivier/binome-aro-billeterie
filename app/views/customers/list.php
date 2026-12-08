<?php
$hasFilters = $search !== '';
$canDelete = is_manager();
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Répertoire</p>
        <h1>Clients</h1>
        <p class="page-subtitle">
            <?= $trash ? 'Clients placés dans la corbeille.' : 'Trouvez un client, consultez son historique et mettez sa fiche à jour.' ?>
        </p>
    </div>
    <?php if (!$trash): ?>
        <a class="btn btn--primary" href="/admin/customers/create"><?= icon('plus', 18) ?> Nouveau client</a>
    <?php endif; ?>
</div>

<?php if ($canDelete): ?>
    <div class="tabs" role="group" aria-label="Filtrer les clients">
        <a class="tabs__item<?= !$trash ? ' is-active' : '' ?>" href="<?= e(query_url(['corbeille' => null, 'page' => 1])) ?>">Clients actifs</a>
        <a class="tabs__item<?= $trash ? ' is-active' : '' ?>" href="<?= e(query_url(['corbeille' => 1, 'page' => 1])) ?>">Corbeille</a>
    </div>
<?php endif; ?>

<form class="toolbar" method="GET" action="/admin/customers" role="search">
    <?php if ($trash): ?><input type="hidden" name="corbeille" value="1"><?php endif; ?>
    <input type="hidden" name="sort" value="<?= e($sort) ?>">
    <input type="hidden" name="direction" value="<?= e($direction) ?>">
    <div class="search-field">
        <?= icon('search', 18) ?>
        <label class="sr-only" for="recherche-clients">Rechercher un client</label>
        <input type="search" id="recherche-clients" name="search" value="<?= e($search) ?>"
               placeholder="Nom, téléphone ou e-mail…" data-search-debounce autocomplete="off">
    </div>
    <button type="submit" class="btn btn--secondary">Rechercher</button>
    <?php if ($hasFilters): ?>
        <a class="btn btn--ghost" href="<?= e(query_url(['search' => null, 'page' => 1])) ?>">Réinitialiser</a>
    <?php endif; ?>
</form>

<?php if ($clients === []): ?>
    <div class="empty-state empty-state--bordered">
        <?= icon($trash ? 'trash' : 'users', 38) ?>
        <?php if ($hasFilters): ?>
            <h2>Aucun résultat</h2>
            <p>Aucun client ne correspond à « <?= e($search) ?> ».</p>
            <a class="btn btn--secondary btn--sm" href="<?= e(query_url(['search' => null, 'page' => 1])) ?>">Effacer la recherche</a>
        <?php elseif ($trash): ?>
            <h2>La corbeille est vide</h2>
            <p>Les clients supprimés apparaîtront ici et pourront être restaurés.</p>
            <a class="btn btn--secondary btn--sm" href="/admin/customers">Voir les clients actifs</a>
        <?php else: ?>
            <h2>Aucun client enregistré</h2>
            <p>Créez votre premier client pour commencer à prendre des commandes.</p>
            <a class="btn btn--primary btn--sm" href="/admin/customers/create">Créer un client</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <th scope="col"<?= sort_aria('name', $sort, $direction) ?>><?= sort_link('name', 'Client', $sort, $direction) ?></th>
                <th scope="col"<?= sort_aria('phone', $sort, $direction) ?>><?= sort_link('phone', 'Téléphone', $sort, $direction) ?></th>
                <th scope="col"<?= sort_aria('email', $sort, $direction) ?>><?= sort_link('email', 'E-mail', $sort, $direction) ?></th>
                <th scope="col"<?= sort_aria('created_at', $sort, $direction) ?>><?= sort_link('created_at', 'Créé le', $sort, $direction) ?></th>
                <th scope="col" class="text-right">Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($clients as $client): ?>
                <tr>
                    <td>
                        <a class="identity" href="/admin/customers/<?= (int) $client['id'] ?>">
                            <span class="avatar avatar--sm" aria-hidden="true"><?= e(initials($client['name'])) ?></span>
                            <span class="identity__text">
                                <strong><?= e($client['name']) ?></strong>
                                <small>Client #<?= (int) $client['id'] ?></small>
                            </span>
                        </a>
                    </td>
                    <td><?= e($client['phone'] ?: '—') ?></td>
                    <td><?= e($client['email'] ?: '—') ?></td>
                    <td><?= e(date_fr($client['created_at'])) ?></td>
                    <td>
                        <div class="row-actions">
                            <a class="icon-button" href="/admin/customers/<?= (int) $client['id'] ?>" title="Voir la fiche" aria-label="Voir la fiche de <?= e($client['name']) ?>"><?= icon('eye', 18) ?></a>
                            <?php if (!$trash): ?>
                                <a class="icon-button" href="/admin/customers/<?= (int) $client['id'] ?>/edit" title="Modifier" aria-label="Modifier <?= e($client['name']) ?>"><?= icon('pencil', 18) ?></a>
                                <?php if ($canDelete): ?>
                                    <a class="icon-button icon-button--danger" href="/admin/customers/<?= (int) $client['id'] ?>/delete" title="Supprimer" aria-label="Supprimer <?= e($client['name']) ?>"><?= icon('trash', 18) ?></a>
                                <?php endif; ?>
                            <?php else: ?>
                                <form method="POST" action="/admin/customers/<?= (int) $client['id'] ?>/restore" class="inline-form">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="icon-button" title="Restaurer" aria-label="Restaurer <?= e($client['name']) ?>"><?= icon('restore', 18) ?></button>
                                </form>
                                <?php if (is_admin()): ?>
                                    <a class="icon-button icon-button--danger" href="/admin/customers/<?= (int) $client['id'] ?>/purge" title="Supprimer définitivement" aria-label="Supprimer définitivement <?= e($client['name']) ?>"><?= icon('trash', 18) ?></a>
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
        <p><?= (int) $pagination['from'] ?>–<?= (int) $pagination['to'] ?> sur <?= (int) $pagination['total'] ?> client(s)</p>
        <?= pagination_links($pagination) ?>
    </div>
<?php endif; ?>
