<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['usuario_id']) || !isset($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];
$torneo_id = $_GET['id'];

try {
    // Verificar si ya está inscripto
    $stmt = $conexion->prepare("SELECT * FROM inscripciones WHERE torneo_id = ? AND usuario_id = ?");
    $stmt->execute([$torneo_id, $usuario_id]);
    
    if (!$stmt->fetch()) {
        // Insertar en tu tabla 'inscripciones' respetando tus columnas exactas
        $insert = $conexion->prepare("INSERT INTO inscripciones (usuario_id, torneo_id) VALUES (?, ?)");
        $insert->execute([$usuario_id, $torneo_id]);
    }
} catch (PDOException $e) {
    // Error silencioso o manejo de excepción
}

header("Location: torneo.php");
exit();
?>