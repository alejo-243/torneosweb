<?php
header('Content-Type: application/json');
include('conexion.php');

$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['id_partido'])) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "mensaje" => "Datos incompletos"
    ]);
    exit;
}

$id_partido = (int)$input['id_partido'];
$goles_local = (int)($input['goles_local'] ?? 0);
$goles_visitante = (int)($input['goles_visitante'] ?? 0);

try {
    $sql = "UPDATE partidos 
            SET resultado_local = :local, 
                resultado_visitante = :visitante, 
                estado = 'finalizado' 
            WHERE id_partido = :id";
    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        ':local' => $goles_local,
        ':visitante' => $goles_visitante,
        ':id' => $id_partido
    ]);

    echo json_encode([
        "status" => "success",
        "mensaje" => "Resultado guardado",
        "id_partido" => $id_partido
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "mensaje" => "Error al actualizar: " . $e->getMessage()
    ]);
}
?>