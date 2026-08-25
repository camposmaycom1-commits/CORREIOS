<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$publicKey = 'anubispay_live_btB0VM8HMXd7XkoHB9jbVfzd6SA3Qv7D';
$secretKey = 'sk_live_y0wcynPtAmUoYStY08QDapk9F7T1835H';
$authBasic = base64_encode($publicKey . ':' . $secretKey);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["error" => "Metodo nao permitido"]);
    exit;
}

$input = json_decode(file_get_contents("php://input"), true);

if (!$input || !isset($input["valor"])) {
    echo json_encode(["error" => "Dados invalidos ou ausentes."]);
    exit;
}

$cpf = preg_replace('/\D/', '', $input["cpf"]);
$telefone = preg_replace('/\D/', '', $input["telefone"]);
$valor = (int) $input["valor"];

if (substr($telefone, 0, 2) !== '55') {
    $telefone = '+55' . $telefone;
} else {
    $telefone = '+' . $telefone;
}

$payload = json_encode([
    "amount" => $valor,
    "payment_method" => "pix",
    "customer" => [
        "name" => $input["name"],
        "email" => $input["email"],
        "document" => [
            "type" => "cpf",
            "number" => $cpf
        ],
        "phone" => $telefone
    ],
    "items" => [[
        "title" => "Taxa de Despacho Postal",
        "unit_price" => $valor,
        "quantity" => 1,
        "tangible" => false
    ]],
    "pix" => [
        "expires_in_days" => 1
    ],
    "metadata" => [
        "provider_name" => "Correios"
    ]
]);

$ch = curl_init('https://api.anubispay.com/v1/payment-transaction/create');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Authorization: Basic ' . $authBasic
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$responseData = json_decode($response, true);

$pixCode = $responseData['data']['pix']['qr_code'] ?? $responseData['pix']['qr_code'] ?? null;
$orderId = $responseData['data']['id'] ?? $responseData['id'] ?? null;

if (($httpCode == 200 || $httpCode == 201) && $pixCode) {
    echo json_encode([
        "pixQrCode" => $pixCode,
        "pixCode" => $pixCode,
        "orderId" => $orderId
    ]);
} else {
    $errorMsg = $responseData['error'] ?? $responseData['message'] ?? "Erro ao gerar cobranca.";
    echo json_encode([
        "error" => $errorMsg,
        "detalhes" => $responseData
    ]);
}
