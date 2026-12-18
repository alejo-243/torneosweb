<?php
session_start();
require 'conexion.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id']) || (int)$_GET['id'] <= 0) {
    header("Location: torneo.php");
    exit();
}

$id_torneo = (int)$_GET['id'];

$stmt_torneo = $conexion->prepare("SELECT * FROM torneos WHERE id_torneo = ?");
$stmt_torneo->execute([$id_torneo]);
$torneo = $stmt_torneo->fetch(PDO::FETCH_ASSOC);

if (!$torneo) {
    header("Location: torneo.php");
    exit();
}

$stmt_partidos = $conexion->prepare("SELECT * FROM partidos WHERE torneo_id = ? ORDER BY id_partido DESC");
$stmt_partidos->execute([$id_torneo]);
$partidos = $stmt_partidos->fetchAll(PDO::FETCH_ASSOC);

$id_usuario_sesion = isset($_SESSION['id_usuario']) ? (int)$_SESSION['id_usuario'] : 0;
$es_organizador = ($id_usuario_sesion > 0 && $id_usuario_sesion === (int)$torneo['organizador_id']);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados - <?php echo htmlspecialchars($torneo['nombre_torneo']); ?></title>
    <link rel="stylesheet" href="torneo.css">
    <style>
        .fixture-container {
            width: 100%;
            max-width: 800px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }
        .partido-box {
            background: var(--panel-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .equipos-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .acciones-partido {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .marcador-badge {
            background: rgba(0, 243, 255, 0.1);
            border: 1px solid var(--neon-cyan);
            color: var(--neon-cyan);
            font-size: 1.2rem;
            font-weight: bold;
            padding: 8px 18px;
            border-radius: 8px;
            letter-spacing: 2px;
            box-shadow: 0 0 10px rgba(0, 243, 255, 0.15);
        }
        .btn-jugar-haxball {
            background: rgba(0, 255, 136, 0.14);
            border: 1px solid #00ff88;
            color: #7affc2;
            padding: 9px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            font-size: 0.92rem;
            transition: 0.2s ease;
        }
        .btn-jugar-haxball:hover {
            background: rgba(0, 255, 136, 0.25);
        }
        .sala-pendiente {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-style: italic;
        }
        .btn-eliminar {
            background: rgba(255, 40, 90, 0.15);
            border: 1px solid #ff285a;
            color: #ff6b8b;
            padding: 8px 14px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="top-nav" style="max-width: 800px; display: flex; justify-content: space-between; align-items: center;">
        <a href="torneo.php" class="btn-volver">← Volver a Torneos</a>

        <?php if ($es_organizador): ?>
            <a href="eliminar_torneo.php?id=<?php echo (int)$torneo['id_torneo']; ?>"
               class="btn-eliminar"
               onclick="return confirm('¿Seguro que querés eliminar este torneo y todos sus partidos?');">
                🗑️ Eliminar Torneo
            </a>
        <?php endif; ?>
    </div>

    <h1>Fixture y Resultados</h1>
    <h2 style="color: var(--neon-cyan); font-size: 1.3rem; margin-bottom: 25px; text-align: center; text-shadow: 0 0 8px rgba(0, 243, 255, 0.4);">
        <?php echo htmlspecialchars($torneo['nombre_torneo']); ?> (<?php echo htmlspecialchars($torneo['deporte']); ?>)
    </h2>

    <div class="fixture-container">
        <?php if (count($partidos) > 0): ?>
            <?php foreach ($partidos as $partido): ?>
                <div class="partido-box">
                    <div class="equipos-info">
                        <span style="font-size: 0.8rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 1px;">
                            Partido #<?php echo (int)$partido['id_partido']; ?>
                            <?php if (!empty($partido['fecha_partido'])): ?>
                                | 📅 <?php echo htmlspecialchars($partido['fecha_partido']); ?>
                            <?php endif; ?>
                            <?php if (!empty($partido['hora_partido'])): ?>
                                | ⏰ <?php echo htmlspecialchars($partido['hora_partido']); ?>
                            <?php endif; ?>
                            | Estado: <?php echo htmlspecialchars($partido['estado']); ?>
                        </span>
                        <div style="font-size: 1.1rem; font-weight: bold; margin-top: 6px; color: var(--text-main);">
                            <?php echo htmlspecialchars($partido['equipo_local']); ?>
                            <span style="color: var(--neon-pink); margin: 0 5px;">VS</span>
                            <?php echo htmlspecialchars($partido['equipo_visitante']); ?>
                        </div>
                    </div>

                    <div class="acciones-partido">
                        <?php if (!empty($partido['link_sala'])): ?>
                            <a href="<?php echo htmlspecialchars(trim($partido['link_sala']), ENT_QUOTES, 'UTF-8'); ?>"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn-jugar-haxball">
                                🎮 Jugar en Haxball
                            </a>
                        <?php else: ?>
                            <span class="sala-pendiente">Sala no creada</span>
                        <?php endif; ?>

                        <div class="marcador-badge">
                            <?php echo (int)$partido['resultado_local']; ?> - <?php echo (int)$partido['resultado_visitante']; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; color: var(--text-muted);">
                No hay partidos cargados para el torneo ID #<?php echo $id_torneo; ?>.
            </p>
        <?php endif; ?>
    </div>

</body>
</html>