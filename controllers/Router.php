<?php
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/ClassController.php';
require_once __DIR__ . '/SubjectController.php';
require_once __DIR__ . '/MaintenanceController.php';
require_once __DIR__ . '/ListController.php';

class Router {
    public function route(): void {
        $page   = $_GET['page']   ?? 'home';
        $action = $_GET['action'] ?? 'index';
        $sub    = $_GET['sub']    ?? '';

        switch ($page) {
            case 'karbantartas':
                $ctrl = new MaintenanceController();
                $ctrl->handle($action, $sub);
                break;

            case 'szures':
                $ctrl = new ListController();
                $ctrl->handle($action);
                break;

            default:
                require_once __DIR__ . '/../views/HomeView.php';
                renderHome();
                break;
        }
    }
}
