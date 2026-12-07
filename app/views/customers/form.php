<?php ob_start(); 
$isEdit = $client !== null;
$action = $isEdit ? "/admin/customers/update/".$client['id'] : "/admin/customers/store";
?>

<div class="form-card">
    <div style="margin-bottom:24px">
        <a href="/admin/customers" style="color:var(--gray-500);font-size:14px;display:inline-flex;align-items:center;gap:8px;margin-bottom:16px">
            <?= icon('arrow-left', 16) ?> Retour à la liste
        </a>
        <h1 class="page-title"><?= $isEdit ? 'Modifier le client' : 'Nouveau client' ?></h1>
        <p class="page-subtitle" style="margin-bottom:0">Remplissez les informations ci-dessous.</p>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="<?= $action ?>">
                <div class="form-group">
                    <label class="form-label">Nom complet <span class="required">*</span></label>
                    <input type="text" name="name" required class="form-input" value="<?= $isEdit ? htmlspecialchars($client['name']) : '' ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="phone" class="form-input" value="<?= $isEdit ? htmlspecialchars($client['phone']) : '' ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-input" value="<?= $isEdit ? htmlspecialchars($client['email']) : '' ?>">
                </div>
                <div class="form-actions">
                    <a href="/admin/customers" class="btn btn-secondary">Annuler</a>
                    <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?></button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>