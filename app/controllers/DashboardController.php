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
        // --- SÉCURITÉ : Vérification du rôle ---
        if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], ['gestionnaire', 'administrateur'])) {
            Flight::redirect('/403');
            exit;
        }

        $db = Flight::db();
        
        $caJour = 0;
        $commandesEnCours = 0;
        $ventesCategories = [];

        // On entoure les requêtes d'un try/catch pour éviter un crash 
        // si les tables de commandes n'existent pas encore (partie du binôme B).
        try {
            // 1. Chiffre d'affaires du jour
            $caJourQuery = $db->query("
                SELECT SUM(ol.quantity * ol.unit_price) as total 
                FROM orders o 
                JOIN order_lines ol ON o.id = ol.order_id 
                WHERE DATE(o.order_date) = DATE('now')
            ");
            $caJour = $caJourQuery->fetch()['total'] ?? 0;

            // 2. Nombre de commandes en cours
            $commandesEnCoursQuery = $db->query("
                SELECT COUNT(*) as total 
                FROM orders 
                WHERE status = 'en cours'
            ");
            $commandesEnCours = $commandesEnCoursQuery->fetch()['total'];

            // 3. Ventes par catégorie pour le graphique
            $ventesCategoriesQuery = $db->query("
                SELECT c.name as category, SUM(ol.quantity * ol.unit_price) as total
                FROM order_lines ol
                JOIN products p ON ol.product_id = p.id
                JOIN categories c ON p.category_id = c.id
                GROUP BY c.name
            ");
            $ventesCategories = $ventesCategoriesQuery->fetchAll();

        } catch (\PDOException $e) {
            // En cas d'erreur (tables manquantes), on garde les valeurs par défaut
            // et on continue, au lieu de faire planter la page.
            $caJour = 0;
            $commandesEnCours = 0;
            $ventesCategories = [];
        }

        Flight::render('dashboard/index', [
            'caJour' => $caJour,
            'commandesEnCours' => $commandesEnCours,
            'ventesCategories' => json_encode($ventesCategories)
        ]);
    }
}