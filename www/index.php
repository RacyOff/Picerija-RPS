<?php
require_once "db.php";

$stmt = $pdo->query(
    "SELECT * FROM rezervacije ORDER BY datum, ura"
);

$rezervacije = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <title>Rezervacije | Picerija Deset Zvezd</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Rezervacije - Picerija Deset Zvezd</h1>

<a href="add.php" class="button">Dodaj rezervacijo</a>

<table>
    <tr>
        <th>ID</th>
        <th>Ime in priimek</th>
        <th>Email</th>
        <th>Datum</th>
        <th>Ura</th>
        <th>Število oseb</th>
    </tr>

    <?php foreach ($rezervacije as $rezervacija): ?>
    <tr>
        <td><?= htmlspecialchars($rezervacija['id']) ?></td>
        <td><?= htmlspecialchars($rezervacija['ime_priimek']) ?></td>
        <td><?= htmlspecialchars($rezervacija['email']) ?></td>
        <td><?= htmlspecialchars($rezervacija['datum']) ?></td>
        <td><?= htmlspecialchars($rezervacija['ura']) ?></td>
        <td><?= htmlspecialchars($rezervacija['stevilo_oseb']) ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
