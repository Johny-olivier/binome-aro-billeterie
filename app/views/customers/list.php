<?php ob_start(); ?>

<h2>Gestion des Clients</h2>

<form method="GET" action="/admin/customers" style="margin-bottom: 15px; display: flex; gap: 10px;">
    <input type="text" name="search" placeholder="Rechercher un client..." value="<?= htmlspecialchars($search) ?>" style="padding: 8px; flex-grow: 1;">
    <button type="submit" class="btn">Rechercher</button>
</form>

<a href="/admin/customers/create" class="btn">+ Nouveau Client</a>
<br><br>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($clients)): ?>
            <tr><td colspan="4" style="text-align:center;">Aucun client trouvé.</td></tr>
        <?php else: ?>
            <?php foreach ($clients as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['name']) ?></td>
                <td><?= htmlspecialchars($c['phone']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td>
                    <a href="/admin/customers/<?= $c['id'] ?>">Voir</a> |
                    <a href="/admin/customers/edit/<?= $c['id'] ?>">Modifier</a> |
                    <a href="/admin/customers/delete/<?= $c['id'] ?>" onclick="return confirm('Supprimer ce client ?');" style="color:red;">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>