<?php ob_start(); ?>

<h2>Fiche Client : <?= htmlspecialchars($client['name']) ?></h2>

<p><strong>Email :</strong> <?= htmlspecialchars($client['email'] ?? 'Non renseigné') ?></p>
<p><strong>Téléphone :</strong> <?= htmlspecialchars($client['phone'] ?? 'Non renseigné') ?></p>

<br>
<a href="/admin/customers/edit/<?= $client['id'] ?>" class="btn">Modifier</a>
<a href="/admin/customers" style="margin-left: 10px;">Retour à la liste</a>

<!-- rajouter la liste des commandes liées à ce client -->

<?php 
$content = ob_get_clean();
Flight::render('layout', ['content' => $content]); 
?>