<?php
require_once BASE_PATH . '/Models/MonitoringModel.php';
class DashboardController {
    private MonitoringModel $model;
    public function __construct() {
        $this->model = new MonitoringModel();
    }
    public function index(): void {
        $userId  = (int)$_SESSION['user_id'];
        $total   = $this->model->countByUser($userId);
        $aman    = $this->model->countByUserAndStatus($userId, 'Aman');
        $waspada = $this->model->countByUserAndStatus($userId, 'Waspada');
        $bahaya  = $this->model->countByUserAndStatus($userId, 'Bahaya');
        $latest  = $this->model->getLatestByUser($userId, 5);
        require_once BASE_PATH . '/Views/dashboard/index.php';
    }
}
