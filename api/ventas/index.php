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
        $sql = "SELECT v.*, 
                    e.NOMBRE as empleado_nombre, 
                    c.NOMBRE as cliente_nombre, 
                    a.VID as auto_vid 
                FROM ventas v 
                    JOIN empleados e ON v.ID_EMPLEADO = e.ID_EMPLEADO 
                    JOIN clientes c ON v.ID_CLIENTE = c.ID_CLIENTE 
                    JOIN autos a ON v.ID_AUTO = a.ID_AUTO";
        if ($id) {
            $stmt = $db->prepare($sql . " WHERE v.ID_VENTA = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            echo json_encode($db->query($sql)->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        if (!$permissions['can_insert']) { http_response_code(403); exit; }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("INSERT INTO ventas (ID_EMPLEADO, ID_CLIENTE, ID_AUTO, FECHA_VENTA, PRECIO_FINAL, METODO_PAGO) VALUES (?,?,?,?,?,?)");
        $stmt->execute([$data['ID_EMPLEADO'], $data['ID_CLIENTE'], $data['ID_AUTO'], $data['FECHA_VENTA'], $data['PRECIO_FINAL'], $data['METODO_PAGO']]);
        echo json_encode(["message" => "Venta creada", "id" => $db->lastInsertId()]);
        break;

    case 'PUT':
        if (!$permissions['can_update']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("UPDATE ventas SET ID_EMPLEADO = ?, ID_CLIENTE = ?, ID_AUTO = ?, FECHA_VENTA = ?, PRECIO_FINAL = ?, METODO_PAGO = ? WHERE ID_VENTA = ?");
        $stmt->execute([$data['ID_EMPLEADO'], $data['ID_CLIENTE'], $data['ID_AUTO'], $data['FECHA_VENTA'], $data['PRECIO_FINAL'], $data['METODO_PAGO'], $id]);
        echo json_encode(["message" => "Venta actualizada"]);
        break;

    case 'DELETE':
        if (!$permissions['can_delete']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $stmt = $db->prepare("DELETE FROM ventas WHERE ID_VENTA = ?");
        $stmt->execute([$id]);
        echo json_encode(["message" => "Venta eliminada"]);
        break;
}