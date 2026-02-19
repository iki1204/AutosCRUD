<?php
require_once __DIR__ . '/../../core/ApiClient.php';
require_once __DIR__ . '/../../config/app.php';

class EmpleadosController {
    private $apiClient;
    
    public function __construct() {
        $this->apiClient = new ApiClient();
    }
    
    public function index() {
        $response = $this->apiClient->get('/api/empleados/');
        $empleados = $response['data'] ?? [];
        
        require __DIR__ . '/../views/empleados/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'NOMBRE' => $_POST['nombre'],
                'APELLIDO' => $_POST['apellido'],
                'CARGO' => $_POST['cargo'],
                'FECHA_DE_INGRESO' => $_POST['fecha_de_ingreso']
            ];
            
            $this->apiClient->post('/api/empleados/', $data);
            header('Location: ' . url('empleados'));
            exit;
        }
        
        require __DIR__ . '/../views/empleados/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'NOMBRE' => $_POST['nombre'],
                'APELLIDO' => $_POST['apellido'],
                'CARGO' => $_POST['cargo'],
                'FECHA_DE_INGRESO' => $_POST['fecha_de_ingreso']
            ];
            
            $this->apiClient->put('/api/empleados/?id=' . $id, $data);
            header('Location: ' . url('empleados'));
            exit;
        }
        
        $response = $this->apiClient->get('/api/empleados/?id=' . $id);
        $empleado = $response['data'] ?? null;
        
        require __DIR__ . '/../views/empleados/edit.php';
    }
    
    public function delete($id) {
        $this->apiClient->delete('/api/empleados/?id=' . $id);
        header('Location: ' . url('empleados'));
        exit;
    }
}
?>