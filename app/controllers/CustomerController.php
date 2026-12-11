<?php

namespace app\controllers;

use app\models\CustomerModel;
use app\models\OrderModel;
use flight\Engine;
use Flight;

class CustomerController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        $search = trim((string) (Flight::request()->query->search ?? ''));
        $sort = (string) (Flight::request()->query->sort ?? 'name');
        $direction = (string) (Flight::request()->query->direction ?? 'asc');
        $page = max(1, (int) (Flight::request()->query->page ?? 1));
        $trash = is_manager() && (int) (Flight::request()->query->corbeille ?? 0) === 1;

        $model = new CustomerModel(Flight::db());
        $total = $model->count($search, $trash);
        $pagination = paginate($total, $page, 8);
        $customers = $model->paginate(
            $search,
            $sort,
            $direction,
            $pagination['per_page'],
            $pagination['offset'],
            $trash
        );

        page('customers/list', [
            'page_title' => 'Clients',
            'active' => 'customers',
            'breadcrumbs' => [
                ['label' => 'Clients', 'url' => '/admin/customers'],
                ['label' => $trash ? 'Corbeille' : 'Liste'],
            ],
            'clients' => $customers,
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
            'trash' => $trash,
            'pagination' => $pagination,
        ]);
    }

    public function create(): void
    {
        page('customers/form', [
            'page_title' => 'Nouveau client',
            'active' => 'customers',
            'breadcrumbs' => [
                ['label' => 'Clients', 'url' => '/admin/customers'],
                ['label' => 'Nouveau client'],
            ],
            'client' => null,
            'values' => ['name' => '', 'phone' => '', 'email' => ''],
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        csrf_check();
        $data = $this->validatedData();
        if ($data['errors'] !== []) {
            Flight::response()->status(422);
            page('customers/form', [
                'page_title' => 'Nouveau client',
                'active' => 'customers',
                'breadcrumbs' => [
                    ['label' => 'Clients', 'url' => '/admin/customers'],
                    ['label' => 'Nouveau client'],
                ],
                'client' => null,
                'values' => $data['values'],
                'errors' => $data['errors'],
            ]);
            return;
        }

        $model = new CustomerModel(Flight::db());
        $id = $model->create($data['values']);
        audit('customer_created', 'customer', $id, 'Client créé : ' . $data['values']['name']);
        flash('success', 'Le client « ' . $data['values']['name'] . ' » a été créé.');
        Flight::redirect('/admin/customers/' . $id);
    }

    public function show($id): void
    {
        $model = new CustomerModel(Flight::db());
        $client = $model->getById((int) $id, is_manager());

        if ($client === null || (!empty($client['deleted_at']) && !is_manager())) {
            $this->notFound();
            return;
        }

        $orderModel = new OrderModel(Flight::db());
        $onlyUserId = is_manager() ? null : (int) current_user()['id'];
        page('customers/detail', [
            'page_title' => $client['name'],
            'active' => 'customers',
            'breadcrumbs' => [
                ['label' => 'Clients', 'url' => '/admin/customers'],
                ['label' => $client['name']],
            ],
            'client' => $client,
            'commandes' => $orderModel->forCustomer((int) $client['id'], 8, $onlyUserId),
            'stats' => $orderModel->customerStats((int) $client['id'], $onlyUserId),
        ]);
    }

    public function edit($id): void
    {
        $model = new CustomerModel(Flight::db());
        $client = $model->getById((int) $id);
        if ($client === null) {
            $this->notFound();
            return;
        }

        page('customers/form', [
            'page_title' => 'Modifier ' . $client['name'],
            'active' => 'customers',
            'breadcrumbs' => [
                ['label' => 'Clients', 'url' => '/admin/customers'],
                ['label' => $client['name'], 'url' => '/admin/customers/' . $client['id']],
                ['label' => 'Modifier'],
            ],
            'client' => $client,
            'values' => [
                'name' => $client['name'],
                'phone' => $client['phone'] ?? '',
                'email' => $client['email'] ?? '',
            ],
            'errors' => [],
        ]);
    }

    public function update($id): void
    {
        csrf_check();
        $model = new CustomerModel(Flight::db());
        $client = $model->getById((int) $id);
        if ($client === null) {
            $this->notFound();
            return;
        }

        $data = $this->validatedData();
        if ($data['errors'] !== []) {
            Flight::response()->status(422);
            page('customers/form', [
                'page_title' => 'Modifier ' . $client['name'],
                'active' => 'customers',
                'breadcrumbs' => [
                    ['label' => 'Clients', 'url' => '/admin/customers'],
                    ['label' => $client['name'], 'url' => '/admin/customers/' . $client['id']],
                    ['label' => 'Modifier'],
                ],
                'client' => $client,
                'values' => $data['values'],
                'errors' => $data['errors'],
            ]);
            return;
        }

        $model->update((int) $id, $data['values']);
        audit('customer_updated', 'customer', (int) $id, 'Client modifié : ' . $data['values']['name']);
        flash('success', 'Le client « ' . $data['values']['name'] . ' » a été mis à jour.');
        Flight::redirect('/admin/customers/' . $id);
    }

    public function deleteConfirm($id): void
    {
        require_manager();
        $model = new CustomerModel(Flight::db());
        $client = $model->getById((int) $id);
        if ($client === null) {
            $this->notFound();
            return;
        }

        page('confirm', [
            'page_title' => 'Supprimer ' . $client['name'],
            'active' => 'customers',
            'breadcrumbs' => [
                ['label' => 'Clients', 'url' => '/admin/customers'],
                ['label' => $client['name'], 'url' => '/admin/customers/' . $client['id']],
                ['label' => 'Supprimer'],
            ],
            'titre' => 'Supprimer ce client ?',
            'message' => 'Le client « ' . $client['name'] . ' » sera placé dans la corbeille. Ses commandes passées restent conservées dans l’historique.',
            'action' => '/admin/customers/' . $client['id'] . '/delete',
            'label_action' => 'Supprimer le client',
            'danger' => true,
            'retour' => '/admin/customers/' . $client['id'],
        ]);
    }

    public function delete($id): void
    {
        require_manager();
        csrf_check();
        $model = new CustomerModel(Flight::db());
        $client = $model->getById((int) $id);
        if ($client === null) {
            $this->notFound();
            return;
        }

        $model->softDelete((int) $id);
        audit('customer_deleted', 'customer', (int) $id, 'Client placé dans la corbeille : ' . $client['name']);
        flash('success', 'Le client « ' . $client['name'] . ' » a été placé dans la corbeille.');
        Flight::redirect('/admin/customers');
    }

    public function restore($id): void
    {
        require_manager();
        csrf_check();
        $model = new CustomerModel(Flight::db());
        $client = $model->getById((int) $id, true);
        if ($client === null || empty($client['deleted_at'])) {
            $this->notFound();
            return;
        }

        $model->restore((int) $id);
        audit('customer_restored', 'customer', (int) $id, 'Client restauré : ' . $client['name']);
        flash('success', 'Le client « ' . $client['name'] . ' » a été restauré.');
        Flight::redirect('/admin/customers/' . $id);
    }

    public function purgeConfirm($id): void
    {
        require_admin();
        $model = new CustomerModel(Flight::db());
        $client = $model->getById((int) $id, true);
        if ($client === null) {
            $this->notFound();
            return;
        }
        if ($model->hasOrders((int) $id)) {
            flash('error', 'Impossible de supprimer définitivement ce client : des commandes y sont rattachées.');
            Flight::redirect('/admin/customers?corbeille=1');
            return;
        }

        page('confirm', [
            'page_title' => 'Supprimer définitivement ' . $client['name'],
            'active' => 'customers',
            'breadcrumbs' => [
                ['label' => 'Clients', 'url' => '/admin/customers'],
                ['label' => 'Corbeille', 'url' => '/admin/customers?corbeille=1'],
                ['label' => 'Suppression définitive'],
            ],
            'titre' => 'Suppression définitive',
            'message' => 'Cette action est irréversible. Le client « ' . $client['name'] . ' » sera effacé de la base.',
            'action' => '/admin/customers/' . $client['id'] . '/purge',
            'label_action' => 'Supprimer définitivement',
            'danger' => true,
            'retour' => '/admin/customers?corbeille=1',
        ]);
    }

    public function purge($id): void
    {
        require_admin();
        csrf_check();
        $model = new CustomerModel(Flight::db());
        $client = $model->getById((int) $id, true);
        if ($client === null) {
            $this->notFound();
            return;
        }
        if ($model->hasOrders((int) $id)) {
            flash('error', 'Impossible de supprimer définitivement ce client : des commandes y sont rattachées.');
            Flight::redirect('/admin/customers?corbeille=1');
            return;
        }

        $model->forceDelete((int) $id);
        audit('customer_purged', 'customer', (int) $id, 'Client supprimé définitivement : ' . $client['name']);
        flash('success', 'Le client « ' . $client['name'] . ' » a été supprimé définitivement.');
        Flight::redirect('/admin/customers?corbeille=1');
    }

    private function validatedData(): array
    {
        $values = [
            'name' => post_string('name'),
            'phone' => post_string('phone'),
            'email' => post_string('email'),
        ];
        $errors = [];
        $length = mb_strlen($values['name']);
        if ($length < 2 || $length > 100) {
            $errors['name'] = 'Le nom doit contenir entre 2 et 100 caractères.';
        }
        if ($values['phone'] !== '' && !preg_match('/^[0-9 +().-]{6,30}$/', $values['phone'])) {
            $errors['phone'] = 'Saisissez un numéro de téléphone valide (6 à 30 caractères).';
        }
        if ($values['email'] !== '' && !is_valid_email($values['email'])) {
            $errors['email'] = 'Saisissez une adresse e-mail valide.';
        }
        if (mb_strlen($values['email']) > 190) {
            $errors['email'] = 'L’adresse e-mail est trop longue.';
        }

        return ['values' => $values, 'errors' => $errors];
    }

    private function notFound(): void
    {
        Flight::response()->status(404);
        page('errors/404', [
            'page_title' => 'Client introuvable',
            'message' => 'Ce client n’existe pas ou a été supprimé.',
        ]);
    }
}
