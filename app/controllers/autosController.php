<?php
require_once __DIR__ . '/../../core/ApiClient.php';
require_once __DIR__ . '/../../config/app.php';

class AutosController {
    private $apiClient;
    
    public function __construct() {
        $this->apiClient = new ApiClient();
    }
    
    public function index() {
        $response = $this->apiClient->get('/api/autos/');
        $autos = $response['data'] ?? [];
        
        require __DIR__ . '/../views/autos/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ID_MODELO' => $_POST['id_modelo'],
                'VID' => $_POST['vid'],
                'COLOR' => $_POST['color'],
                'KILOMETRAJE' => $_POST['kilometraje'],
                'ESTADO' => $_POST['estado'],
                'DISPONIBILIDAD' => $_POST['disponibilidad'],
                'PRECIO_LISTA' => $_POST['precio_lista']
            ];
            
            $this->apiClient->post('/api/autos/', $data);
            header('Location: ' . url('autos'));
            exit;
        }
        
        // Obtener modelos y marcas para el select
        $responseModelos = $this->apiClient->get('/api/modelos/');
        $modelos = $responseModelos['data'] ?? [];
        $responseMarcas = $this->apiClient->get('/api/marcas/');
        $marcas = $responseMarcas['data'] ?? [];
        
        require __DIR__ . '/../views/autos/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ID_MODELO' => $_POST['id_modelo'],
                'VID' => $_POST['vid'],
                'COLOR' => $_POST['color'],
                'KILOMETRAJE' => $_POST['kilometraje'],
                'ESTADO' => $_POST['estado'],
                'DISPONIBILIDAD' => $_POST['disponibilidad'],
                'PRECIO_LISTA' => $_POST['precio_lista']
            ];
            
            $this->apiClient->put('/api/autos/?id=' . $id, $data);
            header('Location: ' . url('autos'));
            exit;
        }
        
        $response = $this->apiClient->get('/api/autos/?id=' . $id);
        $auto = $response['data'] ?? null;
        
        // Obtener modelos para el select
        $responseModelos = $this->apiClient->get('/api/modelos/');
        $modelos = $responseModelos['data'] ?? [];
        $responseMarcas = $this->apiClient->get('/api/marcas/');
        $marcas = $responseMarcas['data'] ?? [];
        
        require __DIR__ . '/../views/autos/edit.php';
    }
    
    public function delete($id) {
        $this->apiClient->delete('/api/autos/?id=' . $id);
        header('Location: ' . url('autos'));
        exit;
    }
}
?>