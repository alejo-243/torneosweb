<?php

session_start();

require 'conexion.php';

if (!isset($_SESSION['usuario_id'])) {

    header("Location: login.php");
    exit();
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre_torneo = $_POST["nombre_torneo"];
    $deporte = $_POST["deporte"];
    $descripcion = $_POST["descripcion"];
    $ubicacion = $_POST["ubicacion"];
    $fecha_inicio = $_POST["fecha_inicio"];
    $fecha_fin = $_POST["fecha_fin"];
    $costo = $_POST["costo_inscripcion"];
    $cupo = $_POST["cupo_maximo"];

    $organizador = $_SESSION['usuario_id'];

    try {

        $sql = $conexion->prepare(

            "INSERT INTO torneos
            (
                nombre_torneo,
                deporte,
                descripcion,
                ubicacion,
                fecha_inicio,
                fecha_fin,
                costo_inscripcion,
                cupo_maximo,
                organizador_id
            )
            VALUES
            (?, ?, ?, ?, ?, ?, ?, ?, ?)"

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
            $organizador
        ]);

        $mensaje = "Torneo creado correctamente.";

    } catch(PDOException $e) {

        $mensaje = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Torneo</title>
<!-- Vinculado con el nuevo nombre de archivo -->
<link rel="stylesheet" href="creartorneo.css">
</head>

<body>

<!-- Botón superior izquierdo para volver al dashboard -->
<div class="top-nav">
    <a href="dashboard.php" class="btn-volver">← Volver al Inicio</a>
</div>

<h1>Crear Torneo</h1>

<?php if(!empty($mensaje)): ?>
<p><?php echo $mensaje; ?></p>
<?php endif; ?>

<form method="POST">

    <label>Nombre del torneo</label>
    <input
        type="text"
        name="nombre_torneo"
        placeholder="Nombre del torneo"
        required>

    <label>Deporte</label>
    <input
        type="text"
        name="deporte"
        placeholder="Deporte"
        required>

    <label>Descripción</label>
    <textarea
        name="descripcion"
        placeholder="Descripción"
        required></textarea>

    <label>Ubicación</label>
    <input
        type="text"
        name="ubicacion"
        placeholder="Ubicación"
        required>

    <label>Fecha de inicio</label>
    <input
        type="date"
        name="fecha_inicio"
        required>

    <label>Fecha de fin</label>
    <input
        type="date"
        name="fecha_fin"
        required>

    <label>Costo de inscripción</label>
    <input
        type="number"
        name="costo_inscripcion"
        placeholder="Costo inscripción"
        required>

    <label>Cupo máximo</label>
    <input
        type="number"
        name="cupo_maximo"
        placeholder="Cantidad máxima de participantes"
        required>

    <button type="submit">
        Crear Torneo
    </button>

</form>

</body>
</html>