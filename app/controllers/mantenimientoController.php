<?php
require_once __DIR__ . '/../../core/ApiClient.php';
require_once __DIR__ . '/../../config/app.php';

class MantenimientoController {
    private $apiClient;
    
    public function __construct() {
        $this->apiClient = new ApiClient();
    }
    
    public function index() {
        $response = $this->apiClient->get('/api/mantenimiento/');
        $mantenimientos = $response['data'] ?? [];
        
        require __DIR__ . '/../views/mantenimiento/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ID_AUTO' => $_POST['id_auto'],
                'DESCRIPCION' => $_POST['descripcion'],
                'FECHA_MANTENIMIENTO' => $_POST['fecha_mantenimiento'],
                'COSTO' => $_POST['costo']
            ];
            
            $this->apiClient->post('/api/mantenimiento/', $data);
            header('Location: ' . url('mantenimiento'));
            exit;
        }

        // Obtener autos para el select
        $responseAutos = $this->apiClient->get('/api/autos/');
        $autos = $responseAutos['data'] ?? [];
        require __DIR__ . '/../views/mantenimiento/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ID_AUTO' => $_POST['id_auto'],
                'DESCRIPCION' => $_POST['descripcion'],
                'FECHA_MANTENIMIENTO' => $_POST['fecha_mantenimiento'],
                'COSTO' => $_POST['costo']
            ];
            
            $this->apiClient->put('/api/mantenimiento/?id=' . $id, $data);
            header('Location: ' . url('mantenimiento'));
            exit;
        }
        
        $response = $this->apiClient->get('/api/mantenimiento/?id=' . $id);
        $mantenimiento = $response['data'] ?? null;

        // Obtener autos para el select
        $responseAutos = $this->apiClient->get('/api/autos/');
        $autos = $responseAutos['data'] ?? [];
        
        require __DIR__ . '/../views/mantenimiento/edit.php';
    }
    
    public function delete($id) {
        $this->apiClient->delete('/api/mantenimiento/?id=' . $id);
        header('Location: ' . url('mantenimiento'));
        exit;
    }
}
?>