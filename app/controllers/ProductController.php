<?php

namespace app\controllers;

use app\models\CategoryModel;
use app\models\OrderModel;
use app\models\ProductModel;
use flight\Engine;
use Flight;

class ProductController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $search = trim((string) (Flight::request()->query->search ?? ''));
        $categoryId = (int) (Flight::request()->query->categorie ?? 0);
        $sort = (string) (Flight::request()->query->sort ?? 'name');
        $direction = (string) (Flight::request()->query->direction ?? 'asc');
        $page = max(1, (int) (Flight::request()->query->page ?? 1));
        $trash = is_manager() && (int) (Flight::request()->query->corbeille ?? 0) === 1;
        $lowStock = (int) (Flight::request()->query->stock_bas ?? 0) === 1;

        $model = new ProductModel(Flight::db());
        $categoryModel = new CategoryModel(Flight::db());
        $total = $model->count($search, $categoryId, $trash, $lowStock);
        $pagination = paginate($total, $page, 8);
        $products = $model->paginate(
            $search,
            $categoryId,
            $sort,
            $direction,
            $pagination['per_page'],
            $pagination['offset'],
            $trash,
            $lowStock
        );

        page('products/list', [
            'page_title' => 'La carte',
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => $trash ? 'Corbeille' : 'Produits'],
            ],
            'produits' => $products,
            'categories' => $categoryModel->allActive(),
            'search' => $search,
            'category_id' => $categoryId,
            'sort' => $sort,
            'direction' => $direction,
            'trash' => $trash,
            'low_stock' => $lowStock,
            'pagination' => $pagination,
        ]);
    }

    public function show($id): void
    {
        $model = new ProductModel(Flight::db());
        $product = $model->getById((int) $id, is_manager());
        if ($product === null || (!empty($product['deleted_at']) && !is_manager())) {
            $this->notFound();
            return;
        }

        $orderModel = new OrderModel(Flight::db());
        page('products/detail', [
            'page_title' => $product['name'],
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => $product['name']],
            ],
            'produit' => $product,
            'commandes' => $orderModel->recentForProduct(
                (int) $product['id'],
                6,
                is_manager() ? null : (int) current_user()['id']
            ),
        ]);
    }

    public function create(): void
    {
        require_manager();
        $categoryModel = new CategoryModel(Flight::db());
        $categories = $categoryModel->allActive();
        if ($categories === []) {
            flash('error', 'Créez d’abord une catégorie avant d’ajouter un produit.');
            Flight::redirect('/admin/categories');
            return;
        }

        page('products/form', [
            'page_title' => 'Nouveau produit',
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => 'Nouveau produit'],
            ],
            'produit' => null,
            'categories' => $categories,
            'values' => ['name' => '', 'category_id' => '', 'description' => '', 'price' => '', 'stock' => '0'],
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        require_manager();
        csrf_check();
        $data = $this->validatedData();
        if ($data['errors'] !== []) {
            Flight::response()->status(422);
            $this->renderForm(null, $data);
            return;
        }

        $model = new ProductModel(Flight::db());
        $id = $model->create($data['values']);
        audit('product_created', 'product', $id, 'Produit créé : ' . $data['values']['name']);
        flash('success', 'Le produit « ' . $data['values']['name'] . ' » a été ajouté à la carte.');
        Flight::redirect('/admin/products/' . $id);
    }

    public function edit($id): void
    {
        require_manager();
        $model = new ProductModel(Flight::db());
        $product = $model->getById((int) $id);
        if ($product === null) {
            $this->notFound();
            return;
        }

        $this->renderForm($product, [
            'values' => [
                'name' => $product['name'],
                'category_id' => (string) $product['category_id'],
                'description' => $product['description'] ?? '',
                'price' => number_format((float) $product['price'], 2, ',', ''),
                'stock' => (string) $product['stock'],
            ],
            'errors' => [],
        ]);
    }

    public function update($id): void
    {
        require_manager();
        csrf_check();
        $model = new ProductModel(Flight::db());
        $product = $model->getById((int) $id);
        if ($product === null) {
            $this->notFound();
            return;
        }

        $data = $this->validatedData();
        if ($data['errors'] !== []) {
            Flight::response()->status(422);
            $this->renderForm($product, $data);
            return;
        }

        $model->update((int) $id, $data['values']);
        audit('product_updated', 'product', (int) $id, 'Produit modifié : ' . $data['values']['name']);
        flash('success', 'Le produit « ' . $data['values']['name'] . ' » a été mis à jour.');
        Flight::redirect('/admin/products/' . $id);
    }

    public function deleteConfirm($id): void
    {
        require_manager();
        $model = new ProductModel(Flight::db());
        $product = $model->getById((int) $id);
        if ($product === null) {
            $this->notFound();
            return;
        }

        page('confirm', [
            'page_title' => 'Retirer ' . $product['name'],
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => $product['name'], 'url' => '/admin/products/' . $product['id']],
                ['label' => 'Supprimer'],
            ],
            'titre' => 'Retirer ce produit de la carte ?',
            'message' => 'Le produit « ' . $product['name'] . ' » sera placé dans la corbeille. Les commandes passées qui le contiennent restent intactes.',
            'action' => '/admin/products/' . $product['id'] . '/delete',
            'label_action' => 'Retirer le produit',
            'danger' => true,
            'retour' => '/admin/products/' . $product['id'],
        ]);
    }

    public function delete($id): void
    {
        require_manager();
        csrf_check();
        $model = new ProductModel(Flight::db());
        $product = $model->getById((int) $id);
        if ($product === null) {
            $this->notFound();
            return;
        }

        $model->softDelete((int) $id);
        audit('product_deleted', 'product', (int) $id, 'Produit retiré de la carte : ' . $product['name']);
        flash('success', 'Le produit « ' . $product['name'] . ' » a été retiré de la carte.');
        Flight::redirect('/admin/products');
    }

    public function restore($id): void
    {
        require_manager();
        csrf_check();
        $model = new ProductModel(Flight::db());
        $product = $model->getById((int) $id, true);
        if ($product === null || empty($product['deleted_at'])) {
            $this->notFound();
            return;
        }

        $model->restore((int) $id);
        audit('product_restored', 'product', (int) $id, 'Produit restauré : ' . $product['name']);
        flash('success', 'Le produit « ' . $product['name'] . ' » a été restauré.');
        Flight::redirect('/admin/products/' . $id);
    }

    public function purgeConfirm($id): void
    {
        require_admin();
        $model = new ProductModel(Flight::db());
        $product = $model->getById((int) $id, true);
        if ($product === null) {
            $this->notFound();
            return;
        }
        if ($model->hasOrderLines((int) $id)) {
            flash('error', 'Impossible de supprimer définitivement ce produit : il figure dans des commandes.');
            Flight::redirect('/admin/products?corbeille=1');
            return;
        }

        page('confirm', [
            'page_title' => 'Supprimer définitivement ' . $product['name'],
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => 'Corbeille', 'url' => '/admin/products?corbeille=1'],
                ['label' => 'Suppression définitive'],
            ],
            'titre' => 'Suppression définitive',
            'message' => 'Cette action est irréversible. Le produit « ' . $product['name'] . ' » sera effacé de la base.',
            'action' => '/admin/products/' . $product['id'] . '/purge',
            'label_action' => 'Supprimer définitivement',
            'danger' => true,
            'retour' => '/admin/products?corbeille=1',
        ]);
    }

    public function purge($id): void
    {
        require_admin();
        csrf_check();
        $model = new ProductModel(Flight::db());
        $product = $model->getById((int) $id, true);
        if ($product === null) {
            $this->notFound();
            return;
        }
        if ($model->hasOrderLines((int) $id)) {
            flash('error', 'Impossible de supprimer définitivement ce produit : il figure dans des commandes.');
            Flight::redirect('/admin/products?corbeille=1');
            return;
        }

        $model->forceDelete((int) $id);
        audit('product_purged', 'product', (int) $id, 'Produit supprimé définitivement : ' . $product['name']);
        flash('success', 'Le produit « ' . $product['name'] . ' » a été supprimé définitivement.');
        Flight::redirect('/admin/products?corbeille=1');
    }

    private function renderForm(?array $product, array $data): void
    {
        $categoryModel = new CategoryModel(Flight::db());
        page('products/form', [
            'page_title' => $product === null ? 'Nouveau produit' : 'Modifier ' . $product['name'],
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => $product === null ? 'Nouveau produit' : $product['name'], 'url' => $product === null ? '' : '/admin/products/' . $product['id']],
                ['label' => $product === null ? 'Créer' : 'Modifier'],
            ],
            'produit' => $product,
            'categories' => $categoryModel->allActive(),
            'values' => $data['values'],
            'errors' => $data['errors'],
        ]);
    }

    private function validatedData(): array
    {
        $priceRaw = str_replace(',', '.', post_string('price'));
        $values = [
            'name' => post_string('name'),
            'category_id' => post_int('category_id'),
            'description' => post_string('description'),
            'price' => $priceRaw,
            'stock' => post_string('stock'),
        ];
        $errors = [];

        $nameLength = mb_strlen($values['name']);
        if ($nameLength < 2 || $nameLength > 120) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 120 caractères.';
        }
        if ($values['category_id'] <= 0) {
            $errors['category_id'] = 'Choisissez une catégorie.';
        } else {
            $categoryModel = new CategoryModel(Flight::db());
            if ($categoryModel->getById($values['category_id']) === null) {
                $errors['category_id'] = 'Cette catégorie n’existe plus.';
            }
        }
        if (mb_strlen($values['description']) > 500) {
            $errors['description'] = 'La description ne doit pas dépasser 500 caractères.';
        }
        if ($priceRaw === '' || !is_numeric($priceRaw) || (float) $priceRaw < 0 || (float) $priceRaw > 99999) {
            $errors['price'] = 'Saisissez un prix valide entre 0 et 99 999.';
        }
        if ($values['stock'] === '' || !preg_match('/^\d+$/', $values['stock']) || (int) $values['stock'] > 99999) {
            $errors['stock'] = 'Saisissez un stock entier entre 0 et 99 999.';
        }

        $values['price'] = $priceRaw === '' ? '' : (string) round((float) $priceRaw, 2);
        $values['stock'] = $values['stock'] === '' ? '0' : (string) (int) $values['stock'];
        if (!isset($errors['stock'])) {
            $values['stock'] = (int) $values['stock'];
        }

        return ['values' => $values, 'errors' => $errors];
    }

    private function notFound(): void
    {
        Flight::response()->status(404);
        page('errors/404', [
            'page_title' => 'Produit introuvable',
            'message' => 'Ce produit n’existe pas ou a été retiré de la carte.',
        ]);
    }
}
