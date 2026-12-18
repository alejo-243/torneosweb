<?php
session_start();
require 'conexion.php';

$usuario_actual = $_SESSION['usuario_id'] ?? null;

// Obtener todos los torneos
$stmt = $conexion->query("SELECT * FROM torneos ORDER BY fecha_inicio ASC");
$torneos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Preparar consulta una sola vez para obtener el link de sala más reciente del torneo
$stmt_sala = $conexion->prepare("
    SELECT link_sala 
    FROM partidos 
    WHERE torneo_id = ? 
      AND link_sala IS NOT NULL 
      AND link_sala != '' 
    ORDER BY id_partido DESC 
    LIMIT 1
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Torneos Disponibles - TourneyX</title>
    <link rel="stylesheet" href="torneo.css">
</head>
<body>

    <div class="top-nav">
        <a href="dashboard.php" class="btn-volver">← Volver al Inicio</a>
    </div>

    <h1>Torneos Disponibles</h1>

    <?php if (count($torneos) > 0): ?>
        <div class="torneos-container">
            <?php foreach ($torneos as $torneo): ?>
                <?php
                    $id_torneo = (int)$torneo['id_torneo'];


                   // Verificar si el usuario ya está inscripto y su estado de pago
                  $inscripto = false;
                  $estado_pago = null;
                  if ($usuario_actual) {
    $check = $conexion->prepare("
        SELECT estado_pago 
        FROM inscripciones 
        WHERE torneo_id = ? AND usuario_id = ?
    ");
    $check->execute([$id_torneo, $usuario_actual]);
    $fila_ins = $check->fetch(PDO::FETCH_ASSOC);
    if ($fila_ins) {
        $estado_pago = $fila_ins['estado_pago'];
        $inscripto = ($estado_pago === 'aprobado');
    }
}

                    // Obtener link de sala activo/reciente para este torneo
                    $stmt_sala->execute([$id_torneo]);
                    $fila_sala = $stmt_sala->fetch(PDO::FETCH_ASSOC);
                    $url_haxball = (!empty($fila_sala['link_sala']))
                        ? trim($fila_sala['link_sala'])
                        : "https://www.haxball.com/play";
                ?>
                <div class="torneo-card">
                    <h2><?php echo htmlspecialchars($torneo['nombre_torneo']); ?></h2>
                    <p><strong>Deporte:</strong> <?php echo htmlspecialchars($torneo['deporte']); ?></p>
                    <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($torneo['ubicacion']); ?></p>
                    <p><strong>Fecha de inicio:</strong> <?php echo htmlspecialchars($torneo['fecha_inicio']); ?></p>
                    <p><strong>Costo:</strong> $<?php echo htmlspecialchars($torneo['costo_inscripcion']); ?></p>
                    <p><strong>Cupo máximo:</strong> <?php echo htmlspecialchars($torneo['cupo_maximo']); ?></p>
                    <p><strong>Descripción:</strong> <?php echo htmlspecialchars($torneo['descripcion']); ?></p>

                    <?php if ($usuario_actual): ?>
    <?php if ($inscripto): ?>
        <span style="color: var(--neon-cyan); font-weight: bold; text-align: center;">✓ Ya estás inscripto</span>
        <a href="<?php echo htmlspecialchars($url_haxball, ENT_QUOTES, 'UTF-8'); ?>"
           target="_blank"
           rel="noopener noreferrer"
           class="btn-editar"
           style="text-align: center;">Jugar en Haxball</a>
    <?php elseif ($estado_pago === 'pendiente'): ?>
        <span style="color: #ffc107; font-weight: bold; text-align: center;">⏳ Pago pendiente de confirmación</span>
        <a href="pagar_inscripcion.php?id=<?php echo $id_torneo; ?>" class="btn-crear" style="text-align: center; margin:0;">Reintentar Pago</a>
    <?php else: ?>
        <?php if ((float)$torneo['costo_inscripcion'] > 0): ?>
            <a href="pagar_inscripcion.php?id=<?php echo $id_torneo; ?>" class="btn-crear" style="text-align: center; margin:0;">
                Pagar e Inscribirme ($<?php echo htmlspecialchars($torneo['costo_inscripcion']); ?>)
            </a>
        <?php else: ?>
            <a href="pagar_inscripcion.php?id=<?php echo $id_torneo; ?>" class="btn-crear" style="text-align: center; margin:0;">
                Inscribirme Gratis
            </a>
        <?php endif; ?>
    <?php endif; ?>
<?php else: ?>
    <a href="login.php" class="btn-editar" style="text-align: center;">Inicia sesión para participar</a>
<?php endif; ?>

                        <!-- Botón para ver el fixture y resultados de este torneo -->
                        <a href="ver_resultados.php?id=<?php echo $id_torneo; ?>" class="btn-editar" style="text-align: center; border-color: var(--neon-cyan); color: var(--neon-cyan);">
                            Ver Partidos y Resultados
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No hay torneos disponibles en este momento.</p>
    <?php endif; ?>

</body>
</html>