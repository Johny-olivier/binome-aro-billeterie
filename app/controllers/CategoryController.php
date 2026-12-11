<?php

namespace app\controllers;

use app\models\CategoryModel;
use flight\Engine;
use Flight;

class CategoryController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        require_manager();
        $trash = (int) (Flight::request()->query->corbeille ?? 0) === 1;
        $this->renderList(null, [], [], $trash);
    }

    public function edit($id): void
    {
        require_manager();
        $model = new CategoryModel(Flight::db());
        $category = $model->getById((int) $id);
        if ($category === null) {
            $this->notFound();
            return;
        }
        $this->renderList($category);
    }

    public function store(): void
    {
        require_manager();
        csrf_check();
        $name = post_string('name');
        $errors = $this->validateName($name);
        if ($errors !== []) {
            Flight::response()->status(422);
            $this->renderList(null, ['name' => $name], $errors);
            return;
        }

        $model = new CategoryModel(Flight::db());
        $id = $model->create($name);
        audit('category_created', 'category', $id, 'Catégorie créée : ' . $name);
        flash('success', 'La catégorie « ' . $name . ' » a été créée.');
        Flight::redirect('/admin/categories');
    }

    public function update($id): void
    {
        require_manager();
        csrf_check();
        $model = new CategoryModel(Flight::db());
        $category = $model->getById((int) $id);
        if ($category === null) {
            $this->notFound();
            return;
        }

        $name = post_string('name');
        $errors = $this->validateName($name, (int) $id);
        if ($errors !== []) {
            Flight::response()->status(422);
            $this->renderList($category, ['name' => $name], $errors);
            return;
        }

        $model->update((int) $id, $name);
audit('category_updated', 'category', (int) $id, 'Catégorie modifiée.');
        flash('success', 'La catégorie a été mise à jour.');
        Flight::redirect('/admin/categories');
    }

    public function deleteConfirm($id): void
    {
        require_manager();
        $model = new CategoryModel(Flight::db());
        $category = $model->getById((int) $id);
        if ($category === null) {
            $this->notFound();
            return;
        }
        if ($model->hasProducts((int) $id)) {
            flash('error', 'Impossible de supprimer cette catégorie : des produits y sont encore rattachés.');
            Flight::redirect('/admin/categories');
            return;
        }

        page('confirm', [
            'page_title' => 'Supprimer ' . $category['name'],
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => 'Catégories', 'url' => '/admin/categories'],
                ['label' => 'Supprimer'],
            ],
            'titre' => 'Supprimer cette catégorie ?',
            'message' => 'La catégorie « ' . $category['name'] . ' » sera placée dans la corbeille.',
            'action' => '/admin/categories/' . $category['id'] . '/delete',
            'label_action' => 'Supprimer la catégorie',
            'danger' => true,
            'retour' => '/admin/categories',
        ]);
    }

    public function delete($id): void
    {
        require_manager();
        csrf_check();
        $model = new CategoryModel(Flight::db());
        $category = $model->getById((int) $id);
        if ($category === null) {
            $this->notFound();
            return;
        }
        if ($model->hasProducts((int) $id)) {
            flash('error', 'Impossible de supprimer cette catégorie : des produits y sont encore rattachés.');
            Flight::redirect('/admin/categories');
            return;
        }

        $model->softDelete((int) $id);
        audit('category_deleted', 'category', (int) $id, 'Catégorie placée dans la corbeille : ' . $category['name']);
        flash('success', 'La catégorie « ' . $category['name'] . ' » a été supprimée.');
        Flight::redirect('/admin/categories');
    }

    public function restore($id): void
    {
        require_manager();
        csrf_check();
        $model = new CategoryModel(Flight::db());
        $category = $model->getById((int) $id, true);
        if ($category === null || empty($category['deleted_at'])) {
            $this->notFound();
            return;
        }

        $model->restore((int) $id);
        audit('category_restored', 'category', (int) $id, 'Catégorie restaurée : ' . $category['name']);
        flash('success', 'La catégorie « ' . $category['name'] . ' » a été restaurée.');
        Flight::redirect('/admin/categories');
    }

    public function purgeConfirm($id): void
    {
        require_admin();
        $model = new CategoryModel(Flight::db());
        $category = $model->getById((int) $id, true);
        if ($category === null) {
            $this->notFound();
            return;
        }
        if ($model->hasProducts((int) $id)) {
            flash('error', 'Impossible de supprimer définitivement cette catégorie : des produits y sont encore rattachés.');
            Flight::redirect('/admin/categories?corbeille=1');
            return;
        }

        page('confirm', [
            'page_title' => 'Supprimer définitivement ' . $category['name'],
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => 'Catégories', 'url' => '/admin/categories'],
                ['label' => 'Corbeille', 'url' => '/admin/categories?corbeille=1'],
                ['label' => 'Suppression définitive'],
            ],
            'titre' => 'Suppression définitive',
            'message' => 'Cette action est irréversible. La catégorie « ' . $category['name'] . ' » sera effacée de la base.',
            'action' => '/admin/categories/' . $category['id'] . '/purge',
            'label_action' => 'Supprimer définitivement',
            'danger' => true,
            'retour' => '/admin/categories?corbeille=1',
        ]);
    }

    public function purge($id): void
    {
        require_admin();
        csrf_check();
        $model = new CategoryModel(Flight::db());
        $category = $model->getById((int) $id, true);
        if ($category === null) {
            $this->notFound();
            return;
        }
        if ($model->hasProducts((int) $id)) {
            flash('error', 'Impossible de supprimer définitivement cette catégorie : des produits y sont encore rattachés.');
            Flight::redirect('/admin/categories?corbeille=1');
            return;
        }

        $model->forceDelete((int) $id);
        audit('category_purged', 'category', (int) $id, 'Catégorie supprimée définitivement : ' . $category['name']);
        flash('success', 'La catégorie « ' . $category['name'] . ' » a été supprimée définitivement.');
        Flight::redirect('/admin/categories?corbeille=1');
    }

    private function renderList(?array $editing = null, array $values = [], array $errors = [], bool $trash = false): void
    {
        $model = new CategoryModel(Flight::db());
        page('categories/list', [
            'page_title' => 'Catégories',
            'active' => 'products',
            'breadcrumbs' => [
                ['label' => 'Carte', 'url' => '/admin/products'],
                ['label' => 'Catégories', 'url' => '/admin/categories'],
                ['label' => $trash ? 'Corbeille' : 'Liste'],
            ],
            'categories' => $model->allWithCounts($trash),
            'editing' => $editing,
            'values' => $values + ['name' => $editing['name'] ?? ''],
            'errors' => $errors,
            'trash' => $trash,
        ]);
    }

    private function validateName(string $name, ?int $exceptId = null): array
    {
        $errors = [];
        $length = mb_strlen($name);
        if ($length < 2 || $length > 60) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 60 caractères.';
            return $errors;
        }

        $model = new CategoryModel(Flight::db());
        if ($model->nameExists($name, $exceptId)) {
            $errors['name'] = 'Une catégorie porte déjà ce nom.';
        }
        return $errors;
    }

    private function notFound(): void
    {
        Flight::response()->status(404);
        page('errors/404', [
            'page_title' => 'Catégorie introuvable',
            'message' => 'Cette catégorie n’existe pas ou a été supprimée.',
        ]);
    }
}
