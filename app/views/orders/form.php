<?php
$isEdit = $commande !== null;
$action = $isEdit ? '/admin/orders/' . (int) $commande['id'] : '/admin/orders';
$cancel = $isEdit ? '/admin/orders/' . (int) $commande['id'] : '/admin/orders';
$globalError = $errors['global'] ?? '';
$lines = $values['lines'] ?? [['product_id' => '', 'quantity' => '1']];

$productsData = [];
foreach ($produits as $produit) {
    $productsData[(string) $produit['id']] = [
        'price' => (float) $produit['price'],
        'name' => $produit['name'],
        'stock' => (int) $produit['stock'],
        'category' => $produit['category_name'],
    ];
}
?>
<div class="page-head">
    <div>
        <p class="eyebrow"><?= $isEdit ? 'Commande #' . (int) $commande['id'] : 'Prise de commande' ?></p>
        <h1><?= $isEdit ? 'Modifier la commande' : 'Nouvelle commande' ?></h1>
        <p class="page-subtitle">Choisissez le client, ajoutez les produits puis vérifiez le total avant d’enregistrer le brouillon.</p>
    </div>
</div>

<?php if ($globalError !== ''): ?>
    <div class="alert alert--error" role="alert">
        <?= icon('alert-triangle', 19) ?>
        <span><?= e($globalError) ?></span>
    </div>
<?php endif; ?>

<?php if ($clients === [] || $produits === []): ?>
    <div class="empty-state empty-state--bordered">
        <?= icon('cart', 38) ?>
        <h2>Impossible de prendre une commande</h2>
        <?php if ($clients === []): ?>
            <p>Créez d’abord un client dans le répertoire.</p>
            <a class="btn btn--primary btn--sm" href="/admin/customers/create">Créer un client</a>
        <?php else: ?>
            <p>Ajoutez au moins un produit à la carte avant de commander.</p>
            <?php if (is_manager()): ?>
                <a class="btn btn--primary btn--sm" href="/admin/products/create">Ajouter un produit</a>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php else: ?>
    <form method="POST" action="<?= e($action) ?>" class="order-form" data-order-form data-loading
          data-currency="<?= e(currency()) ?>">
        <?= csrf_field() ?>

        <section class="panel panel--compact">
            <div class="panel__head">
                <h2>Client</h2>
                <p>À qui est destinée cette commande ?</p>
            </div>
            <div class="field">
                <label class="field__label" for="customer_id">Client <span class="required" aria-hidden="true">*</span></label>
                <select class="field__select<?= field_class($errors, 'customer_id') ?>" id="customer_id" name="customer_id"
                        required data-custom<?= field_describedby($errors, 'customer_id') ?>>
                    <option value="">Choisir un client…</option>
                    <?php foreach ($clients as $client): ?>
                        <option value="<?= (int) $client['id'] ?>"
                            <?= (string) $values['customer_id'] === (string) $client['id'] ? ' selected' : '' ?>>
                            <?= e($client['name']) ?><?= $client['phone'] ? ' · ' . e($client['phone']) : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?= field_error($errors, 'customer_id') ?>
            </div>
        </section>

        <section class="panel panel--compact">
            <div class="panel__head panel__head--actions">
                <div>
                    <h2>Produits</h2>
                    <p>Les prix sont repris depuis la carte au moment de l’enregistrement.</p>
                </div>
                <button type="button" class="btn btn--secondary btn--sm" data-add-line>
                    <?= icon('plus', 16) ?> Ajouter une ligne
                </button>
            </div>

            <?= field_error($errors, 'lines') ?>

            <div class="line-list" data-lines>
                <?php foreach ($lines as $index => $line): ?>
                    <div class="line-row" data-line>
                        <div class="field line-row__product">
                            <label class="field__label" for="ligne-produit-<?= (int) $index ?>">Produit</label>
                            <select class="field__select<?= field_class($errors, 'lines.' . $index) ?>"
                                    id="ligne-produit-<?= (int) $index ?>" name="lines[<?= (int) $index ?>][product_id]"
                                    data-line-product data-custom<?= field_describedby($errors, 'lines.' . $index) ?>>
                                <option value="">Choisir un produit…</option>
                                <?php foreach ($produits as $produit): ?>
                                    <option value="<?= (int) $produit['id'] ?>"
                                        <?= (string) $line['product_id'] === (string) $produit['id'] ? ' selected' : '' ?>>
                                        <?= e($produit['name'] . ' · ' . money($produit['price'])) ?><?= (int) $produit['stock'] === 0 ? ' (rupture)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?= field_error($errors, 'lines.' . $index) ?>
                        </div>
                        <div class="field line-row__quantity">
                            <label class="field__label" for="ligne-quantite-<?= (int) $index ?>">Qté</label>
                            <input class="field__input" type="number" id="ligne-quantite-<?= (int) $index ?>"
                                   name="lines[<?= (int) $index ?>][quantity]" value="<?= e($line['quantity']) ?>"
                                   min="1" max="99" step="1" inputmode="numeric" data-line-quantity>
                        </div>
                        <div class="line-row__price">
                            <span class="line-row__label">Prix unitaire</span>
                            <span class="tabular" data-line-unit>—</span>
                        </div>
                        <div class="line-row__price">
                            <span class="line-row__label">Sous-total</span>
                            <span class="tabular" data-line-total>—</span>
                        </div>
                        <button type="button" class="icon-button icon-button--danger line-row__remove" data-remove-line
                                aria-label="Retirer cette ligne" title="Retirer cette ligne"><?= icon('trash', 18) ?></button>
                    </div>
                <?php endforeach; ?>
            </div>

            <template id="ligne-modele">
                <div class="line-row" data-line>
                    <div class="field line-row__product">
                        <label class="field__label">Produit</label>
                        <select class="field__select" data-line-product data-custom>
                            <option value="">Choisir un produit…</option>
                            <?php foreach ($produits as $produit): ?>
                                <option value="<?= (int) $produit['id'] ?>">
                                    <?= e($produit['name'] . ' · ' . money($produit['price'])) ?><?= (int) $produit['stock'] === 0 ? ' (rupture)' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="field line-row__quantity">
                        <label class="field__label">Qté</label>
                        <input class="field__input" type="number" value="1" min="1" max="99" step="1"
                               inputmode="numeric" data-line-quantity>
                    </div>
                    <div class="line-row__price">
                        <span class="line-row__label">Prix unitaire</span>
                        <span class="tabular" data-line-unit>—</span>
                    </div>
                    <div class="line-row__price">
                        <span class="line-row__label">Sous-total</span>
                        <span class="tabular" data-line-total>—</span>
                    </div>
                    <button type="button" class="icon-button icon-button--danger line-row__remove" data-remove-line
                            aria-label="Retirer cette ligne" title="Retirer cette ligne"><?= icon('trash', 18) ?></button>
                </div>
            </template>
        </section>

        <div class="order-summary">
            <div>
                <span class="order-summary__label">Total de la commande</span>
                <span class="order-summary__hint">Calculé automatiquement, confirmé à l’enregistrement.</span>
            </div>
            <span class="order-summary__value tabular" data-order-total>0,00 <?= e(currency()) ?></span>
        </div>

        <div class="form-actions">
            <a class="btn btn--secondary" href="<?= e($cancel) ?>">Annuler</a>
            <button type="submit" class="btn btn--primary" data-loading-label="Enregistrement…">
                <?= $isEdit ? 'Enregistrer les modifications' : 'Enregistrer le brouillon' ?>
            </button>
        </div>
    </form>

    <script type="application/json" id="produits-data"><?= json_encode($productsData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<?php endif; ?>
