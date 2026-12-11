<?php

namespace app\controllers;

use app\models\AuditLogModel;
use app\models\UserModel;
use flight\Engine;
use Flight;

class JournalController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        require_admin();

        $filters = [
            'action' => trim((string) (Flight::request()->query->action ?? '')),
            'user_id' => (int) (Flight::request()->query->utilisateur ?? 0),
            'date_from' => (string) (Flight::request()->query->du ?? ''),
            'date_to' => (string) (Flight::request()->query->au ?? ''),
        ];
        $page = max(1, (int) (Flight::request()->query->page ?? 1));

        $model = new AuditLogModel(Flight::db());
        $pagination = paginate($model->count($filters), $page, 15);
        $entries = $model->paginate($filters, $pagination['per_page'], $pagination['offset']);

        page('journal/index', [
            'page_title' => 'Journal des actions',
            'active' => 'journal',
            'breadcrumbs' => [['label' => 'Journal']],
            'entrees' => $entries,
            'filters' => $filters,
            'pagination' => $pagination,
            'actions' => $model->actions(),
            'utilisateurs' => (new UserModel(Flight::db()))->all(),
        ]);
    }
}
