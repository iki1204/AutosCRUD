<?php
header("Content-Type: application/json");
require_once __DIR__ . '/../../core/Database.php';

$method = $_SERVER['REQUEST_METHOD'];
$db_user = $_SERVER['HTTP_X_DB_USERNAME'] ?? null;
$db_pass = $_SERVER['HTTP_X_DB_PASSWORD'] ?? null;

$database = new Database();
$db = $database->connect($db_user, $db_pass);

if (!$db) {
    http_response_code(401);
    echo json_encode(["error" => "No autorizado en la base de datos"]);
    exit;
}

$permissions = $database->getUserPermissions($db_user);

switch($method) {
    case 'GET':
        if (!$permissions['can_select']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        if ($id) {
            $stmt = $db->prepare("SELECT * FROM empleados WHERE ID_EMPLEADO = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $stmt = $db->query("SELECT * FROM empleados");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        if (!$permissions['can_insert']) { http_response_code(403); exit; }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("INSERT INTO empleados (NOMBRE, APELLIDO, CARGO, FECHA_DE_INGRESO ) VALUES (?,?,?,?)");
        $stmt->execute([$data['NOMBRE'], $data['APELLIDO'], $data['CARGO'], $data['FECHA_DE_INGRESO']]);
        echo json_encode(["message" => "Empleado creado", "id" => $db->lastInsertId()]);
        break;

    case 'PUT':
        if (!$permissions['can_update']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("UPDATE empleados SET NOMBRE = ?, APELLIDO = ?, CARGO = ?, FECHA_DE_INGRESO = ? WHERE ID_EMPLEADO = ?");
        $stmt->execute([$data['NOMBRE'], $data['APELLIDO'], $data['CARGO'], $data['FECHA_DE_INGRESO'], $id]);
        echo json_encode(["message" => "Empleado actualizado"]);
        break;

    case 'DELETE':
        if (!$permissions['can_delete']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $stmt = $db->prepare("DELETE FROM empleados WHERE ID_EMPLEADO = ?");
        $stmt->execute([$id]);
        echo json_encode(["message" => "EMPLEADO eliminado"]);
        break;
}