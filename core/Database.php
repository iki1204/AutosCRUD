
<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/Encrypt.php';

class Database {
    private $conn;

    public function connectFromSession() {
        if (!isset($_SESSION['db_username']) || !isset($_SESSION['db_password'])) {
            return false;
        }

        $username = $_SESSION['db_username'];

        // Desencriptamos la contraseña
        $password = Encrypt::decrypt($_SESSION['db_password']);

        return $this->connect($username, $password);

    }
    
    public function connect($username = null, $password = null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $this->conn = new PDO($dsn, $username, $password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $e) {
            return false;
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
    
    public function getUserPermissions($username) {
        try {
            $stmt = $this->conn->query("SHOW GRANTS FOR CURRENT_USER()");
            $grants = $stmt->fetchAll(PDO::FETCH_COLUMN);
            
            $permissions = [
                'role' => 'guest',
                'can_select' => false,
                'can_insert' => false,
                'can_update' => false,
                'can_delete' => false,
                'hide_sensitive' => true
            ];
            
            foreach ($grants as $grant) {
                $grant = strtoupper($grant);
                
                // Verificar si es admin
                if (strpos($grant, 'ALL PRIVILEGES') !== false) {
                    $permissions['role'] = 'admin';
                    $permissions['can_select'] = true;
                    $permissions['can_insert'] = true;
                    $permissions['can_update'] = true;
                    $permissions['can_delete'] = true;
                    $permissions['hide_sensitive'] = false;
                    break;
                }
                
                // Verificar permisos individuales
                if (strpos($grant, 'SELECT') !== false) {
                    $permissions['can_select'] = true;
                }
                if (strpos($grant, 'INSERT') !== false) {
                    $permissions['can_insert'] = true;
                }
                if (strpos($grant, 'UPDATE') !== false) {
                    $permissions['can_update'] = true;
                }
                if (strpos($grant, 'DELETE') !== false) {
                    $permissions['can_delete'] = true;
                }
            }
            
            // Determinar rol basado en permisos
            if ($permissions['role'] !== 'admin') {
                if ($permissions['can_insert'] && $permissions['can_update'] && $permissions['can_delete']) {
                    $permissions['role'] = 'dev';
                    $permissions['hide_sensitive'] = true; // DEV no ve datos sensibles
                } elseif ($permissions['can_select'] && !$permissions['can_insert']) {
                    $permissions['role'] = 'supervisor';
                    $permissions['hide_sensitive'] = false; // SUPERVISOR sí ve datos sensibles
                }
            }
            
            return $permissions;
        } catch(PDOException $e) {
            return false;
        }
    }
}
?>