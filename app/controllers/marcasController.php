<?php
require_once __DIR__ . '/../../core/ApiClient.php';
require_once __DIR__ . '/../../config/app.php';

class MarcasController {
    private $apiClient;
    
    public function __construct() {
        $this->apiClient = new ApiClient();
    }
    
    public function index() {
        $response = $this->apiClient->get('/api/marcas/');
        $marcas = $response['data'] ?? [];
        
        require __DIR__ . '/../views/marcas/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'NOMBRE' => $_POST['nombre']
            ];
            
            $this->apiClient->post('/api/marcas/', $data);
            header('Location: ' . url('marcas'));
            exit;
        }
        
        require __DIR__ . '/../views/marcas/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'NOMBRE' => $_POST['nombre']
            ];
            
            $this->apiClient->put('/api/marcas/?id=' . $id, $data);
            header('Location: ' . url('marcas'));
            exit;
        }
        
        $response = $this->apiClient->get('/api/marcas/?id=' . $id);
        $marca = $response['data'] ?? null;
        
        require __DIR__ . '/../views/marcas/edit.php';
    }
    
    public function delete($id) {
        $this->apiClient->delete('/api/marcas/?id=' . $id);
        header('Location: ' . url('marcas'));
        exit;
    }
}
?>