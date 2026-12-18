<?php
session_start();
require 'conexion.php';

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$id_usuario = $_SESSION['usuario_id'];
$mensaje = "";

// 1. Obtener el ID del torneo desde la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: mis_torneos.php");
    exit();
}

$id_torneo = (int)$_GET['id'];

// Verificar que el torneo pertenezca al usuario logueado
$stmt_torneo = $conexion->prepare("SELECT * FROM torneos WHERE id_torneo = ? AND organizador_id = ?");
$stmt_torneo->execute([$id_torneo, $id_usuario]);
$torneo = $stmt_torneo->fetch(PDO::FETCH_ASSOC);

if (!$torneo) {
    header("Location: mis_torneos.php");
    exit();
}

// 2. Si se envió el formulario para CREAR un nuevo partido
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['crear_partido'])) {
    $equipo_local = trim($_POST['equipo_local']);
    $equipo_visitante = trim($_POST['equipo_visitante']);
    $fecha_partido = $_POST['fecha_partido'];
    $hora_partido = $_POST['hora_partido'];

    try {
        $insert = $conexion->prepare(
            "INSERT INTO partidos (torneo_id, equipo_local, equipo_visitante, fecha_partido, hora_partido, resultado_local, resultado_visitante, estado) 
             VALUES (?, ?, ?, ?, ?, 0, 0, 'pendiente')"
        );
        $insert->execute([$id_torneo, $equipo_local, $equipo_visitante, $fecha_partido, $hora_partido]);
        $mensaje = "Partido programado correctamente.";
    } catch (PDOException $e) {
        $mensaje = "Error al programar partido: " . $e->getMessage();
    }
}

// Obtener los partidos de este torneo
$stmt_partidos = $conexion->prepare("SELECT * FROM partidos WHERE torneo_id = ? ORDER BY id_partido DESC");
$stmt_partidos->execute([$id_torneo]);
$partidos = $stmt_partidos->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Partidos - <?php echo htmlspecialchars($torneo['nombre_torneo']); ?></title>
    <link rel="stylesheet" href="torneo.css">
    <style>
        .partidos-grid {
            width: 100%;
            max-width: 850px;
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 30px;
        }
        .partido-card {
            background: var(--panel-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .form-partido {
            background: var(--panel-bg);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 30px;
            width: 100%;
            max-width: 850px;
            margin-bottom: 30px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group.full {
            grid-column: span 2;
        }
        .resultado-bloqueado-box {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .badge-estado {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: bold;
        }
        .estado-pendiente {
            background: rgba(160, 170, 190, 0.15);
            border: 1px solid #8b95a5;
            color: #cbd5e1;
        }
        .estado-curso {
            background: rgba(255, 193, 7, 0.15);
            border: 1px solid #ffc107;
            color: #ffd54f;
        }
        .estado-finalizado {
            background: rgba(0, 255, 136, 0.15);
            border: 1px solid #00ff88;
            color: #7affc2;
        }
        .marcador-fijo {
            background: rgba(15, 23, 42, 0.85);
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.1rem;
            letter-spacing: 2px;
            color: #ffffff;
            user-select: none;
        }
        .aviso-ganador {
            background: rgba(0, 243, 255, 0.12);
            border: 1px solid #00f3ff;
            color: #00f3ff;
            padding: 6px 12px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <div class="top-nav" style="max-width: 850px;">
        <a href="mis_torneos.php" class="btn-volver">← Volver a Mis Torneos</a>
    </div>

    <h1>Partidos: <?php echo htmlspecialchars($torneo['nombre_torneo']); ?></h1>

    <?php if(!empty($mensaje)): ?>
        <p style="background: rgba(0,243,255,0.1); border: 1px solid rgba(0,243,255,0.3); padding: 10px; border-radius: 8px; width: 100%; max-width: 850px; text-align: center; margin-bottom: 20px;">
            <?php echo htmlspecialchars($mensaje, ENT_QUOTES, 'UTF-8'); ?>
        </p>
    <?php endif; ?>

    <!-- FORMULARIO PARA PROGRAMAR NUEVO PARTIDO -->
    <form method="POST" class="form-partido">
        <input type="hidden" name="crear_partido" value="1">
        <h2 style="grid-column: span 2; color: var(--neon-cyan); font-size: 1.2rem; margin-bottom: 5px;">Programar Nuevo Encuentro</h2>
        
        <div class="form-group">
            <label>Jugador / Equipo Local</label>
            <input type="text" name="equipo_local" placeholder="Ej. Equipo A o Jugador 1" required>
        </div>

        <div class="form-group">
            <label>Jugador / Equipo Visitante</label>
            <input type="text" name="equipo_visitante" placeholder="Ej. Equipo B o Jugador 2" required>
        </div>

        <div class="form-group">
            <label>Fecha del partido</label>
            <input type="date" name="fecha_partido" required>
        </div>

        <div class="form-group">
            <label>Hora del partido</label>
            <input type="time" name="hora_partido" required>
        </div>

        <div class="form-group full">
            <button type="submit" class="btn-crear" style="margin-top: 10px; width: 100%;">Programar Partido</button>
        </div>
    </form>

    <h2 style="width: 100%; max-width: 850px; margin-bottom: 15px; font-size: 1.3rem; color: var(--text-main);">Encuentros y Resultados</h2>

    <!-- LISTADO DE PARTIDOS (SOLO LECTURA Y ESTADO) -->
    <div class="partidos-grid">
        <?php if(count($partidos) > 0): ?>
            <?php foreach($partidos as $partido): ?>
                <?php
                    $estado_raw = strtolower(trim($partido['estado'] ?? 'pendiente'));
                    $goles_local = (int)($partido['resultado_local'] ?? 0);
                    $goles_visitante = (int)($partido['resultado_visitante'] ?? 0);
                    $local_limpio = htmlspecialchars($partido['equipo_local'], ENT_QUOTES, 'UTF-8');
                    $visitante_limpio = htmlspecialchars($partido['equipo_visitante'], ENT_QUOTES, 'UTF-8');

                    if (in_array($estado_raw, ['finalizado', 'terminado', 'jugado'])) {
                        $estado_label = 'Finalizado';
                        $estado_clase = 'estado-finalizado';
                        $finalizado = true;
                    } elseif (in_array($estado_raw, ['en_curso', 'en curso', 'jugando'])) {
                        $estado_label = 'En curso';
                        $estado_clase = 'estado-curso';
                        $finalizado = false;
                    } else {
                        $estado_label = 'No empezó';
                        $estado_clase = 'estado-pendiente';
                        $finalizado = false;
                    }

                    $aviso_ganador = '';
                    if ($finalizado) {
                        if ($goles_local > $goles_visitante) {
                            $aviso_ganador = "🏆 Ganador: " . $local_limpio;
                        } elseif ($goles_visitante > $goles_local) {
                            $aviso_ganador = "🏆 Ganador: " . $visitante_limpio;
                        } else {
                            $aviso_ganador = "🤝 Empate";
                        }
                    }
                ?>
                <div class="partido-card">
                    <div style="flex: 1;">
                        <span style="font-size: 0.8rem; color: var(--text-muted);">
                            #<?php echo (int)$partido['id_partido']; ?> | <?php echo htmlspecialchars($partido['fecha_partido'] . " - " . $partido['hora_partido'], ENT_QUOTES, 'UTF-8'); ?>
                        </span>
                        <div style="font-size: 1.1rem; font-weight: bold; margin-top: 5px; color: var(--neon-cyan);">
                            <?php echo $local_limpio; ?> vs <?php echo $visitante_limpio; ?>
                        </div>
                    </div>

                    <div class="resultado-bloqueado-box">
                        <span class="badge-estado <?php echo $estado_clase; ?>">
                            <?php echo htmlspecialchars($estado_label, ENT_QUOTES, 'UTF-8'); ?>
                        </span>

                        <div class="marcador-fijo">
                            <span><?php echo $goles_local; ?></span>
                            <span>-</span>
                            <span><?php echo $goles_visitante; ?></span>
                        </div>

                        <?php if ($finalizado && $aviso_ganador !== ''): ?>
                            <div class="aviso-ganador">
                                <?php echo $aviso_ganador; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; color: var(--text-muted);">Aún no hay partidos programados para este torneo de Haxball.</p>
        <?php endif; ?>
    </div>

</body>
</html>