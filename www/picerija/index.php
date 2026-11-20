<?php
require_once __DIR__ . '/db.php';

$stmt = $pdo->query('SELECT id, ime_priimek, email, datum, ura, stevilo_oseb FROM rezervacije ORDER BY id DESC');
$rezervacije = $stmt->fetchAll(PDO::FETCH_ASSOC);

function izpis($vrednost): string
{
    return htmlspecialchars((string)$vrednost, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rezervacije | Picerija Deset Zvezd</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .rezervacije-panel { max-width: 1100px; margin: 40px auto; padding: 24px; background: #fff; border-radius: 8px; }
        .rezervacije-panel h1 { margin-top: 0; }
        .rezervacije-panel .button { display: inline-block; padding: 11px 17px; background: #292929; color: white; text-decoration: none; border-radius: 6px; margin: 8px 8px 10px 0; }
        .rezervacije-panel .success { padding: 12px; background: #e6f6e9; border: 1px solid #b6dfbe; margin: 12px 0; }
        .rezervacije-panel .table-scroll { overflow-x: auto; }
        .rezervacije-panel table { width: 100%; border-collapse: collapse; background: #fff; }
        .rezervacije-panel th, .rezervacije-panel td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .rezervacije-panel th { background: #333; color: white; }
    </style>
</head>
<body>
    <main class="rezervacije-panel">
        <h1>Rezervacije – Picerija Deset Zvezd</h1>
        <a class="button" href="restavracija.php">Nova rezervacija</a>
        <a class="button" href="domov.html">Domov</a>

        <?php if (isset($_GET['dodano']) && $_GET['dodano'] === '1'): ?>
            <p class="success">Nova rezervacija je bila uspešno shranjena v bazo.</p>
        <?php endif; ?>

        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>ID</th><th>Ime in priimek</th><th>Email</th>
                        <th>Datum</th><th>Ura</th><th>Število oseb</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rezervacije as $rezervacija): ?>
                        <tr>
                            <td><?= izpis($rezervacija['id']) ?></td>
                            <td><?= izpis($rezervacija['ime_priimek']) ?></td>
                            <td><?= izpis($rezervacija['email']) ?></td>
                            <td><?= izpis($rezervacija['datum']) ?></td>
                            <td><?= izpis(substr($rezervacija['ura'], 0, 5)) ?></td>
                            <td><?= izpis($rezervacija['stevilo_oseb']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($rezervacije) === 0): ?>
                        <tr><td colspan="6">Trenutno še ni rezervacij.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>
