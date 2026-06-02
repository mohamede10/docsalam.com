<?php
$number = $_POST['mtn_number'];
$amount = $_POST['amount'];

// Infos API MoMo
$apiUser = "VOTRE_API_USER";   // généré depuis le portail MTN
$apiKey  = "VOTRE_API_KEY";    // généré depuis le portail MTN
$subscriptionKey = "VOTRE_SUBSCRIPTION_KEY"; // dans ton espace développeur

// 1️⃣ Obtenir token
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://sandbox.momodeveloper.mtn.com/collection/token/",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => [
        "Authorization: Basic " . base64_encode("$apiUser:$apiKey"),
        "Ocp-Apim-Subscription-Key: $subscriptionKey"
    ],
]);
$response = curl_exec($curl);
$tokenData = json_decode($response, true);
$accessToken = $tokenData['access_token'];

// 2️⃣ Demander paiement
$externalId = uniqid();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://sandbox.momodeveloper.mtn.com/collection/v1_0/requesttopay",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode([
        "amount" => "$amount",
        "currency" => "GNF",
        "externalId" => $externalId,
        "payer" => ["partyIdType" => "MSISDN", "partyId" => $number],
        "payerMessage" => "Paiement consultation DocSalam",
        "payeeNote" => "Consultation médicale"
    ]),
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $accessToken",
        "X-Reference-Id: $externalId",
        "X-Target-Environment: sandbox", // mettre 'production' en réel
        "Ocp-Apim-Subscription-Key: $subscriptionKey",
        "Content-Type: application/json"
    ],
]);
$response = curl_exec($curl);
curl_close($curl);

echo "Paiement MTN demandé. Vérifiez votre téléphone pour confirmer.";
?>
