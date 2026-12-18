<?php
require 'conexion.php';
require 'config_mp.php';

http_response_code(200); // Responder 200 rápido a Mercado Pago para evitar reintentos innecesarios

$raw = file_get_contents("php://input");
$body = json_decode($raw, true);

$topic = $_GET['type'] ?? $_GET['topic'] ?? ($body['type'] ?? '');
$payment_id = $_GET['data_id'] ?? $_GET['id'] ?? ($body['data']['id'] ?? null);

if ($topic !== 'payment' || empty($payment_id)) {
    exit("OK");
}

// Consultar el estado real del pago directamente a la API de Mercado Pago
$ch = curl_init("https://api.mercadopago.com/v1/payments/" . urlencode((string)$payment_id));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        "Authorization: Bearer " . MP_ACCESS_TOKEN
    ]
]);

$res = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code !== 200 || !$res) {
    exit("Error consultando pago");
}

$pago = json_decode($res, true);
$status = $pago['status'] ?? '';
$ext_ref = json_decode($pago['external_reference'] ?? '{}', true);

$usuario_id = isset($ext_ref['usuario_id']) ? (int)$ext_ref['usuario_id'] : 0;
$torneo_id  = isset($ext_ref['torneo_id']) ? (int)$ext_ref['torneo_id'] : 0;

if ($usuario_id <= 0 || $torneo_id <= 0) {
    exit("Referencia inválida");
}

$estado_local = 'pendiente';
if ($status === 'approved') {
    $estado_local = 'aprobado';
} elseif (in_array($status, ['rejected', 'cancelled'], true)) {
    $estado_local = 'rechazado';
}

$stmt = $conexion->prepare("
    UPDATE inscripciones
    SET estado_pago = ?, payment_id = ?
    WHERE usuario_id = ? AND torneo_id = ?
");
$stmt->execute([$estado_local, (string)$payment_id, $usuario_id, $torneo_id]);

echo "OK";