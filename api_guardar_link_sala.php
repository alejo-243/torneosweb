<?php
header('Content-Type: application/json');
require 'conexion.php';

$input = json_decode(file_get_contents('php://input'), true);

$id_partido = isset($input['id_partido']) ? (int)$input['id_partido'] : 0;
$link_sala  = isset($input['link_sala']) ? trim($input['link_sala']) : '';

if ($id_partido <= 0 || empty($link_sala)) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "mensaje" => "Faltan id_partido o link_sala"
    ]);
    exit();
}

try {
    $sql = "UPDATE partidos SET link_sala = :link_sala WHERE id_partido = :id_partido";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':link_sala'  => $link_sala,
        ':id_partido' => $id_partido
    ]);

    if ($stmt->rowCount() === 0) {
        // Verifica si existe el registro aunque el link sea idéntico
        $check = $conexion->prepare("SELECT id_partido FROM partidos WHERE id_partido = ?");
        $check->execute([$id_partido]);
        if (!$check->fetch()) {
            echo json_encode([
                "status" => "warning",
                "mensaje" => "No se encontró el partido con ID #{$id_partido} en la base de datos conectada",
                "id_partido" => $id_partido
            ]);
            exit();
        }
    }

    echo json_encode([
        "status" => "success",
        "mensaje" => "Link de sala guardado",
        "id_partido" => $id_partido
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "mensaje" => "Error al guardar el link: " . $e->getMessage()
    ]);
}