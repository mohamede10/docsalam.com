<?php
require 'vendor/autoload.php';
\Stripe\Stripe::setApiKey('VOTRE_SECRET_KEY'); // remplace par ta clé secrète

header('Content-Type: application/json');

$amount = 5000; // montant en centimes ou la devise choisie
$paymentIntent = \Stripe\PaymentIntent::create([
    'amount' => $amount,
    'currency' => 'gnf', // ou usd si tu veux
]);

echo json_encode(['client_secret' => $paymentIntent->client_secret]);
