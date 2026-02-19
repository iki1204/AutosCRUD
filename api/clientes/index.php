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
            $stmt = $db->prepare("SELECT * FROM clientes WHERE ID_CLIENTE = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $stmt = $db->query("SELECT * FROM clientes");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        if (!$permissions['can_insert']) { http_response_code(403); exit; }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("INSERT INTO clientes (CEDULA, NOMBRE, APELLIDO, CORREO, DIRECCION, TELEFONO ) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$data['CEDULA'], $data['NOMBRE'], $data['APELLIDO'], $data['CORREO'], $data['DIRECCION'], $data['TELEFONO']]);
        echo json_encode(["message" => "Cliente creado", "id" => $db->lastInsertId()]);
        break;

    case 'PUT':
        if (!$permissions['can_update']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("UPDATE clientes SET NOMBRE = ?, APELLIDO = ?, CORREO = ?, DIRECCION = ?, TELEFONO = ? WHERE ID_CLIENTE = ?");
        $stmt->execute([$data['NOMBRE'], $data['APELLIDO'], $data['CORREO'], $data['DIRECCION'], $data['TELEFONO'], $id]);
        echo json_encode(["message" => "Cliente actualizado"]);
        break;

    case 'DELETE':
        if (!$permissions['can_delete']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $stmt = $db->prepare("DELETE FROM clientes WHERE ID_CLIENTE = ?");
        $stmt->execute([$id]);
        echo json_encode(["message" => "Cliente eliminado"]);
        break;
}