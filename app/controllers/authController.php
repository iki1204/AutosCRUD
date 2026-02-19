<?php
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../config/app.php';

class AuthController {
    
    public function login() {
        $error = '';
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = $_POST['username'] ?? '';
            $password = $_POST['password'] ?? '';
            
            if (empty($username) || empty($password)) {
                $error = 'Por favor complete todos los campos';
            } else {
                // Intentar conectar con las credenciales de MySQL
                $database = new Database();
                
                if ($database->connect($username, $password)) {
                    // Obtener permisos del usuario
                    $permissions = $database->getUserPermissions($username);
                    
                    if ($permissions) {
                        // Guardar en sesión
                        $_SESSION['user_id'] = $username;
                        $_SESSION['db_username'] = $username;
                        $_SESSION['db_password'] = $password;
                        $_SESSION['user_name'] = ucfirst($username);
                        $_SESSION['user_role'] = $permissions['role'];
                        $_SESSION['permissions'] = $permissions;
                        
                        header('Location: ' . url('home'));
                        exit;
                    } else {
                        $error = 'No se pudieron obtener los permisos del usuario';
                    }
                } else {
                    $error = 'Las credenciales son incorrectas';
                }
            }
        }
        
        require __DIR__ . '/../views/auth/login.php';
    }
    
    public function logout() {
        session_destroy();
        header('Location: ' . url('login'));
        exit;
    }
}
?>