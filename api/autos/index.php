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
        $sql = "SELECT a.*, 
                    m.NOMBRE as modelo_nombre, 
                    ma.NOMBRE as marca_nombre 
                FROM autos a 
                    JOIN modelo m ON a.ID_MODELO = m.ID_MODELO 
                    JOIN marcas ma ON m.ID_MARCA = ma.ID_MARCA";
        if ($id) {
            $stmt = $db->prepare($sql . " WHERE a.ID_AUTO = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            echo json_encode($db->query($sql)->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        if (!$permissions['can_insert']) { http_response_code(403); exit; }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("INSERT INTO autos (ID_MODELO, VID, COLOR, KILOMETRAJE, ESTADO, DISPONIBILIDAD, PRECIO_LISTA) VALUES (?,?,?,?,?,?,?)");
        $stmt->execute([$data['ID_MODELO'], $data['VID'], $data['COLOR'], $data['KILOMETRAJE'], $data['ESTADO'], $data['DISPONIBILIDAD'], $data['PRECIO_LISTA']]);
        echo json_encode(["message" => "Auto creado", "id" => $db->lastInsertId()]);
        break;

    case 'PUT':
        if (!$permissions['can_update']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("UPDATE autos SET ID_MODELO = ?, VID = ?, COLOR = ?, KILOMETRAJE = ?, ESTADO = ?, DISPONIBILIDAD = ?, PRECIO_LISTA = ? WHERE ID_AUTO = ?");
        $stmt->execute([$data['ID_MODELO'], $data['VID'], $data['COLOR'], $data['KILOMETRAJE'], $data['ESTADO'], $data['DISPONIBILIDAD'], $data['PRECIO_LISTA'], $id]);
        echo json_encode(["message" => "Auto actualizado"]);
        break;

    case 'DELETE':
        if (!$permissions['can_delete']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $stmt = $db->prepare("DELETE FROM autos WHERE ID_AUTO = ?");
        $stmt->execute([$id]);
        echo json_encode(["message" => "Auto eliminado"]);
        break;
}