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
        $sql = "SELECT man.*, a.VID as auto_vid FROM mantenimiento man JOIN autos a ON man.ID_AUTO = a.ID_AUTO";
        if ($id) {
            $stmt = $db->prepare($sql . " WHERE man.ID_MANTENIMIENTO = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            echo json_encode($db->query($sql)->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        if (!$permissions['can_insert']) { http_response_code(403); exit; }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("INSERT INTO mantenimiento (ID_AUTO, DESCRIPCION, FECHA_MANTENIMIENTO, COSTO) VALUES (?,?,?,?)");
        $stmt->execute([$data['ID_AUTO'], $data['DESCRIPCION'], $data['FECHA_MANTENIMIENTO'], $data['COSTO']]);
        echo json_encode(["message" => "Mantenimiento creado", "id" => $db->lastInsertId()]);
        break;

    case 'PUT':
        if (!$permissions['can_update']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("UPDATE mantenimiento SET ID_AUTO = ?, DESCRIPCION = ?, FECHA_MANTENIMIENTO = ?, COSTO = ? WHERE ID_MANTENIMIENTO = ?");
        $stmt->execute([$data['ID_AUTO'], $data['DESCRIPCION'], $data['FECHA_MANTENIMIENTO'], $data['COSTO'], $id]);
        echo json_encode(["message" => "Mantenimiento actualizado"]);
        break;

    case 'DELETE':
        if (!$permissions['can_delete']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $stmt = $db->prepare("DELETE FROM mantenimiento WHERE ID_MANTENIMIENTO = ?");
        $stmt->execute([$id]);
        echo json_encode(["message" => "Mantenimiento eliminado"]);
        break;
}