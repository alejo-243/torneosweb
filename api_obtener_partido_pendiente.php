<?php
header('Content-Type: application/json');
include('conexion.php');

try {
    $sql = "SELECT id_partido FROM partidos WHERE estado = 'pendiente' ORDER BY id_partido ASC LIMIT 1";
    $stmt = $conexion->prepare($sql);
    $stmt->execute();
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($fila) {
        echo json_encode([
            "status" => "success",
            "id_partido" => (int)$fila['id_partido']
        ]);
    } else {
        echo json_encode([
            "status" => "error",
            "mensaje" => "No hay partidos pendientes en este momento",
            "id_partido" => 1
        ]);
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "mensaje" => "Error en la consulta: " . $e->getMessage()
    ]);
}
?>