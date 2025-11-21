<?php
$dbh = "localhost";
$dbn = "airbnb";
$dbu = "root";
$dbp = "";

try {
    $pdo = new PDO("mysql:host=$dbh;dbname=$dbn;charset=utf8", $dbu, $dbp);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>