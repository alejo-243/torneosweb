<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$estado = $_GET['estado'] ?? 'pending';
$torneo_id = isset($_GET['torneo_id']) ? (int)$_GET['torneo_id'] : 0;
$payment_id = $_GET['payment_id'] ?? $_GET['collection_id'] ?? null;

// Opcional: si viene payment_id en retorno aprobado, puedes dejar que el webhook confirme
// o mostrar estado según lo registrado en BD
$estado_pago_bd = 'pendiente';
if ($torneo_id > 0) {
    $stmt = $conexion->prepare("SELECT estado_pago FROM inscripciones WHERE usuario_id = ? AND torneo_id = ?");
    $stmt->execute([(int)$_SESSION['usuario_id'], $torneo_id]);
    $fila = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($fila) {
        $estado_pago_bd = $fila['estado_pago'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Estado del Pago</title>
    <link rel="stylesheet" href="torneo.css">
</head>
<body>
    <div class="torneo-card">
        <h2>Estado de tu Inscripción</h2>
        <?php if ($estado === 'success' || $estado_pago_bd === 'aprobado'): ?>
            <p>¡Pago recibido! Tu inscripción se está confirmando o ya figura aprobada.</p>
        <?php elseif ($estado === 'failure' || $estado_pago_bd === 'rechazado'): ?>
            <p>El pago no pudo completarse. Puedes volver a intentarlo desde la lista de torneos.</p>
        <?php else: ?>
            <p>Tu pago está pendiente de acreditación.</p>
        <?php endif; ?>
        <a href="torneo.php" class="btn-crear">Volver a Torneos</a>
    </div>
</body>
</html>