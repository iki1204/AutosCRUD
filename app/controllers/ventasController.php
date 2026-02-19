<?php
require_once __DIR__ . '/../../core/ApiClient.php';
require_once __DIR__ . '/../../config/app.php';

class VentasController {
    private $apiClient;
    
    public function __construct() {
        $this->apiClient = new ApiClient();
    }
    
    public function index() {
        $response = $this->apiClient->get('/api/ventas/');
        $ventas = $response['data'] ?? [];
        
        require __DIR__ . '/../views/ventas/index.php';
    }
    
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ID_AUTO' => $_POST['id_auto'],
                'ID_CLIENTE' => $_POST['id_cliente'],
                'ID_EMPLEADO' => $_POST['id_empleado'],
                'FECHA_VENTA' => $_POST['fecha_venta'],
                'PRECIO_FINAL' => $_POST['precio_final'],
                'METODO_PAGO' => $_POST['metodo_pago']
            ];
            
            $this->apiClient->post('/api/ventas/', $data);
            header('Location: ' . url('ventas'));
            exit;
        }
        
        // Obtener datos para los selects
        $responseAutos = $this->apiClient->get('/api/autos/');
        $autos = $responseAutos['data'] ?? [];
        
        $responseClientes = $this->apiClient->get('/api/clientes/');
        $clientes = $responseClientes['data'] ?? [];
        
        $responseEmpleados = $this->apiClient->get('/api/empleados/');
        $empleados = $responseEmpleados['data'] ?? [];
        
        require __DIR__ . '/../views/ventas/create.php';
    }
    
    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'ID_AUTO' => $_POST['id_auto'],
                'ID_CLIENTE' => $_POST['id_cliente'],
                'ID_EMPLEADO' => $_POST['id_empleado'],
                'FECHA_VENTA' => $_POST['fecha_venta'],
                'PRECIO_FINAL' => $_POST['precio_final'],
                'METODO_PAGO' => $_POST['metodo_pago']
            ];
            
            $this->apiClient->put('/api/ventas/?id=' . $id, $data);
            header('Location: ' . url('ventas'));
            exit;
        }
        
        $response = $this->apiClient->get('/api/ventas/?id=' . $id);
        $venta = $response['data'] ?? null;
        
        // Obtener datos para los selects
        $responseAutos = $this->apiClient->get('/api/autos/');
        $autos = $responseAutos['data'] ?? [];
        
        $responseClientes = $this->apiClient->get('/api/clientes/');
        $clientes = $responseClientes['data'] ?? [];
        
        $responseEmpleados = $this->apiClient->get('/api/empleados/');
        $empleados = $responseEmpleados['data'] ?? [];
        
        require __DIR__ . '/../views/ventas/edit.php';
    }
    
    public function delete($id) {
        $this->apiClient->delete('/api/ventas/?id=' . $id);
        header('Location: ' . url('ventas'));
        exit;
    }
}
?>