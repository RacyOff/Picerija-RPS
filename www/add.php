<?php
// Podatke sprejmemo iz obrazca na restavracija.php ali add.php.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: picerija/rezervacija.html');
    exit;
}

$ime = trim((string)($_POST['ime_priimek'] ?? $_POST['name'] ?? ''));
$email = trim((string)($_POST['email'] ?? ''));
$datum = trim((string)($_POST['datum'] ?? $_POST['date'] ?? ''));
$ura = trim((string)($_POST['ura'] ?? $_POST['time'] ?? ''));
$stevilo = filter_var($_POST['stevilo_oseb'] ?? $_POST['people'] ?? null, FILTER_VALIDATE_INT);

$datumObj = DateTimeImmutable::createFromFormat('!Y-m-d', $datum);
$uraObj = DateTimeImmutable::createFromFormat('!H:i', $ura);

if (
    $ime === '' || strlen($ime) > 100 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 254 ||
    !$datumObj || $datumObj->format('Y-m-d') !== $datum ||
    !$uraObj || $uraObj->format('H:i') !== $ura ||
    $stevilo === false || $stevilo < 1 || $stevilo > 30
) {
    http_response_code(400);
    exit('Neveljavni podatki rezervacije. Preveri ime, email, datum, uro in stevilo oseb.');
}

require_once __DIR__ . '/db.php';

try {
    $stmt = $pdo->prepare(
        'INSERT INTO rezervacije (ime_priimek, email, datum, ura, stevilo_oseb) VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$ime, $email, $datum, $ura, $stevilo]);
} catch (PDOException $e) {
    error_log('Napaka pri shranjevanju rezervacije: ' . $e->getMessage());
    http_response_code(500);
    exit('Napaka MySQL: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8')); 
}

// Piškotek s podatki zadnje uspešne rezervacije (brez datuma in ure) (30 dni).
$podatki = [
    'ime_priimek' => $ime,
    'email' => $email,
    'stevilo_oseb' => $stevilo
];
setcookie('rezervacija', json_encode($podatki, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), [
    'expires' => time() + (86400 * 30),
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'
]);

header("Location: /picerija/rezervacija.html?uspeh=1");
exit;
