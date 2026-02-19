<?php
require_once __DIR__ . '/../../core/ApiClient.php';
require_once __DIR__ . '/../../config/app.php';

class ModelosController {
    private $apiClient;
    
    public function __construct() {
        $this->apiClient = new ApiClient();
    }
    
    public function index() {
        $response = $this->apiClient->get('/api/modelos/');
        $modelos = $response['data'] ?? [];
        
        require __DIR__ . '/../views/modelos/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ID_MARCA' => $_POST['id_marca'],
                'NOMBRE' => $_POST['nombre'],
                'ANIO_LANZAMIENTO' => $_POST['anio_lanzamiento']
            ];
            
            $this->apiClient->post('/api/modelos/', $data);
            header('Location: ' . url('modelos'));
            exit;
        }
        
        // Obtener marcas para el select
        $responseMarcas = $this->apiClient->get('/api/marcas/');
        $marcas = $responseMarcas['data'] ?? [];
        
        require __DIR__ . '/../views/modelos/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ID_MARCA' => $_POST['id_marca'],
                'NOMBRE' => $_POST['nombre'],
                'ANIO_LANZAMIENTO' => $_POST['anio_lanzamiento']
            ];
            
            $this->apiClient->put('/api/modelos/?id=' . $id, $data);
            header('Location: ' . url('modelos'));
            exit;
        }
        
        $response = $this->apiClient->get('/api/modelos/?id=' . $id);
        $modelo = $response['data'] ?? null;
        
        // Obtener marcas para el select
        $responseMarcas = $this->apiClient->get('/api/marcas/');
        $marcas = $responseMarcas['data'] ?? [];
        
        require __DIR__ . '/../views/modelos/edit.php';
    }
    
    public function delete($id) {
        $this->apiClient->delete('/api/modelos/?id=' . $id);
        header('Location: ' . url('modelos'));
        exit;
    }
}
?>