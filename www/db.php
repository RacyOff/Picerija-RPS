<?php
$host = "localhost";
$dbname = "picerija_deset_zvezd";
$username = "root";
$password = "";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Napaka pri povezavi s podatkovno bazo: " . $e->getMessage());
}
?>
