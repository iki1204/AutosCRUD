<?php
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../config/app.php';

class HomeController {
    private $db;
    
    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $database = new Database();
        $this->db = $database->connectFromSession();

        if ($this->db === false) {
            header('Location: ' . url('login'));
            exit;
        }
    }
    
    public function index() {
        $stats = $this->getStatistics();
        $recentSales = $this->getRecentSales();
        $availableCars = $this->getAvailableCars();
        
        require __DIR__ . '/../views/home/dashboard.php';
    }
    
    private function getStatistics() {
        $stats = [
            'total_cars' => 0,
            'available_cars' => 0,
            'total_clients' => 0,
            'total_employees' => 0,
            'total_sales' => 0,
            'total_revenue' => 0,
            'monthly_sales' => 0,
            'monthly_revenue' => 0
        ];
        
        try {
            // Total de autos
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM autos");
            $stats['total_cars'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Autos disponibles
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM autos WHERE DISPONIBILIDAD = 'Disponible'");
            $stats['available_cars'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Total de clientes
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM clientes");
            $stats['total_clients'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Total de empleados
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM empleados");
            $stats['total_employees'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Total de ventas
            $stmt = $this->db->query("SELECT COUNT(*) as total FROM ventas");
            $stats['total_sales'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
            
            // Ingresos totales (solo si no es DEV)
            if (!$_SESSION['permissions']['hide_sensitive']) {
                $stmt = $this->db->query("SELECT SUM(PRECIO_FINAL) as total FROM ventas");
                $stats['total_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
                
                // Ventas del mes
                $stmt = $this->db->query("SELECT COUNT(*) as total FROM ventas WHERE MONTH(FECHA_VENTA) = MONTH(CURRENT_DATE()) AND YEAR(FECHA_VENTA) = YEAR(CURRENT_DATE())");
                $stats['monthly_sales'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
                
                // Ingresos del mes
                $stmt = $this->db->query("SELECT SUM(PRECIO_FINAL) as total FROM ventas WHERE MONTH(FECHA_VENTA) = MONTH(CURRENT_DATE()) AND YEAR(FECHA_VENTA) = YEAR(CURRENT_DATE())");
                $stats['monthly_revenue'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
            }
        } catch(PDOException $e) {
            // Si hay error de permisos, mantener valores en 0
        }
        
        return $stats;
    }
    
    private function getRecentSales() {
        try {
            if ($_SESSION['permissions']['hide_sensitive']) {
                // DEV: sin precios
                $stmt = $this->db->query("
                    SELECT v.ID_VENTA, v.FECHA_VENTA, 
                           CONCAT(c.NOMBRE, ' ', c.APELLIDO) as cliente,
                           CONCAT(ma.NOMBRE, ' ', mo.NOMBRE) as auto,
                           CONCAT(e.NOMBRE, ' ', e.APELLIDO) as empleado
                    FROM ventas v
                    JOIN clientes c ON v.ID_CLIENTE = c.ID_CLIENTE
                    JOIN autos a ON v.ID_AUTO = a.ID_AUTO
                    JOIN modelo mo ON a.ID_MODELO = mo.ID_MODELO
                    JOIN marcas ma ON mo.ID_MARCA = ma.ID_MARCA
                    JOIN empleados e ON v.ID_EMPLEADO = e.ID_EMPLEADO
                    ORDER BY v.FECHA_VENTA DESC
                    LIMIT 5
                ");
            } else {
                // ADMIN/SUPERVISOR: con precios
                $stmt = $this->db->query("
                    SELECT v.ID_VENTA, v.FECHA_VENTA, v.PRECIO_FINAL,
                           CONCAT(c.NOMBRE, ' ', c.APELLIDO) as cliente,
                           CONCAT(ma.NOMBRE, ' ', mo.NOMBRE, ' ', a.VID) as auto,
                           CONCAT(e.NOMBRE, ' ', e.APELLIDO) as empleado
                    FROM ventas v
                    JOIN clientes c ON v.ID_CLIENTE = c.ID_CLIENTE
                    JOIN autos a ON v.ID_AUTO = a.ID_AUTO
                    JOIN modelo mo ON a.ID_MODELO = mo.ID_MODELO
                    JOIN marcas ma ON mo.ID_MARCA = ma.ID_MARCA
                    JOIN empleados e ON v.ID_EMPLEADO = e.ID_EMPLEADO
                    ORDER BY v.FECHA_VENTA DESC
                    LIMIT 5
                ");
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            return [];
        }
    }
    
    private function getAvailableCars() {
        try {
            if ($_SESSION['permissions']['hide_sensitive']) {
                // DEV: sin precios
                $stmt = $this->db->query("
                    SELECT a.ID_AUTO, a.COLOR,
                           CONCAT(ma.NOMBRE, ' ', mo.NOMBRE) as modelo
                    FROM autos a
                    JOIN modelo mo ON a.ID_MODELO = mo.ID_MODELO
                    JOIN marcas ma ON mo.ID_MARCA = ma.ID_MARCA
                    WHERE a.DISPONIBILIDAD = 'Disponible'
                    LIMIT 6
                ");
            } else {
                // ADMIN/SUPERVISOR: con precios
                $stmt = $this->db->query("
                    SELECT a.ID_AUTO, a.COLOR, a.PRECIO_LISTA,
                           CONCAT(ma.NOMBRE, ' ', mo.NOMBRE) as modelo
                    FROM autos a
                    JOIN modelo mo ON a.ID_MODELO = mo.ID_MODELO
                    JOIN marcas ma ON mo.ID_MARCA = ma.ID_MARCA
                    WHERE a.DISPONIBILIDAD = 'Disponible'
                    LIMIT 6
                ");
            }
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            return [];
        }
    }
}
?>