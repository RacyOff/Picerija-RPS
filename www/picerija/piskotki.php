<?php
// Preberemo podatke zadnje rezervacije iz piškotka.
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
$podatki = json_decode($_COOKIE['rezervacija'] ?? '{}', true);
if (!is_array($podatki)) {
    $podatki = [];
}
$ime = $podatki['ime_priimek'] ?? null;
$email = $podatki['email'] ?? null;
$stevilo = $podatki['stevilo_oseb'] ?? null;
if (!is_string($ime) || trim($ime) === '' || strlen($ime) > 100) {
    $ime = null;
}
if (!is_string($email) || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $email = null;
}
if (!is_int($stevilo) || $stevilo < 1 || $stevilo > 30) {
    $stevilo = null;
}
echo json_encode([
    'ime_priimek' => $ime,
    'email' => $email,
    'stevilo_oseb' => $stevilo
]);
