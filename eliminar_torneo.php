<?php
session_start();
require 'conexion.php';

// Verificar sesión activa (soporta usuario_id o id_usuario por si el login usó cualquiera de los dos)
$id_usuario = $_SESSION['usuario_id'] ?? ($_SESSION['id_usuario'] ?? null);

if (!$id_usuario) {
    header("Location: login.php");
    exit();
}

$id_usuario = (int)$id_usuario;

// Obtener el ID del torneo desde GET o POST
$id_torneo = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

if ($id_torneo <= 0) {
    header("Location: mis_torneos.php");
    exit();
}

// Verificar que el torneo exista y pertenezca al organizador logueado
$stmt = $conexion->prepare("SELECT id_torneo, organizador_id FROM torneos WHERE id_torneo = ?");
$stmt->execute([$id_torneo]);
$torneo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$torneo) {
    header("Location: mis_torneos.php");
    exit();
}

if ((int)$torneo['organizador_id'] !== $id_usuario) {
    header("Location: mis_torneos.php");
    exit();
}

try {
    $conexion->beginTransaction();

    // Borrar registros dependientes si existen
    $del_partidos = $conexion->prepare("DELETE FROM partidos WHERE torneo_id = ?");
    $del_partidos->execute([$id_torneo]);

    $del_inscripciones = $conexion->prepare("DELETE FROM inscripciones WHERE torneo_id = ?");
    $del_inscripciones->execute([$id_torneo]);

    // Borrar el torneo
    $del_torneo = $conexion->prepare("DELETE FROM torneos WHERE id_torneo = ? AND organizador_id = ?");
    $del_torneo->execute([$id_torneo, $id_usuario]);

    $conexion->commit();
} catch (PDOException $e) {
    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }
    die("Error al eliminar el torneo: " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8'));
}

header("Location: mis_torneos.php");
exit();