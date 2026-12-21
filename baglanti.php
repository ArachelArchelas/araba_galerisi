<?php

$host = "localhost";
$dbname = "araba_galerisi/222603016";
$username = "root";
$password = "";

try {

    $baglanti = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $baglanti->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {

    die("Veritabani hatasi: " . htmlspecialchars($e->getMessage()));

}
?>