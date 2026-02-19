<?php
require_once __DIR__ . '/../../core/ApiClient.php';
require_once __DIR__ . '/../../config/app.php';

class ClientesController {
    private $apiClient;
    
    public function __construct() {
        $this->apiClient = new ApiClient();
    }
    
    public function index() {
        $response = $this->apiClient->get('/api/clientes/');
        $clientes = $response['data'] ?? [];
        
        require __DIR__ . '/../views/clientes/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'CEDULA' => $_POST['cedula'],
                'NOMBRE' => $_POST['nombre'],
                'APELLIDO' => $_POST['apellido'],
                'CORREO' => $_POST['correo'],
                'DIRECCION' => $_POST['direccion'],
                'TELEFONO' => $_POST['telefono']
            ];
            
            $this->apiClient->post('/api/clientes/', $data);
            header('Location: ' . url('clientes'));
            exit;
        }
        
        require __DIR__ . '/../views/clientes/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'CEDULA' => $_POST['cedula'],
                'NOMBRE' => $_POST['nombre'],
                'APELLIDO' => $_POST['apellido'],
                'CORREO' => $_POST['correo'],
                'DIRECCION' => $_POST['direccion'],
                'TELEFONO' => $_POST['telefono']
            ];
            
            $this->apiClient->put('/api/clientes/?id=' . $id, $data);
            header('Location: ' . url('clientes'));
            exit;
        }
        
        $response = $this->apiClient->get('/api/clientes/?id=' . $id);
        $cliente = $response['data'] ?? null;
        
        require __DIR__ . '/../views/clientes/edit.php';
    }
    
    public function delete($id) {
        $this->apiClient->delete('/api/clientes/?id=' . $id);
        header('Location: ' . url('clientes'));
        exit;
    }
}
?>