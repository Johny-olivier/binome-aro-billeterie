<?php ob_start(); 
$isEdit = $client !== null;
$action = $isEdit ? "/admin/customers/update/".$client['id'] : "/admin/customers/store";
?>

<h2><?= $isEdit ? 'Modifier le client' : 'Nouveau client' ?></h2>

<form method="POST" action="<?= $action ?>" style="max-width: 400px;">
    <div style="margin-bottom: 10px;">
        <label>Nom :</label><br>
        <input type="text" name="name" required value="<?= $isEdit ? htmlspecialchars($client['name']) : '' ?>" style="width:100%; padding:8px;">
    </div>
    <div style="margin-bottom: 10px;">
        <label>Téléphone :</label><br>
        <input type="text" name="phone" value="<?= $isEdit ? htmlspecialchars($client['phone']) : '' ?>" style="width:100%; padding:8px;">
    </div>
    <div style="margin-bottom: 10px;">
        <label>Email :</label><br>
        <input type="email" name="email" value="<?= $isEdit ? htmlspecialchars($client['email']) : '' ?>" style="width:100%; padding:8px;">
    </div>
    <button type="submit" class="btn"><?= $isEdit ? 'Enregistrer les modifications' : 'Créer le client' ?></button>
    <a href="/admin/customers" style="margin-left: 10px;">Annuler</a>
</form>

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>