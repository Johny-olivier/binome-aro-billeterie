<?php
$roleDescriptions = [
    'utilisateur' => 'Prend les commandes, consulte ses propres commandes.',
    'gestionnaire' => 'Gère clients, carte, commandes et tableau de bord.',
    'administrateur' => 'Accès complet, gestion des comptes et suppressions définitives.',
];
?>
<div class="page-head">
    <div>
        <p class="eyebrow">Administration</p>
        <h1>Comptes</h1>
        <p class="page-subtitle">Gérez les accès de l’équipe et les droits de chaque rôle.</p>
    </div>
    <a class="btn btn--primary" href="/admin/users/create"><?= icon('plus', 18) ?> Nouveau compte</a>
</div>

<div class="role-legend">
    <?php foreach ($roles as $role): ?>
        <div class="role-legend__item">
            <span class="badge badge--neutral"><?= e(role_label($role)) ?></span>
            <span class="muted"><?= e($roleDescriptions[$role] ?? '') ?></span>
        </div>
    <?php endforeach; ?>
</div>

<div class="table-wrap">
    <table>
        <thead>
        <tr>
            <th scope="col">Membre</th>
            <th scope="col">E-mail</th>
            <th scope="col">Rôle</th>
            <th scope="col">Créé le</th>
            <th scope="col" class="text-right">Changer le rôle</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($utilisateurs as $utilisateur): ?>
            <?php $isSelf = (int) $utilisateur['id'] === (int) $current_id; ?>
            <tr>
                <td>
                    <span class="identity">
                        <span class="avatar avatar--sm" aria-hidden="true"><?= e(initials($utilisateur['name'])) ?></span>
                        <span class="identity__text">
                            <strong><?= e($utilisateur['name']) ?><?= $isSelf ? ' (vous)' : '' ?></strong>
                            <small>Compte #<?= (int) $utilisateur['id'] ?></small>
                        </span>
                    </span>
                </td>
                <td><a class="table-link" href="mailto:<?= e($utilisateur['email']) ?>"><?= e($utilisateur['email']) ?></a></td>
                <td>
                    <span class="badge badge--neutral"><?= e(role_label($utilisateur['role'])) ?></span>
                </td>
                <td><?= e(date_fr($utilisateur['created_at'])) ?></td>
                <td>
                    <?php if ($isSelf): ?>
                        <span class="muted text-right-block">Vous ne pouvez pas modifier votre propre rôle.</span>
                    <?php else: ?>
                        <form method="POST" action="/admin/users/<?= (int) $utilisateur['id'] ?>/role" class="role-form" data-loading>
                            <?= csrf_field() ?>
                            <label class="sr-only" for="role-<?= (int) $utilisateur['id'] ?>">Rôle de <?= e($utilisateur['name']) ?></label>
                            <select class="field__select field__select--sm" id="role-<?= (int) $utilisateur['id'] ?>" name="role" data-custom>
                                <?php foreach ($roles as $role): ?>
                                    <option value="<?= e($role) ?>"<?= $utilisateur['role'] === $role ? ' selected' : '' ?>>
                                        <?= e(role_label($role)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="submit" class="btn btn--secondary btn--sm" data-loading-label="…">Appliquer</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
