<?php
// Configuración de la aplicación
define('BASE_URL', '/AutosCRUD');
define('FULL_URL', 'http://localhost/AutosCRUD');

// Función helper para generar URLs
function url($path = '') {
    $path = ltrim($path, '/');
    return BASE_URL . ($path ? '/' . $path : '');
}
?>