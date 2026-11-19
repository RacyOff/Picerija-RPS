<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $sql = "INSERT INTO rezervacije
            (ime_priimek, email, datum, ura, stevilo_oseb)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $_POST['ime_priimek'],
        $_POST['email'],
        $_POST['datum'],
        $_POST['ura'],
        $_POST['stevilo_oseb']
    ]);

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <title>Dodaj rezervacijo | Picerija Deset Zvezd</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Dodaj novo rezervacijo</h1>

<form method="POST">

    <label>Ime in priimek</label>
    <input type="text" name="ime_priimek" required>

    <label>Email</label>
    <input type="email" name="email" required>

    <label>Datum</label>
    <input type="date" name="datum" required>

    <label>Ura</label>
    <input type="time" name="ura" required>

    <label>Število oseb</label>
    <input type="number" name="stevilo_oseb" min="1" max="30" required>

    <button type="submit">Shrani rezervacijo</button>

</form>

<a href="index.php">Nazaj na rezervacije</a>

</body>
</html>
