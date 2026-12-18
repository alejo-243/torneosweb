<?php
session_start();
require 'conexion.php';
require 'config_mp.php';

if (!isset($_SESSION['usuario_id']) || !isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: login.php");
    exit();
}

$usuario_id = (int)$_SESSION['usuario_id'];
$torneo_id  = (int)$_GET['id'];

// Obtener datos reales del torneo desde MySQL
$stmt = $conexion->prepare("SELECT * FROM torneos WHERE id_torneo = ?");
$stmt->execute([$torneo_id]);
$torneo = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$torneo) {
    header("Location: torneo.php");
    exit();
}

$monto = (float)$torneo['costo_inscripcion'];

// Si el torneo es gratuito, inscribir directamente
if ($monto <= 0) {
    $ins = $conexion->prepare("
        INSERT INTO inscripciones (usuario_id, torneo_id, estado_pago, monto_pagado)
        VALUES (?, ?, 'aprobado', 0.00)
        ON DUPLICATE KEY UPDATE estado_pago = 'aprobado'
    ");
    $ins->execute([$usuario_id, $torneo_id]);
    header("Location: torneo.php");
    exit();
}

// Registrar inscripción pendiente antes de ir a Mercado Pago
$pend = $conexion->prepare("
    INSERT INTO inscripciones (usuario_id, torneo_id, estado_pago, monto_pagado)
    VALUES (?, ?, 'pendiente', ?)
    ON DUPLICATE KEY UPDATE monto_pagado = VALUES(monto_pagado)
");
$pend->execute([$usuario_id, $torneo_id, $monto]);

// External reference para identificar usuario + torneo en el webhook
$external_reference = json_encode([
    'usuario_id' => $usuario_id,
    'torneo_id'  => $torneo_id
]);

$payload = [
    "items" => [[
        "title"       => "Inscripción: " . $torneo['nombre_torneo'],
        "quantity"    => 1,
        "unit_price"  => $monto,
        "currency_id" => "ARS" // Ajusta la moneda según tu país de cuenta MP
    ]],
    "external_reference" => $external_reference,
    "back_urls" => [
        "success" => BASE_URL . "/pago_respuesta.php?estado=success&torneo_id=" . $torneo_id,
        "failure" => BASE_URL . "/pago_respuesta.php?estado=failure&torneo_id=" . $torneo_id,
        "pending" => BASE_URL . "/pago_respuesta.php?estado=pending&torneo_id=" . $torneo_id
    ],
    "auto_return" => "approved",
    "notification_url" => BASE_URL . "/webhook_mp.php"
];

$ch = curl_init("https://api.mercadopago.com/checkout/preferences");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => [
        "Authorization: Bearer " . MP_ACCESS_TOKEN,
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS     => json_encode($payload)
]);

$respuesta = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = json_decode($respuesta, true);

if ($http_code >= 200 && $http_code < 300 && !empty($data['init_point'])) {
    $upd = $conexion->prepare("UPDATE inscripciones SET preference_id = ? WHERE usuario_id = ? AND torneo_id = ?");
    $upd->execute([$data['id'], $usuario_id, $torneo_id]);

    header("Location: " . $data['init_point']);
    exit();
}
die("Error al generar el pago con Mercado Pago: " . htmlspecialchars($respuesta, ENT_QUOTES, 'UTF-8'));
