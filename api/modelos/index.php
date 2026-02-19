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
        $sql = "SELECT m.*, ma.NOMBRE as marca_nombre FROM modelo m JOIN marcas ma ON m.ID_MARCA = ma.ID_MARCA";
        if ($id) {
            $stmt = $db->prepare($sql . " WHERE m.ID_MODELO = ?");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            echo json_encode($db->query($sql)->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        if (!$permissions['can_insert']) { http_response_code(403); exit; }
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("INSERT INTO modelo (ID_MARCA, NOMBRE, ANIO_LANZAMIENTO) VALUES (?,?,?)");
        $stmt->execute([$data['ID_MARCA'], $data['NOMBRE'], $data['ANIO_LANZAMIENTO']]);
        echo json_encode(["message" => "Modelo creado", "id" => $db->lastInsertId()]);
        break;

    case 'PUT':
        if (!$permissions['can_update']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $data = json_decode(file_get_contents("php://input"), true);
        $stmt = $db->prepare("UPDATE modelo SET ID_MARCA = ?, NOMBRE = ?, ANIO_LANZAMIENTO = ? WHERE ID_MODELO = ?");
        $stmt->execute([$data['ID_MARCA'], $data['NOMBRE'], $data['ANIO_LANZAMIENTO'], $id]);
        echo json_encode(["message" => "Modelo actualizado"]);
        break;

    case 'DELETE':
        if (!$permissions['can_delete']) { http_response_code(403); exit; }
        $id = $_GET['id'] ?? null;
        $stmt = $db->prepare("DELETE FROM modelo WHERE ID_MODELO = ?");
        $stmt->execute([$id]);
        echo json_encode(["message" => "Modelo eliminado"]);
        break;
}