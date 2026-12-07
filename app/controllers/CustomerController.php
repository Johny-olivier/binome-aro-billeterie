<?php
namespace app\controllers;

use flight\Engine;
use Flight;
use app\models\CustomerModel;

class CustomerController {
    protected Engine $app;

    public function __construct($app) {
        $this->app = $app;
    }

    public function index() {
        $search = Flight::request()->query->search ?? '';
        $customerModel = new CustomerModel(Flight::db());
        $clients = $customerModel->getAll($search);
        
        Flight::render('customers/list', [
            'clients' => $clients, 
            'search' => $search
        ]);
    }

    public function create() {
        Flight::render('customers/form', ['client' => null]);
    }

    public function store() {
        $customerModel = new CustomerModel(Flight::db());
        $customerModel->create([
            'name' => Flight::request()->data->name,
            'phone' => Flight::request()->data->phone,
            'email' => Flight::request()->data->email
        ]);
        Flight::redirect('/admin/customers');
    }

    public function show($id) {
        $customerModel = new CustomerModel(Flight::db());
        $client = $customerModel->getById($id);
        
        if (!$client) {
            Flight::redirect('/404');
        }
        
        Flight::render('customers/detail', ['client' => $client]);
    }

    public function edit($id) {
        $customerModel = new CustomerModel(Flight::db());
        $client = $customerModel->getById($id);
        
        if (!$client) {
            Flight::redirect('/404');
        }
        
        Flight::render('customers/form', ['client' => $client]);
    }

    public function update($id) {
        $customerModel = new CustomerModel(Flight::db());
        $customerModel->update($id, [
            'name' => Flight::request()->data->name,
            'phone' => Flight::request()->data->phone,
            'email' => Flight::request()->data->email
        ]);
        Flight::redirect('/admin/customers');
    }

    public function delete($id) {
        // Vérification des droits (Autorisation)
        if (!in_array($_SESSION['user_role'], ['gestionnaire', 'administrateur'])) {
            Flight::redirect('/403');
            exit;
        }
        
        $customerModel = new CustomerModel(Flight::db());
        $customerModel->delete($id);
        Flight::redirect('/admin/customers');
    }
}