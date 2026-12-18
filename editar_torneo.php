<?php

session_start();

require 'conexion.php';

// Verificar sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}

$mensaje = "";
$id_usuario = $_SESSION['usuario_id'];

// 1. Obtener el ID del torneo desde la URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: mis_torneos.php");
    exit();
}

$id_torneo = $_GET['id'];

// 2. Si se envió el formulario para actualizar
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre_torneo = $_POST["nombre_torneo"];
    $deporte = $_POST["deporte"];
    $descripcion = $_POST["descripcion"];
    $ubicacion = $_POST["ubicacion"];
    $fecha_inicio = $_POST["fecha_inicio"];
    $fecha_fin = $_POST["fecha_fin"];
    $costo = $_POST["costo_inscripcion"];
    $cupo = $_POST["cupo_maximo"];

    try {
        // Validamos que el torneo pertenezca al usuario logueado por seguridad
        $sql = $conexion->prepare(
            "UPDATE torneos SET 
                nombre_torneo = ?,
                deporte = ?,
                descripcion = ?,
                ubicacion = ?,
                fecha_inicio = ?,
                fecha_fin = ?,
                costo_inscripcion = ?,
                cupo_maximo = ?
            WHERE id_torneo = ? AND organizador_id = ?"
        );

        $sql->execute([
            $nombre_torneo,
            $deporte,
            $descripcion,
            $ubicacion,
            $fecha_inicio,
            $fecha_fin,
            $costo,
            $cupo,
            $id_torneo,
            $id_usuario
        ]);

        $mensaje = "Torneo actualizado correctamente.";

    } catch(PDOException $e) {
        $mensaje = "Error al actualizar: " . $e->getMessage();
    }
}

// 3. Cargar los datos actuales del torneo para mostrarlos en el formulario
try {
    $stmt = $conexion->prepare(
        "SELECT * FROM torneos WHERE id_torneo = ? AND organizador_id = ?"
    );
    $stmt->execute([$id_torneo, $id_usuario]);
    $torneo = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$torneo) {
        // Si el torneo no existe o no pertenece al usuario
        header("Location: mis_torneos.php");
        exit();
    }

} catch(PDOException $e) {
    die("Error: " . $e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Torneo</title>
<link rel="stylesheet" href="creartorneo.css">
</head>

<body>

<!-- Botón superior izquierdo -->
<div class="top-nav-editar">
    <a href="mis_torneos.php" class="btn-volver">← Volver a Mis Torneos</a>
</div>

<h1>Editar Torneo</h1>

<?php if(!empty($mensaje)): ?>
<p class="mensaje-alerta"><?php echo $mensaje; ?></p>
<?php endif; ?>

<form method="POST" class="form-editar-grid">

    <div class="form-group">
        <label>Nombre del torneo</label>
        <input type="text" name="nombre_torneo" value="<?php echo htmlspecialchars($torneo['nombre_torneo']); ?>" required>
    </div>

    <div class="form-group">
        <label>Deporte</label>
        <input type="text" name="deporte" value="<?php echo htmlspecialchars($torneo['deporte']); ?>" required>
    </div>

    <div class="form-group full-width">
        <label>Descripción</label>
        <textarea name="descripcion" required><?php echo htmlspecialchars($torneo['descripcion']); ?></textarea>
    </div>

    <div class="form-group">
        <label>Ubicación</label>
        <input type="text" name="ubicacion" value="<?php echo htmlspecialchars($torneo['ubicacion']); ?>" required>
    </div>

    <div class="form-group">
        <label>Costo de inscripción</label>
        <input type="number" name="costo_inscripcion" value="<?php echo $torneo['costo_inscripcion']; ?>" required>
    </div>

    <div class="form-group">
        <label>Fecha de inicio</label>
        <input type="date" name="fecha_inicio" value="<?php echo $torneo['fecha_inicio']; ?>" required>
    </div>

    <div class="form-group">
        <label>Fecha de fin</label>
        <input type="date" name="fecha_fin" value="<?php echo $torneo['fecha_fin']; ?>" required>
    </div>

    <div class="form-group full-width">
        <label>Cupo máximo</label>
        <input type="number" name="cupo_maximo" value="<?php echo $torneo['cupo_maximo']; ?>" required>
    </div>

    <div class="form-group full-width">
        <button type="submit" class="btn-guardar-cambios">
            Guardar Cambios
        </button>
    </div>

</form>

</body>
</html>