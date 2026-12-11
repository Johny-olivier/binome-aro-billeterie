<?php

namespace app\controllers;

use app\models\CategoryModel;
use app\models\CustomerModel;
use app\models\ProductModel;
use flight\Engine;
use Flight;

class TrashController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        require_manager();

        page('trash/index', [
            'page_title' => 'Corbeille',
            'active' => 'trash',
            'breadcrumbs' => [['label' => 'Corbeille']],
            'clients' => (new CustomerModel(Flight::db()))->trashed(),
            'categories' => (new CategoryModel(Flight::db()))->allWithCounts(true),
            'produits' => (new ProductModel(Flight::db()))->trashed(),
        ]);
    }
}
