<?php
$number = $_POST['om_number'];
$amount = $_POST['amount'];

// API Orange Money Guinea
$consumerKey = "VOTRE_CONSUMER_KEY";
$consumerSecret = "VOTRE_CONSUMER_SECRET";

// 1️⃣ Obtenir token
$curl = curl_init();
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.orange.com/oauth/v3/token",
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => "grant_type=client_credentials",
    CURLOPT_HTTPHEADER => [
        "Authorization: Basic " . base64_encode("$consumerKey:$consumerSecret"),
        "Content-Type: application/x-www-form-urlencoded"
    ],
]);
$response = curl_exec($curl);
$tokenData = json_decode($response, true);
$accessToken = $tokenData['access_token'];

// 2️⃣ Envoyer paiement
curl_setopt_array($curl, [
    CURLOPT_URL => "https://api.orange.com/orange-money-webpay/v1/payments",
    CURLOPT_POSTFIELDS => json_encode([
        "amount" => "$amount",
        "currency" => "GNF",
        "externalId" => uniqid(),
        "payer" => ["partyIdType" => "MSISDN", "partyId" => $number],
        "payerMessage" => "Paiement consultation DocSalam",
        "payeeNote" => "Consultation médicale"
    ]),
    CURLOPT_HTTPHEADER => [
        "Authorization: Bearer $accessToken",
        "Content-Type: application/json"
    ],
]);
$response = curl_exec($curl);
curl_close($curl);

echo "Paiement envoyé. Veuillez vérifier votre téléphone pour confirmer.";
