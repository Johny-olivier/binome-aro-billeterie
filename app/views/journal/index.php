<div class="page-head">
    <div>
        <p class="eyebrow">Administration</p>
        <h1>Journal des actions</h1>
        <p class="page-subtitle">Connexions, suppressions, changements de rôle et autres actions sensibles. Les mots de passe et les jetons ne sont jamais écrits ici.</p>
    </div>
</div>

<form class="filter-panel" method="GET" action="/admin/journal" role="search">
    <div class="filter-panel__grid">
        <div class="field">
            <label class="field__label" for="journal-action">Action</label>
            <select class="field__select" id="journal-action" name="action" data-custom>
                <option value="">Toutes les actions</option>
                <?php foreach ($actions as $action): ?>
                    <option value="<?= e($action) ?>"<?= $filters['action'] === $action ? ' selected' : '' ?>><?= e($action) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label class="field__label" for="journal-user">Utilisateur</label>
            <select class="field__select" id="journal-user" name="utilisateur" data-custom>
                <option value="0">Tous les utilisateurs</option>
                <?php foreach ($utilisateurs as $utilisateur): ?>
                    <option value="<?= (int) $utilisateur['id'] ?>"<?= $filters['user_id'] === (int) $utilisateur['id'] ? ' selected' : '' ?>><?= e($utilisateur['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label class="field__label" for="journal-from">Du</label>
            <input class="field__input" type="date" id="journal-from" name="du" value="<?= e($filters['date_from']) ?>">
        </div>
        <div class="field">
            <label class="field__label" for="journal-to">Au</label>
            <input class="field__input" type="date" id="journal-to" name="au" value="<?= e($filters['date_to']) ?>">
        </div>
    </div>
    <div class="filter-panel__actions">
        <button type="submit" class="btn btn--secondary">Filtrer</button>
        <a class="btn btn--ghost" href="/admin/journal">Réinitialiser</a>
    </div>
</form>

<?php if ($entrees === []): ?>
    <div class="empty-state empty-state--bordered">
        <?= icon('receipt', 38) ?>
        <h2>Aucune entrée</h2>
        <p>Aucune action sensible ne correspond à ces filtres pour le moment.</p>
    </div>
<?php else: ?>
    <div class="table-wrap">
        <table>
            <thead><tr><th scope="col">Date</th><th scope="col">Utilisateur</th><th scope="col">Action</th><th scope="col">Entité</th><th scope="col">Détail</th></tr></thead>
            <tbody>
            <?php foreach ($entrees as $entree): ?>
                <tr>
                    <td><?= e(date_fr($entree['created_at'], true)) ?></td>
                    <td><?= e($entree['user_name'] ?? $entree['actor_name'] ?? 'Visiteur') ?></td>
                    <td><span class="badge badge--neutral"><?= e($entree['action']) ?></span></td>
                    <td><?= e(trim(($entree['entity_type'] ?? '') . ($entree['entity_id'] ? ' #' . (int) $entree['entity_id'] : ''))) ?></td>
                    <td><?= e($entree['description'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="list-footer">
        <p><?= (int) $pagination['from'] ?>–<?= (int) $pagination['to'] ?> sur <?= (int) $pagination['total'] ?> entrée(s)</p>
        <?= pagination_links($pagination) ?>
    </div>
<?php endif; ?>
