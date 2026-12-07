<?php ob_start(); ?>

<div class="page-header">
    <div>
        <h1 class="page-title">Clients</h1>
        <p class="page-subtitle" style="margin-bottom:0">Gérez votre base de clients (<?= count($clients) ?> au total)</p>
    </div>
    <a href="/admin/customers/create" class="btn btn-primary"><?= icon('plus', 18) ?> Nouveau Client</a>
</div>

<form method="GET" action="/admin/customers">
    <div class="search-bar">
        <?= icon('search', 18) ?>
        <input type="text" name="search" placeholder="Rechercher un client par nom..." value="<?= htmlspecialchars($search) ?>">
    </div>
</form>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Client</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th style="text-align:right">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($clients)): ?>
                <tr>
                    <td colspan="4">
                        <div class="empty-state">
                            <?= icon('users', 48) ?>
                            <p>Aucun client trouvé.</p>
                        </div>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($clients as $c): ?>
                <tr>
                    <td>
                        <div class="cell-user">
                            <div class="user-avatar"><?= strtoupper(substr($c['name'], 0, 1)) ?></div>
                            <div class="name"><?= htmlspecialchars($c['name']) ?></div>
                        </div>
                    </td>
                    <td><?= htmlspecialchars($c['phone'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($c['email'] ?? '-') ?></td>
                    <td>
                        <div class="actions">
                            <a href="/admin/customers/<?= $c['id'] ?>" class="btn-icon brand" title="Voir"><?= icon('eye', 18) ?></a>
                            <a href="/admin/customers/edit/<?= $c['id'] ?>" class="btn-icon blue" title="Modifier"><?= icon('pencil', 18) ?></a>
                            <?php if (in_array($_SESSION['user_role'] ?? '', ['gestionnaire', 'administrateur'])): ?>
                            <a href="/admin/customers/delete/<?= $c['id'] ?>" onclick="return confirm('Supprimer définitivement ce client ?');" class="btn-icon danger" title="Supprimer"><?= icon('trash', 18) ?></a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>