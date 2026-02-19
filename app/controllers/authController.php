<?php
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../../core/Encrypt.php'; 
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
                $database = new Database();
                
                // Intentamos conectar con la contraseña 
                if ($database->connect($username, $password)) {
                    $permissions = $database->getUserPermissions($username);
                    
                    if ($permissions) {
                        // Se encrypta la contraseña antes de guardarla en la sesión
                        $encryptedPassword = Encrypt::encrypt($password);

                        $_SESSION['user_id'] = $username;
                        $_SESSION['db_username'] = $username;
                        $_SESSION['db_password'] = $encryptedPassword; // <--- Guardada encriptada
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