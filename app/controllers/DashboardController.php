<?php

namespace app\controllers;

use app\models\OrderModel;
use app\models\PreferenceModel;
use app\models\ProductModel;
use DateTimeImmutable;
use flight\Engine;
use Flight;

class DashboardController
{
    protected Engine $app;

    public function __construct($app)
    {
        $this->app = $app;
    }

    public function index(): void
    {
        require_manager();

        $period = (string) (Flight::request()->query->periode ?? '7j');
        $periods = [
            'jour' => 'Aujourd’hui',
            '7j' => '7 derniers jours',
            '30j' => '30 derniers jours',
            'mois' => 'Ce mois-ci',
        ];
        if (!isset($periods[$period])) {
            $period = '7j';
        }

        $today = new DateTimeImmutable('today');
        switch ($period) {
            case 'jour':
                $from = $today;
                break;
            case '30j':
                $from = $today->modify('-29 days');
                break;
            case 'mois':
                $from = $today->modify('first day of this month');
                break;
            default:
                $from = $today->modify('-6 days');
                break;
        }
        $to = $today;

        $model = new OrderModel(Flight::db());
        $preferences = (new PreferenceModel(Flight::db()))->get((int) current_user()['id']);
        $notificationsEnabled = (bool) $preferences['notifications_enabled'];
        $summary = $model->summary($from->format('Y-m-d'), $to->format('Y-m-d'));
        $todaySummary = $model->summary($today->format('Y-m-d'), $today->format('Y-m-d'));
        $daily = $model->dailyRevenue($from->format('Y-m-d'), $to->format('Y-m-d'));

        $byDay = [];
        foreach ($daily as $row) {
            $byDay[$row['day']] = [
                'revenue' => (float) $row['revenue'],
                'orders' => (int) $row['orders_count'],
            ];
        }

        $chart = [];
        $cursor = $from;
        while ($cursor <= $to) {
            $key = $cursor->format('Y-m-d');
            $chart[] = [
                'day' => $key,
                'label' => $cursor->format('d/m'),
                'revenue' => $byDay[$key]['revenue'] ?? 0.0,
                'orders' => $byDay[$key]['orders'] ?? 0,
            ];
            $cursor = $cursor->modify('+1 day');
        }

        $maxRevenue = 0.0;
        foreach ($chart as $point) {
            $maxRevenue = max($maxRevenue, $point['revenue']);
        }

        page('dashboard/index', [
            'page_title' => 'Tableau de bord',
            'active' => 'dashboard',
            'breadcrumbs' => [['label' => 'Tableau de bord']],
            'period' => $period,
            'periods' => $periods,
            'period_label' => $periods[$period],
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'summary' => $summary,
            'today_summary' => $todaySummary,
            'pending_count' => $model->pendingCount(),
            'pending_orders' => $model->pending(6),
            'chart' => $chart,
            'max_revenue' => $maxRevenue,
            'notifications_enabled' => $notificationsEnabled,
            'stock_bas' => $notificationsEnabled ? (new ProductModel(Flight::db()))->lowStock() : [],
            'commandes_retard' => $notificationsEnabled ? $model->lateOrders() : [],
        ]);
    }
}
