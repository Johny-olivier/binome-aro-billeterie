<?php
namespace app\controllers;

use flight\Engine;
use Flight;

class DashboardController {
    protected Engine $app;

    public function __construct($app) {
        $this->app = $app;
    }

    public function index() {
        $db = Flight::db();
        
        // CA du jour
        $caJourQuery = $db->query("
            SELECT SUM(ol.quantity * ol.unit_price) as total 
            FROM orders o 
            JOIN order_lines ol ON o.id = ol.order_id 
            WHERE DATE(o.order_date) = DATE('now')
        ");
        $caJour = $caJourQuery->fetch()['total'] ?? 0;

        // Nombre de commandes en cours
        $commandesEnCoursQuery = $db->query("SELECT COUNT(*) as total FROM orders WHERE status = 'en cours'");
        $commandesEnCours = $commandesEnCoursQuery->fetch()['total'];

        // Ventes par catégorie (pour le graphique)
        $ventesCategoriesQuery = $db->query("
            SELECT c.name as category, SUM(ol.quantity * ol.unit_price) as total
            FROM order_lines ol
            JOIN products p ON ol.product_id = p.id
            JOIN categories c ON p.category_id = c.id
            GROUP BY c.name
        ");
        $ventesCategories = $ventesCategoriesQuery->fetchAll();

        Flight::render('dashboard/index', [
            'caJour' => $caJour,
            'commandesEnCours' => $commandesEnCours,
            'ventesCategories' => json_encode($ventesCategories)
        ]);
    }
}