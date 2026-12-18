<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];

try {
    $sql = $conexion->prepare("SELECT * FROM torneos WHERE organizador_id = ? ORDER BY fecha_inicio ASC");
    $sql->execute([$id_usuario]);
    $torneos = $sql->fetchAll(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Torneos - TourneyX</title>
    <link rel="stylesheet" href="torneo.css">
</head>
<body>

    <div class="top-nav">
        <a href="dashboard.php" class="btn-volver">← Volver al Inicio</a>
    </div>

    <h1>Mis Torneos Organizados</h1>

    <?php if(count($torneos) > 0): ?>
        <div class="torneos-container">
            <?php foreach($torneos as $torneo): ?>
                <div class="torneo-card">
                    <h2><?php echo htmlspecialchars($torneo['nombre_torneo']); ?></h2>
                    <p><strong>Deporte:</strong> <?php echo htmlspecialchars($torneo['deporte']); ?></p>
                    <p><strong>Ubicación:</strong> <?php echo htmlspecialchars($torneo['ubicacion']); ?></p>
                    <p><strong>Fecha de inicio:</strong> <?php echo $torneo['fecha_inicio']; ?></p>
                    <p><strong>Cupo máximo:</strong> <?php echo $torneo['cupo_maximo']; ?></p>
                    <p><strong>Descripción:</strong> <?php echo htmlspecialchars($torneo['descripcion']); ?></p>

                    <!-- Lista de inscriptos -->
                    <div style="background: rgba(0,0,0,0.3); padding: 12px; border-radius: 8px; margin: 12px 0; border: 1px solid rgba(255,255,255,0.05);">
                        <strong style="color: var(--neon-cyan); font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;">Participantes Inscriptos:</strong>
                        <ul style="margin-left: 20px; font-size: 0.9rem; margin-top: 6px;">
                            <?php 
    $q_ins = $conexion->prepare("
        SELECT u.nombre 
        FROM inscripciones i 
        JOIN usuarios u ON i.usuario_id = u.id_usuario 
        WHERE i.torneo_id = ? 
          AND i.estado_pago = 'aprobado'
    ");
    $q_ins->execute([$torneo['id_torneo']]);
    $inscriptos = $q_ins->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($inscriptos) > 0) {
        foreach ($inscriptos as $ins) {
            echo "<li>" . htmlspecialchars($ins['nombre']) . "</li>";
        }
    } else {
        echo "<li style='color: var(--text-muted);'>Aún no hay participantes con pago aprobado.</li>";
    }
?>
                        </ul>
                    </div>

                    <!-- Botón para ir al panel de partidos de este torneo específico -->
                    <a href="gestionar_partidos.php?id=<?php echo $torneo['id_torneo']; ?>" class="btn-crear" style="text-align: center; margin-bottom: 12px; display: block; text-decoration: none;">
                        Gestionar Partidos
                    </a>

                    <div class="acciones-torneo">
                        <a href="editar_torneo.php?id=<?php echo $torneo['id_torneo']; ?>" class="btn-editar">Editar</a>
                        <a href="eliminar_torneo.php?id=<?php echo $torneo['id_torneo']; ?>" class="btn-eliminar" onclick="return confirm('¿Deseas eliminar este torneo?')">Eliminar</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>Todavía no has creado ningún torneo.</p>
        <a href="crear_torneo.php" class="btn-crear">Crear mi primer torneo</a>
    <?php endif; ?>

</body>
</html>