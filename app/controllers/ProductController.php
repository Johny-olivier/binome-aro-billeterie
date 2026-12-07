<?php

namespace app\controllers;

use flight\Engine;
use Flight;
use app\models\ProductModel;

class ProductController {

	protected Engine $app;

	public function __construct($app) {
		$this->app = $app;
	}

	public function getProduit() {
		// You could actually pull data from the database if you had one set up
		// $users = $this->app->db()->fetchAll("SELECT * FROM users");
		$productModel = new ProductModel(Flight::db());

        $produit = $productModel->getProduit();
        $data = ['nom'=>$produit['nom'], 'prix'=>$produit['prix']];
        Flight::render('product', $data);

	}


}